<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();

        $categories = Category::query()
            ->withCount('products')
            ->when($search, function ($query) use ($search) {
                $query->where('nama', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            })
            ->orderBy('nama')
            ->paginate(12)
            ->withQueryString();

        return view('categories.index', compact('categories', 'search'));
    }

    public function create(): View
    {
        return view('categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:120', 'unique:categories,nama'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ]);

        Category::create($validated);

        return redirect()
            ->route('categories.index')
            ->with('success', "Kategori {$validated['nama']} berhasil ditambahkan.");
    }

    public function edit(Category $category): View
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:120', Rule::unique('categories', 'nama')->ignore($category->id)],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ]);

        $category->update($validated);

        return redirect()
            ->route('categories.index')
            ->with('success', "Kategori {$category->nama} berhasil diperbarui.");
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->with('error', 'Kategori masih memiliki produk terdaftar. Pindahkan atau hapus produk terkait terlebih dahulu.');
        }

        $name = $category->nama;
        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', "Kategori {$name} berhasil dihapus.");
    }
}
