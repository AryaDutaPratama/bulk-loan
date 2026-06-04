<?php

namespace App\Services;

use App\Models\Book;

class BookService
{
    public function getAll()
    {
        return Book::all();
    }

    public function store(array $data)
    {
        return Book::create($data);
    }

    public function findById(int $id)
    {
        return Book::findOrFail($id);
    }

    public function update(int $id, array $data)
    {
        $book = $this->findById($id);
        $book->update($data);

        return $book;
    }

    public function delete(int $id)
    {
        $book = $this->findById($id);
        return $book->delete();
    }
}
