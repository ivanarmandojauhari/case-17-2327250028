<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderVerificationController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'all');

        $orders = Order::with(['user', 'payment'])
            ->when(in_array($status, ['pending', 'approved', 'rejected', 'in_progress', 'completed'], true), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'status'));
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'payment']);

        return view('admin.orders.show', compact('order'));
    }

    public function approve(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'estimated_cost' => ['required', 'numeric', 'min:0'],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        $order->update([
            'status' => Order::STATUS_APPROVED,
            'estimated_cost' => $data['estimated_cost'],
            'admin_note' => $data['admin_note'] ?? null,
        ]);

        return back()->with('success', 'Pesanan jasa service telah disetujui.');
    }

    public function reject(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'admin_note' => ['required', 'string', 'max:500'],
        ]);

        $order->update([
            'status' => Order::STATUS_REJECTED,
            'admin_note' => $data['admin_note'],
        ]);

        return back()->with('success', 'Pesanan jasa service telah ditolak.');
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:in_progress,completed'],
        ]);

        $order->update(['status' => $data['status']]);

        return back()->with('success', 'Status pesanan diperbarui.');
    }
}
