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
            'nama' => 'required|string|max:90|unique:categories,nama'
        ]);

        Category::create([
            'nama' => $request->nama
        ]);

        return redirect()->route('admin.categories')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    public function edit(Category $category)
    {
        // Route Model Binding otomatis menggunakan category_id karena set di Model
        return view('backend.kategori.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        // PENTING: 'unique:table,column,ignore_id,id_column'
        // Kita beritahu Laravel bahwa kolom ID-nya adalah 'category_id'
        $request->validate([
            'nama' => 'required|string|max:255|unique:categories,nama,' . $category->category_id . ',category_id'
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
        // Pastikan pengecekan berdasarkan 'category_id'
        $used = Book::where('category_id', $category->category_id)->exists();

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