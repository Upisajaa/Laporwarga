<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ComplaintCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => ComplaintCategory::query()->withCount('complaints')->orderBy('name')->paginate(12),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);
        $validated['is_active'] = $request->boolean('is_active');
        ComplaintCategory::create($validated);

        return back()->with('status', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, ComplaintCategory $category): RedirectResponse
    {
        $validated = $this->validated($request, $category);
        $validated['is_active'] = $request->boolean('is_active');
        $category->update($validated);

        return back()->with('status', 'Kategori berhasil diperbarui.');
    }

    public function destroy(ComplaintCategory $category): RedirectResponse
    {
        if ($category->complaints()->exists()) {
            return back()->withErrors(['category' => 'Kategori yang sudah digunakan laporan tidak dapat dihapus.']);
        }

        $category->delete();

        return back()->with('status', 'Kategori berhasil dihapus.');
    }

    private function validated(Request $request, ?ComplaintCategory $category = null): array
    {
        $nameRule = Rule::unique('complaint_categories', 'name');
        if ($category) {
            $nameRule->ignore($category);
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:100', $nameRule],
            'description' => ['nullable', 'string', 'max:2000'],
            'icon' => ['nullable', 'string', 'max:100'],
            'is_active' => ['sometimes', 'boolean'],
        ]);
    }
}
