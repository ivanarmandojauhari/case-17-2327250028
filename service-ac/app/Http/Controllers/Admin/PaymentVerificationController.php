<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentVerificationController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'pending');

        $payments = Payment::with(['order', 'user'])
            ->when(in_array($status, ['pending', 'approved', 'rejected'], true), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.payments.index', compact('payments', 'status'));
    }

    public function show(Payment $payment): View
    {
        $payment->load(['order', 'user']);

        return view('admin.payments.show', compact('payment'));
    }

    public function approve(Payment $payment): RedirectResponse
    {
        $payment->update([
            'status' => Payment::STATUS_APPROVED,
            'admin_note' => null,
        ]);

        return back()->with('success', 'Pembayaran telah disetujui.');
    }

    public function reject(Request $request, Payment $payment): RedirectResponse
    {
        $data = $request->validate([
            'admin_note' => ['required', 'string', 'max:500'],
        ]);

        $payment->update([
            'status' => Payment::STATUS_REJECTED,
            'admin_note' => $data['admin_note'],
        ]);

        return back()->with('success', 'Pembayaran telah ditolak.');
    }
}
