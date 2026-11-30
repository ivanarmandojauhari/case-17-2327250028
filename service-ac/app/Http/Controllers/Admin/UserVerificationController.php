<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserVerificationController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'pending');

        $users = User::where('role', User::ROLE_CUSTOMER)
            ->when(in_array($status, ['pending', 'approved', 'rejected'], true), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'status'));
    }

    public function show(User $user): View
    {
        abort_unless($user->role === User::ROLE_CUSTOMER, 404);

        return view('admin.users.show', compact('user'));
    }

    public function approve(User $user): RedirectResponse
    {
        abort_unless($user->role === User::ROLE_CUSTOMER, 404);

        $user->update([
            'status' => User::STATUS_APPROVED,
            'rejection_reason' => null,
        ]);

        return back()->with('success', 'Akun pelanggan berhasil diverifikasi.');
    }

    public function reject(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role === User::ROLE_CUSTOMER, 404);

        $data = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ]);

        $user->update([
            'status' => User::STATUS_REJECTED,
            'rejection_reason' => $data['rejection_reason'],
        ]);

        return back()->with('success', 'Pendaftaran akun pelanggan telah ditolak.');
    }
}
