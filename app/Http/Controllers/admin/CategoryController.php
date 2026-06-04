<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Book;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('backend.kategori.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required'
        ]);

        Category::create([
            'nama' => $request->nama
        ]);

        return redirect()->route('admin.categories')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    public function edit(Category $category)
    {
        return view('backend.kategori.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'nama' => 'required|string|max:255|unique:categories,nama,' . $category->id
        ]);

        $category->update([
            'nama' => $request->nama
        ]);

        return redirect()
            ->route('admin.categories')
            ->with('success', 'Kategori berhasil diperbarui');
    }

    public function destroy(Category $category)
    {
        // CEK: kategori masih dipakai buku?
        $used = Book::where('category_id', $category->id)->exists();

        if ($used) {
            return redirect()
                ->route('admin.categories')
                ->with('error', 'Kategori tidak bisa dihapus karena masih digunakan oleh buku');
        }

        $category->delete();

        return redirect()
            ->route('admin.categories')
            ->with('success', 'Kategori berhasil dihapus');
    }

}
