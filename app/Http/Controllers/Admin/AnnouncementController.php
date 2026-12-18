<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        return view('admin.announcements.index', [
            'announcements' => Announcement::query()->with('admin')->latest()->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('admin.announcements.form', ['announcement' => new Announcement()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $imagePath = $request->file('image')?->store('announcements', 'local');
        Announcement::create([
            'admin_id' => $request->user()->id,
            'title' => $validated['title'],
            'content' => $validated['content'],
            'image' => $imagePath,
            'status' => $validated['status'],
            'published_at' => $validated['status'] === 'published' ? now() : null,
        ]);

        return redirect()->route('admin.announcements.index')->with('status', 'Pengumuman berhasil dibuat.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.form', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $imagePath = $request->file('image')?->store('announcements', 'local');
        if ($imagePath && filled($announcement->image)) {
            Storage::disk('local')->delete($announcement->image);
        }

        $announcement->update([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'image' => $imagePath ?? $announcement->image,
            'status' => $validated['status'],
            'published_at' => $validated['status'] === 'published' ? ($announcement->published_at ?? now()) : null,
        ]);

        return redirect()->route('admin.announcements.index')->with('status', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        if (filled($announcement->image)) {
            Storage::disk('local')->delete($announcement->image);
        }
        $announcement->delete();

        return back()->with('status', 'Pengumuman berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string', 'max:20000'],
            'status' => ['required', Rule::in(['draft', 'published', 'archived'])],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }
}
