<?php

namespace App\Http\Controllers\Admin;
#memanggil objek model
use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    #method atau perilaku yang digunakan
    public function index(Request $request)
    {
        $query = Book::with('category');

        if ($request->search) {
            $query->where('judul', 'like', '%' . $request->search . '%')
                ->orWhere('penulis', 'like', '%' . $request->search . '%');
        }

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $books = $query->get();
        $categories = Category::all();

        return view('backend.books.index', compact('books', 'categories'));}

    public function search(Request $request)
    {
        $query = Book::with('category');

        if ($request->search) {
            $query->where('judul', 'like', "%{$request->search}%")
                ->orWhere('penulis', 'like', "%{$request->search}%")
                ->orWhereHas('category', function ($q) use ($request) {
                    $q->where('nama', 'like', "%{$request->search}%");
                });
        }

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $books = $query->get();

        return view('backend.books.partials.table', compact('books'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('backend.books.create', compact('categories'));
    }
# Method yang membuat dan menyimpan buku
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'category_id' => 'required|exists:categories,id',
            'jumlah_total' => 'required|integer|min:1',
        ]);

        Book::create([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'category_id' => $request->category_id,
            'jumlah_total' => $request->jumlah_total,
            'jumlah_dipinjam' => 0,
        ]);

        return redirect()->route('admin.books')->with('success', 'Buku berhasil ditambahkan');
    }

    public function show(Book $book)
    {
        return view('backend.books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        $categories = Category::all();
        return view('backend.books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'category_id' => 'required|exists:categories,id',
            'jumlah_total' => 'required|integer|min:1',
        ]);

        $book->update([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'category_id' => $request->category_id,
            'jumlah_total' => $request->jumlah_total,
        ]);

        return redirect()->route('admin.books')->with('success', 'Buku berhasil diperbarui');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('admin.books')->with('success', 'Buku berhasil dihapus');
    }
}
