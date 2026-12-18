<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Complaint;
use App\Models\ComplaintAssignment;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ComplaintController extends Controller
{
    public function index(Request $request): View
    {
        $complaints = Complaint::query()
            ->with(['user', 'category', 'assignments.officer'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->when($request->filled('q'), function ($query) use ($request): void {
                $search = '%'.$request->string('q')->toString().'%';
                $query->where(function ($query) use ($search): void {
                    $query->where('ticket_number', 'like', $search)->orWhere('title', 'like', $search);
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.complaints.index', compact('complaints'));
    }

    public function show(Complaint $complaint): View
    {
        $complaint->load([
            'user',
            'category',
            'images',
            'comments.user',
            'statusHistories.user',
            'assignments.officer',
            'assignments.documents',
            'rating',
        ]);

        return view('admin.complaints.show', [
            'complaint' => $complaint,
            'officers' => User::query()->where('role', 'petugas')->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function verify(Request $request, Complaint $complaint): RedirectResponse
    {
        abort_unless($complaint->status === 'menunggu_verifikasi', 422, 'Pengaduan tidak sedang menunggu verifikasi.');
        $this->changeStatus($request, $complaint, 'diverifikasi', 'Pengaduan diverifikasi oleh admin.');

        return back()->with('status', 'Pengaduan berhasil diverifikasi.');
    }

    public function reject(Request $request, Complaint $complaint): RedirectResponse
    {
        abort_unless(in_array($complaint->status, ['menunggu_verifikasi', 'diverifikasi'], true), 422, 'Pengaduan tidak dapat ditolak pada status ini.');

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($request, $complaint, $validated): void {
            $oldStatus = $complaint->status;
            $complaint->update([
                'status' => 'ditolak',
                'rejection_reason' => $validated['rejection_reason'],
            ]);
            $complaint->statusHistories()->create([
                'user_id' => $request->user()->id,
                'old_status' => $oldStatus,
                'new_status' => 'ditolak',
                'note' => $validated['rejection_reason'],
            ]);
            $this->notify($complaint->user_id, 'Pengaduan ditolak', $complaint->ticket_number.': '.$validated['rejection_reason'], $complaint);
        });

        return back()->with('status', 'Pengaduan ditolak dan alasan dicatat.');
    }

    public function updatePriority(Request $request, Complaint $complaint): RedirectResponse
    {
        $validated = $request->validate([
            'priority' => ['required', Rule::in(['rendah', 'sedang', 'tinggi', 'darurat'])],
        ]);

        $complaint->update(['priority' => $validated['priority']]);

        return back()->with('status', 'Prioritas pengaduan diperbarui.');
    }

    public function validateCompletion(Request $request, Complaint $complaint): RedirectResponse
    {
        DB::transaction(function () use ($request, $complaint): void {
            $complaint = Complaint::query()
                ->whereKey($complaint->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            abort_unless($complaint->status === 'menunggu_validasi', 422, 'Pengaduan belum menunggu validasi hasil pekerjaan.');

            $assignment = $complaint->assignments()
                ->latest('assigned_at')
                ->latest('id')
                ->lockForUpdate()
                ->firstOrFail();
            abort_unless($assignment->status === 'menunggu_validasi', 422, 'Penugasan belum menunggu validasi hasil pekerjaan.');

            $assignment->update(['status' => 'selesai', 'completed_at' => now()]);
            $complaint->update(['status' => 'selesai', 'resolved_at' => now()]);
            $complaint->statusHistories()->create([
                'user_id' => $request->user()->id,
                'old_status' => 'menunggu_validasi',
                'new_status' => 'selesai',
                'note' => 'Hasil pekerjaan divalidasi admin.',
            ]);
            $this->notify($complaint->user_id, 'Pengaduan selesai', $complaint->ticket_number.' telah selesai ditangani.', $complaint);
            $this->notify($assignment->officer_id, 'Pekerjaan tervalidasi', 'Pekerjaan '.$complaint->ticket_number.' telah divalidasi.', $complaint);
        });

        return back()->with('status', 'Penyelesaian tugas berhasil divalidasi.');
    }

    public function assign(Request $request, Complaint $complaint): RedirectResponse
    {
        $validated = $request->validate([
            'officer_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where(fn ($query) => $query->where('role', 'petugas')->where('is_active', true)),
            ],
            'instruction' => ['nullable', 'string', 'max:2000'],
            'due_date' => ['nullable', 'date', 'after_or_equal:today'],
        ]);

        DB::transaction(function () use ($request, $complaint, $validated): void {
            $complaint = Complaint::query()
                ->whereKey($complaint->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            abort_unless(in_array($complaint->status, ['diverifikasi', 'ditugaskan', 'perlu_revisi'], true), 422, 'Verifikasi pengaduan sebelum menugaskan petugas.');

            $oldStatus = $complaint->status;
            $complaint->assignments()
                ->whereIn('status', ComplaintAssignment::ACTIVE_STATUSES)
                ->update(['status' => 'dikembalikan']);
            ComplaintAssignment::create([
                'complaint_id' => $complaint->id,
                'admin_id' => $request->user()->id,
                'officer_id' => $validated['officer_id'],
                'instruction' => $validated['instruction'] ?? null,
                'due_date' => $validated['due_date'] ?? null,
                'status' => 'ditugaskan',
                'assigned_at' => now(),
            ]);
            $complaint->update(['status' => 'ditugaskan']);
            $complaint->statusHistories()->create([
                'user_id' => $request->user()->id,
                'old_status' => $oldStatus,
                'new_status' => 'ditugaskan',
                'note' => 'Petugas ditugaskan.',
            ]);
            $this->notify((int) $validated['officer_id'], 'Tugas baru', 'Anda mendapat tugas '.$complaint->ticket_number.'.', $complaint);
            $this->notify($complaint->user_id, 'Petugas ditugaskan', 'Petugas mulai menangani '.$complaint->ticket_number.'.', $complaint);
        });

        return back()->with('status', 'Petugas berhasil ditugaskan.');
    }

    private function changeStatus(Request $request, Complaint $complaint, string $status, string $note): void
    {
        DB::transaction(function () use ($request, $complaint, $status, $note): void {
            $oldStatus = $complaint->status;
            $complaint->update(['status' => $status]);
            $complaint->statusHistories()->create([
                'user_id' => $request->user()->id,
                'old_status' => $oldStatus,
                'new_status' => $status,
                'note' => $note,
            ]);
            $this->notify($complaint->user_id, 'Status pengaduan diperbarui', $complaint->ticket_number.' telah diverifikasi.', $complaint);
        });
    }

    private function notify(int $userId, string $title, string $message, Complaint $complaint): void
    {
        AppNotification::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => 'complaint',
            'related_complaint_id' => $complaint->id,
        ]);
    }
}
