<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class LibraryController extends Controller
{
    public function index()
    {
        $books = Book::latest()->paginate(10);

        return view('library.index', compact('books'));
    }

    public function create()
    {
        return view('library.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'isbn' => 'required|string|max:20|unique:books',
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:100',
            'quantity' => 'required|integer|min:1',
            'shelf_location' => 'nullable|string|max:100',
        ]);

        $book = Book::create($request->all());
        $book->available = $book->quantity;
        $book->save();

        return redirect()->route('library.index')->with('success', 'Book added successfully');
    }

    public function edit(Book $book)
    {
        return view('library.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'isbn' => 'required|string|max:20|unique:books,isbn,'.$book->id,
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:100',
            'quantity' => 'required|integer|min:1',
            'shelf_location' => 'nullable|string|max:100',
        ]);

        $book->update($request->all());

        return redirect()->route('library.index')->with('success', 'Book updated successfully');
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('library.index')->with('success', 'Book deleted successfully');
    }
}
