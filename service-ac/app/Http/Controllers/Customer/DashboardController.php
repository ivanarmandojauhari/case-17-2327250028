<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'total_orders' => Order::where('user_id', $user->id)->count(),
            'pending_orders' => Order::where('user_id', $user->id)->where('status', Order::STATUS_PENDING)->count(),
            'completed_orders' => Order::where('user_id', $user->id)->where('status', Order::STATUS_COMPLETED)->count(),
            'pending_payments' => Payment::where('user_id', $user->id)->where('status', Payment::STATUS_PENDING)->count(),
        ];

        $recentOrders = Order::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $announcements = Announcement::where('is_published', true)
            ->latest()
            ->take(3)
            ->get();

        return view('customer.dashboard', compact('stats', 'recentOrders', 'announcements'));
    }
}
