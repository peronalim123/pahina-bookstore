<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('author', 'LIKE', "%{$search}%")
                  ->orWhere('isbn', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        $books = $query->where('stock_quantity', '>', 0)
                      ->paginate(12);

        $featuredBooks = Book::where('is_featured', true)
                            ->where('stock_quantity', '>', 0)
                            ->limit(6)
                            ->get();

        return view('books.index', compact('books', 'featuredBooks'));
    }

    public function show($id)
    {
        $book = Book::findOrFail($id);
        $relatedBooks = Book::where('author', $book->author)
                           ->where('id', '!=', $book->id)
                           ->where('stock_quantity', '>', 0)
                           ->limit(4)
                           ->get();
        
        return view('books.show', compact('book', 'relatedBooks'));
    }
}