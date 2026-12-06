<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'ilike', "%{$search}%")
                  ->orWhere('author', 'ilike', "%{$search}%");
            });
        }

        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        $books = $query->orderBy('id')->paginate(10)->withQueryString();

        return view('books.index', [
            'books' => $books,
            'categories' => Book::CATEGORIES,
        ]);
    }

    public function create()
    {
        return view('books.create', ['categories' => Book::CATEGORIES]);
    }

    public function store(Request $request)
    {
        $book = Book::create($this->validateBook($request));

        return redirect()->route('books.index')
            ->with('success', "Book \"{$book->title}\" created");
    }

    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        return view('books.edit', ['book' => $book, 'categories' => Book::CATEGORIES]);
    }

    public function update(Request $request, Book $book)
    {
        $book->update($this->validateBook($request, $book));

        return redirect()->route('books.index')
            ->with('success', "Book \"{$book->title}\" updated");
    }

    public function destroy(Book $book)
    {
        $title = $book->title;
        $book->delete();   // borrowings deleted too (cascade)

        return redirect()->route('books.index')
            ->with('success', "Book \"{$title}\" deleted");
    }

    private function validateBook(Request $request, ?Book $book = null): array
    {
        $year = date('Y');

        return $request->validate([
            'isbn'     => ['required', 'string', 'max:20', Rule::unique('books')->ignore($book?->id)],
            'category' => ['required', Rule::in(Book::CATEGORIES)],
            'title'    => ['required', 'string', 'max:255'],
            'author'   => ['required', 'string', 'max:150'],
            'year'     => ['required', 'integer', "between:1900,{$year}"],
            'copies'   => ['required', 'integer', 'min:0'],
            'shelf'    => ['nullable', 'string', 'max:20'],
        ], [
            'year.between' => "Must be 1900 to {$year}.",
        ]);
    }
}