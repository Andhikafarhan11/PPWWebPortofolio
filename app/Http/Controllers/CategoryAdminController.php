<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryAdminController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('projects')->orderBy('name')->get();

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.max'      => 'Nama kategori maksimal 100 karakter.',
            'name.unique'   => 'Nama kategori sudah digunakan.',
        ]);

        $slug = Str::slug($validated['name']);
        if (Category::where('slug', $slug)->exists()) {
            $slug .= '-' . (Category::count() + 1);
        }

        Category::create([
            'name' => $validated['name'],
            'slug' => $slug,
        ]);

        return redirect()->route('post.categories.index')
            ->with('success', 'Kategori baru berhasil ditambahkan dan cache telah diperbarui.');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')->ignore($category->id),
            ],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.max'      => 'Nama kategori maksimal 100 karakter.',
            'name.unique'   => 'Nama kategori sudah digunakan.',
        ]);

        $category->update([
            'name' => $validated['name'],
        ]);

        return redirect()->route('post.categories.index')
            ->with('success', "Kategori berhasil diperbarui menjadi '{$category->name}' dan cache telah diinvalidasi.");
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('post.categories.index')
            ->with('success', 'Kategori berhasil dihapus dan cache telah diinvalidasi.');
    }
}
