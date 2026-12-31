<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Genre;
use App\Models\User;

class BookController extends Controller
{
    function index() {
        $books = Book::all();
        return view('books.index', compact('books'));
    }

    function create() {
        $book = new Book();
        $genres = Genre::orderBy('genre')->pluck('genre', 'id');
        return view('books.create', compact('genres', 'book'));
    }

    function show($id) {
        $book = Book::findOrFail($id);
        $reviewers = User::orderBy('first_name')->orderBy('last_name')->select('id', 'first_name', 'last_name')->get();
        return view('books.show', compact('reviewers', 'book'));
    }

    function edit($id) {
        $book = Book::findOrFail($id);
        $genres = Genre::orderBy('genre')->pluck('genre', 'id');
        return view('books.edit', compact('genres', 'book'));
    }
}
