<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function create(): View
    {
        return view('admin.category-form', [
            'category' => new Category,
            'isEditing' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Category::create($this->validatedCategory($request));

        return redirect()->route('categories')->with('status', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category): View
    {
        return view('admin.category-form', [
            'category' => $category,
            'isEditing' => true,
        ]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $category->update($this->validatedCategory($request));

        return redirect()->route('categories')->with('status', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->inventories()->exists()) {
            return back()->withErrors([
                'category' => 'Kategori yang masih digunakan barang tidak dapat dihapus.',
            ]);
        }

        $category->delete();

        return redirect()->route('categories')->with('status', 'Kategori berhasil dihapus.');
    }

    /**
     * @return array{name: string, type: string, description: ?string}
     */
    private function validatedCategory(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        return [
            'name' => $validated['name'],
            'type' => $validated['type'],
            'description' => $validated['description'] ?: null,
        ];
    }
}
