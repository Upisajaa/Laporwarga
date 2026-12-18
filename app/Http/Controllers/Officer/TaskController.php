<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Complaint;
use App\Models\ComplaintAssignment;
use App\Models\WorkDocument;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $assignments = ComplaintAssignment::query()
            ->where('officer_id', $request->user()->id)
            ->with(['complaint.category', 'complaint.user'])
            ->latest('assigned_at')
            ->paginate(12);

        return view('officer.tasks.index', compact('assignments'));
    }

    public function show(Request $request, ComplaintAssignment $assignment): View
    {
        abort_unless($assignment->officer_id === $request->user()->id, 404);
        $assignment->load(['complaint.category', 'complaint.user', 'complaint.images', 'complaint.statusHistories.user', 'documents']);

        return view('officer.tasks.show', compact('assignment'));
    }

    public function updateProgress(Request $request, ComplaintAssignment $assignment): RedirectResponse
    {
        Gate::authorize('updateProgress', $assignment);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['diterima', 'sedang_dikerjakan', 'menunggu_validasi', 'dikembalikan'])],
            'note' => ['nullable', 'string', 'max:2000'],
        ]);

        $statusMap = [
            'diterima' => 'ditugaskan',
            'sedang_dikerjakan' => 'sedang_diproses',
            'menunggu_validasi' => 'menunggu_validasi',
            'dikembalikan' => 'perlu_revisi',
        ];

        DB::transaction(function () use ($request, $assignment, $validated, $statusMap): void {
            $complaint = Complaint::query()
                ->whereKey($assignment->complaint_id)
                ->lockForUpdate()
                ->firstOrFail();
            $currentAssignment = ComplaintAssignment::query()
                ->whereKey($assignment->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            Gate::authorize('updateProgress', $currentAssignment);

            $allowedTransitions = [
                'ditugaskan' => ['diterima', 'sedang_dikerjakan', 'dikembalikan'],
                'diterima' => ['sedang_dikerjakan', 'dikembalikan'],
                'sedang_dikerjakan' => ['menunggu_validasi', 'dikembalikan'],
            ];
            abort_unless(in_array($validated['status'], $allowedTransitions[$currentAssignment->status] ?? [], true), 422, 'Perubahan status tugas tidak valid.');

            $oldComplaintStatus = $complaint->status;
            $currentAssignment->update(['status' => $validated['status']]);
            $complaint->update(['status' => $statusMap[$validated['status']]]);
            $complaint->statusHistories()->create([
                'user_id' => $request->user()->id,
                'old_status' => $oldComplaintStatus,
                'new_status' => $statusMap[$validated['status']],
                'note' => $validated['note'] ?? null,
            ]);
            AppNotification::create([
                'user_id' => $complaint->user_id,
                'title' => 'Progres pengaduan diperbarui',
                'message' => $complaint->ticket_number.' sekarang '.$statusMap[$validated['status']].'.',
                'type' => 'status',
                'related_complaint_id' => $complaint->getKey(),
            ]);

            if ($validated['status'] === 'menunggu_validasi') {
                AppNotification::create([
                    'user_id' => $currentAssignment->admin_id,
                    'title' => 'Pekerjaan menunggu validasi',
                    'message' => 'Petugas telah menyelesaikan pekerjaan '.$complaint->ticket_number.' dan menunggu validasi.',
                    'type' => 'status',
                    'related_complaint_id' => $complaint->getKey(),
                ]);
            }
        });

        return back()->with('status', 'Progres tugas berhasil diperbarui.');
    }

    public function storeDocument(Request $request, ComplaintAssignment $assignment): RedirectResponse
    {
        Gate::authorize('uploadDocument', $assignment);

        $validated = $request->validate([
            'document_type' => ['required', Rule::in(['sebelum', 'proses', 'sesudah'])],
            'file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($request, $assignment, $validated): void {
            $assignment->complaint()->lockForUpdate()->firstOrFail();
            $currentAssignment = ComplaintAssignment::query()
                ->whereKey($assignment->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            Gate::authorize('uploadDocument', $currentAssignment);

            $path = $request->file('file')->store('work-documents', 'local');
            WorkDocument::create([
                'assignment_id' => $currentAssignment->getKey(),
                'uploaded_by' => $request->user()->id,
                'document_type' => $validated['document_type'],
                'file_path' => $path,
                'description' => $validated['description'] ?? null,
            ]);
        });

        return back()->with('status', 'Dokumentasi pekerjaan berhasil diunggah.');
    }
}
