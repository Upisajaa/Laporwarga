<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Complaint;
use App\Models\ComplaintCategory;
use App\Models\ComplaintComment;
use App\Models\ComplaintImage;
use App\Models\ComplaintRating;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ComplaintController extends Controller
{
    public function index(Request $request): View
    {
        $complaints = Complaint::query()
            ->where('user_id', $request->user()->id)
            ->with('category')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->when($request->filled('q'), function ($query) use ($request): void {
                $search = '%'.$request->string('q')->toString().'%';
                $query->where(function ($query) use ($search): void {
                    $query->where('ticket_number', 'like', $search)->orWhere('title', 'like', $search);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('resident.complaints.index', compact('complaints'));
    }

    public function create(): View
    {
        return view('resident.complaints.create', [
            'categories' => ComplaintCategory::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'integer', Rule::exists('complaint_categories', 'id')->where('is_active', true)],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string', 'max:10000'],
            'address' => ['required', 'string', 'max:2000'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'priority' => ['required', Rule::in(['rendah', 'sedang', 'tinggi', 'darurat'])],
            'is_anonymous' => ['sometimes', 'boolean'],
            'images' => ['nullable', 'array', 'max:3'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $uploadedImages = $validated['images'] ?? [];
        unset($validated['images']);

        $complaint = DB::transaction(function () use ($request, $validated, $uploadedImages): Complaint {
            $complaint = Complaint::create([
                ...$validated,
                'ticket_number' => 'LW-'.now()->format('ymd').'-'.Str::upper(Str::random(6)),
                'user_id' => $request->user()->id,
                'status' => 'menunggu_verifikasi',
                'is_anonymous' => $request->boolean('is_anonymous'),
            ]);

            $complaint->statusHistories()->create([
                'user_id' => $request->user()->id,
                'new_status' => 'menunggu_verifikasi',
                'note' => 'Pengaduan dibuat.',
            ]);

            foreach ($uploadedImages as $image) {
                $path = $image->store('complaints', 'local');
                $complaint->images()->create(['image_path' => $path]);
            }

            $admins = User::query()->where('role', 'admin')->where('is_active', true)->get(['id']);
            foreach ($admins as $admin) {
                AppNotification::create([
                    'user_id' => $admin->id,
                    'title' => 'Pengaduan baru',
                    'message' => 'Pengaduan '.$complaint->ticket_number.' menunggu verifikasi.',
                    'type' => 'complaint',
                    'related_complaint_id' => $complaint->id,
                ]);
            }

            return $complaint;
        });

        return redirect()->route('resident.complaints.show', $complaint)->with('status', 'Pengaduan berhasil dikirim.');
    }

    public function show(Request $request, Complaint $complaint): View
    {
        abort_unless($complaint->user_id === $request->user()->id, 404);
        $complaint->load(['category', 'images', 'comments.user', 'statusHistories.user', 'rating', 'assignments.documents']);

        return view('resident.complaints.show', compact('complaint'));
    }

    public function comment(Request $request, Complaint $complaint): RedirectResponse
    {
        abort_unless($complaint->user_id === $request->user()->id, 404);

        $validated = $request->validate([
            'comment' => ['required', 'string', 'max:2000'],
        ]);

        ComplaintComment::create([
            'complaint_id' => $complaint->id,
            'user_id' => $request->user()->id,
            'comment' => $validated['comment'],
        ]);

        return back()->with('status', 'Komentar berhasil dikirim.');
    }

    public function rate(Request $request, Complaint $complaint): RedirectResponse
    {
        abort_unless($complaint->user_id === $request->user()->id, 404);
        abort_unless($complaint->status === 'selesai', 403, 'Penilaian tersedia setelah pengaduan selesai.');

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'review' => ['nullable', 'string', 'max:2000'],
        ]);

        ComplaintRating::updateOrCreate(
            ['complaint_id' => $complaint->id],
            [
                'user_id' => $request->user()->id,
                'rating' => $validated['rating'],
                'review' => $validated['review'] ?? null,
            ],
        );

        return back()->with('status', 'Penilaian berhasil disimpan.');
    }

    public function cancel(Request $request, Complaint $complaint): RedirectResponse
    {
        abort_unless($complaint->user_id === $request->user()->id, 404);
        abort_unless($complaint->status === 'menunggu_verifikasi', 403, 'Pengaduan tidak dapat dibatalkan pada status ini.');

        DB::transaction(function () use ($request, $complaint): void {
            $complaint->update(['status' => 'dibatalkan']);
            $complaint->statusHistories()->create([
                'user_id' => $request->user()->id,
                'old_status' => 'menunggu_verifikasi',
                'new_status' => 'dibatalkan',
                'note' => 'Dibatalkan oleh pelapor.',
            ]);
        });

        return back()->with('status', 'Pengaduan berhasil dibatalkan.');
    }
}
