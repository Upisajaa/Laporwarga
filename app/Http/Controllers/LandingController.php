<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Complaint;
use App\Models\ComplaintCategory;
use Illuminate\Contracts\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        return view('landing', [
            'stats' => [
                'total' => Complaint::count(),
                'resolved' => Complaint::where('status', 'selesai')->count(),
                'inProgress' => Complaint::whereIn('status', ['diverifikasi', 'ditugaskan', 'sedang_diproses', 'menunggu_validasi'])->count(),
            ],
            'categories' => ComplaintCategory::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
            'announcements' => Announcement::query()
                ->where('status', 'published')
                ->whereNotNull('published_at')
                ->latest('published_at')
                ->limit(3)
                ->get(),
        ]);
    }

    public function announcements(): View
    {
        return view('announcements.index', [
            'announcements' => Announcement::query()
                ->where('status', 'published')
                ->whereNotNull('published_at')
                ->latest('published_at')
                ->paginate(9),
        ]);
    }

    public function announcement(Announcement $announcement): View
    {
        abort_unless($announcement->status === 'published' && $announcement->published_at, 404);

        return view('announcements.show', compact('announcement'));
    }
}
