<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\AppNotification;
use App\Models\Complaint;
use App\Models\ComplaintAssignment;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function resident(Request $request): View
    {
        $complaints = Complaint::query()->where('user_id', $request->user()->id);
        $statusCounts = (clone $complaints)->selectRaw('status, COUNT(*) as aggregate')->groupBy('status')->pluck('aggregate', 'status');

        return view('resident.dashboard', [
            'counts' => [
                'total' => (int) $statusCounts->sum(),
                'processing' => (int) $statusCounts->only(['diverifikasi', 'ditugaskan', 'sedang_diproses', 'menunggu_validasi', 'perlu_revisi'])->sum(),
                'resolved' => (int) $statusCounts->get('selesai', 0),
                'rejected' => (int) $statusCounts->get('ditolak', 0),
            ],
            'complaints' => (clone $complaints)->with('category')->latest()->limit(5)->get(),
            'announcements' => Announcement::query()->where('status', 'published')->latest('published_at')->limit(4)->get(),
            'unreadNotifications' => AppNotification::query()->where('user_id', $request->user()->id)->where('is_read', false)->count(),
        ]);
    }

    public function admin(): View
    {
        $countsByStatus = Complaint::query()
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $monthExpression = DB::connection()->getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', created_at)"
            : "DATE_FORMAT(created_at, '%Y-%m')";
        $monthlyCounts = Complaint::query()
            ->selectRaw($monthExpression.' as month, COUNT(*) as aggregate')
            ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin.dashboard', [
            'counts' => [
                'total' => (int) $countsByStatus->sum(),
                'waiting' => (int) $countsByStatus->get('menunggu_verifikasi', 0),
                'processing' => (int) $countsByStatus->only(['diverifikasi', 'ditugaskan', 'sedang_diproses', 'menunggu_validasi', 'perlu_revisi'])->sum(),
                'resolved' => (int) $countsByStatus->get('selesai', 0),
            ],
            'statusCounts' => $countsByStatus,
            'monthlyCounts' => $monthlyCounts,
            'complaints' => Complaint::query()->with(['user', 'category'])->latest()->limit(6)->get(),
            'officersCount' => User::query()->where('role', 'petugas')->where('is_active', true)->count(),
        ]);
    }

    public function officer(Request $request): View
    {
        $assignments = ComplaintAssignment::query()->where('officer_id', $request->user()->id);
        $statusCounts = (clone $assignments)->selectRaw('status, COUNT(*) as aggregate')->groupBy('status')->pluck('aggregate', 'status');

        return view('officer.dashboard', [
            'counts' => [
                'active' => (int) $statusCounts->only(['ditugaskan', 'diterima', 'sedang_dikerjakan'])->sum(),
                'validation' => (int) $statusCounts->get('menunggu_validasi', 0),
                'completed' => (int) $statusCounts->get('selesai', 0),
            ],
            'assignments' => (clone $assignments)->with(['complaint.category', 'complaint.user'])->latest('assigned_at')->limit(8)->get(),
        ]);
    }
}
