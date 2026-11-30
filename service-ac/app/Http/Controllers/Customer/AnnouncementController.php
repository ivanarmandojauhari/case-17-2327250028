<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = Announcement::with('author')
            ->where('is_published', true)
            ->latest()
            ->paginate(10);

        return view('customer.announcements.index', compact('announcements'));
    }

    public function show(Announcement $announcement): View
    {
        abort_unless($announcement->is_published, 404);

        $announcement->load('author');

        return view('customer.announcements.show', compact('announcement'));
    }
}
