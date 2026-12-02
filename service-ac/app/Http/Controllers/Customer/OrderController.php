<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    public function create(): View
    {
        return view('customer.orders.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'service_type' => ['required', 'string', Rule::in(array_keys(Order::SERVICE_TYPES))],
            'tipe_ac' => ['required', 'string', Rule::in(array_keys(Order::AC_TYPES))],
            'ac_brand' => ['nullable', 'string', 'max:50'],
            'ac_unit_count' => ['required', 'integer', 'min:1', 'max:50'],
            'problem_description' => ['required', 'string', 'max:1000'],
            'service_address' => ['required', 'string', 'max:500'],
            'scheduled_at' => ['required', 'date', 'after:now'],
            'ac_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        if ($request->hasFile('ac_photo')) {
            $data['ac_photo'] = $request->file('ac_photo')->store('ac_photos', 'public');
        }

        $data['user_id'] = $request->user()->id;
        $data['order_code'] = 'ORD-'.strtoupper(Str::random(8));
        $data['status'] = Order::STATUS_PENDING;

        Order::create($data);

        return redirect()->route('customer.orders.index')
            ->with('success', 'Pesanan jasa service berhasil dikirim. Silakan tunggu verifikasi admin.');
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $order->load('payment');

        return view('customer.orders.show', compact('order'));
    }

    public function destroy(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        if ($order->status !== Order::STATUS_PENDING) {
            return back()->with('error', 'Pesanan hanya bisa dibatalkan ketika masih menunggu verifikasi.');
        }

        if ($order->ac_photo) {
            Storage::disk('public')->delete($order->ac_photo);
        }

        $order->delete();

        return redirect()->route('customer.orders.index')
            ->with('success', 'Pesanan berhasil dibatalkan.');
    }
}
