<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'pending_users' => User::where('role', User::ROLE_CUSTOMER)->where('status', User::STATUS_PENDING)->count(),
            'total_customers' => User::where('role', User::ROLE_CUSTOMER)->count(),
            'pending_orders' => Order::where('status', Order::STATUS_PENDING)->count(),
            'total_orders' => Order::count(),
            'pending_payments' => Payment::where('status', Payment::STATUS_PENDING)->count(),
            'approved_payments' => Payment::where('status', Payment::STATUS_APPROVED)->count(),
        ];

        $latestOrders = Order::with('user')->latest()->take(5)->get();
        $latestPayments = Payment::with(['order', 'user'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'latestOrders', 'latestPayments'));
    }
}
