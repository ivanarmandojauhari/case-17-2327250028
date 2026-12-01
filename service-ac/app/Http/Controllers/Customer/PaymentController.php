<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $payments = Payment::with('order')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('customer.payments.index', compact('payments'));
    }

    public function create(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        if ($order->status !== Order::STATUS_APPROVED && $order->status !== Order::STATUS_IN_PROGRESS && $order->status !== Order::STATUS_COMPLETED) {
            abort(403, 'Pesanan belum disetujui oleh admin.');
        }

        if ($order->payment && $order->payment->status !== Payment::STATUS_REJECTED) {
            return redirect()->route('customer.orders.show', $order)
                ->with('info', 'Konfirmasi pembayaran untuk pesanan ini sudah ada.');
        }

        return view('customer.payments.create', compact('order'));
    }

    public function store(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        if (! in_array($order->status, [Order::STATUS_APPROVED, Order::STATUS_IN_PROGRESS, Order::STATUS_COMPLETED], true)) {
            abort(403, 'Pesanan belum disetujui oleh admin.');
        }

        if ($order->payment && $order->payment->status !== Payment::STATUS_REJECTED) {
            return redirect()->route('customer.orders.show', $order)
                ->with('info', 'Konfirmasi pembayaran untuk pesanan ini sudah ada.');
        }

        $data = $request->validate([
            'payment_method' => ['required', 'string', 'in:transfer_bank,e_wallet,tunai'],
            'bank_name' => ['nullable', 'string', 'max:50'],
            'account_number' => ['nullable', 'string', 'max:50'],
            'payment_proof' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $data['amount'] = $order->estimated_cost;
        $data['payment_proof'] = $request->file('payment_proof')->store('payment_proofs', 'public');
        $data['order_id'] = $order->id;
        $data['user_id'] = $request->user()->id;
        $data['status'] = Payment::STATUS_PENDING;
        $data['paid_at'] = now();

        if ($order->payment && $order->payment->status === Payment::STATUS_REJECTED) {
            $order->payment->update($data);
        } else {
            Payment::create($data);
        }

        return redirect()->route('customer.orders.show', $order)
            ->with('success', 'Konfirmasi pembayaran berhasil dikirim. Silakan tunggu verifikasi admin.');
    }

    public function show(Request $request, Payment $payment): View
    {
        abort_unless($payment->user_id === $request->user()->id, 403);

        $payment->load('order');

        return view('customer.payments.show', compact('payment'));
    }
}
