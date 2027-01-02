<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Arr;
use App\Models\Book;
use App\Models\Genre;
use App\Models\User;

class BookController extends Controller
{
    function index(Request $request) {
        $booksQuery = Book::query()->with('genres')->withAvg('reviews', 'rating')->withCount('reviews');
        $genres = Genre::orderBy('genre')->pluck('genre', 'id');
        if($request->filled('search')) {
            $search = $request->input('search');
            $booksQuery->where(function ($query) use ($search) {
                $query->where('title', 'LIKE','%'.$search.'%')->orWhere('author', 'LIKE', '%'.$search.'%')->orWhere('isbn', 'LIKE', '%'.$search.'%');
                });
        }
        if($request->filled('genre')) {
            $genre = $request->input('genre');
            $booksQuery->whereHas('genres', function ($query) use ($genre) {
                $query->where('genres.id', $genre);
            });
        }
        switch($request->input('sort')) {
            default: // recent
                $booksQuery->orderBy('created_at', 'DESC');
                break;
            case 'title_asc':
                $booksQuery->orderBy('title');
                break;
            case 'title_desc':
                $booksQuery->orderBy('title', 'DESC');
                break;
            case 'rating_desc':
                $booksQuery->orderby('reviews_avg_rating', 'DESC');
                break;
            case 'reviews_desc':
                $booksQuery->orderby('reviews_count', 'DESC');
                break;
        }
        $books = $booksQuery->get();
        return view('books.index', compact('books', 'genres'));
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

    function store(Request $request) {
        if(is_string($request->input('isbn'))) {
            $isbn = str_replace(['-', ' '], '', $request->input('isbn'));
            $isbn = strtoupper($isbn);
            $request->merge(['isbn' => $isbn]);
        }
        $validated = $request->validate([
            'isbn' => [
                'required',
                'string',
                'regex:/^(?:[0-9]{9}[0-9X]|[0-9]{13})$/',
                'unique:books,isbn'
            ], //array used as regex has '|' (checks isbn format either isbn 10 or 13 are accepted)
            'title'=>'required|string|max:255',
            'author'=>'required|string|max:255',
            'series'=>'nullable|string|max:255',
            'volume'=>'nullable|integer|min:1',
            'description'=>'nullable|string',
            'genres'=>'nullable|array',
            'genres.*'=>'integer|exists:genres,id',
            'new_genres'=>'nullable|string|max:255'
        ]);
        $newBook = Book::create(Arr::only($validated, ['isbn', 'title', 'author', 'series', 'volume', 'description']));
        $genreIds = $validated['genres'] ?? [];
        $new_genres = $validated['new_genres'] ?? '';
        if ($new_genres){
            $newGenres = explode(',', $new_genres);
            foreach ($newGenres as $index => $genre) {
                $genreName = trim($genre);
                if($genreName === '') continue;
                $genre = Genre::firstOrCreate(['genre'=>$genreName]);
                if(!in_array($genre->id, $genreIds)) $genreIds[] = $genre->id;
            }
        };
        $newBook->genres()->sync($genreIds);
        return redirect()->route('books.show', ['id' => $newBook->id])->with('message', 'Book has been added successfully!');
    }
   
    function update($id, Request $request) {
        $book = Book::findOrFail($id);
        if(is_string($request->input('isbn'))) {
            $isbn = str_replace(['-', ' '], '', $request->input('isbn'));
            $isbn = strtoupper($isbn);
            $request->merge(['isbn' => $isbn]);
        }
        $validated = $request->validate([
            'isbn' => [
                'required',
                'string',
                'regex:/^(?:[0-9]{9}[0-9X]|[0-9]{13})$/',
                Rule::unique('books', 'isbn')->ignore($book->id) //ignores isbn belonging to this book in case the ISBN was not changed
            ], //array used as regex has '|' (checks isbn format either isbn 10 or 13 are accepted)
            'title'=>'required|string|max:255',
            'author'=>'required|string|max:255',
            'series'=>'nullable|string|max:255',
            'volume'=>'nullable|integer|min:1',
            'description'=>'nullable|string',
            'genres'=>'nullable|array',
            'genres.*'=>'integer|exists:genres,id',
            'new_genres'=>'nullable|string|max:255'
        ]);
        $book->update(Arr::only($validated, ['isbn', 'title', 'author', 'series', 'volume', 'description']));
        $genreIds = $validated['genres'] ?? [];
        $new_genres = $validated['new_genres'] ?? '';
        if ($new_genres){
            $newGenres = explode(',', $new_genres);
            foreach ($newGenres as $index => $genre) {
                $genreName = trim($genre);
                if($genreName === '') continue;
                $genre = Genre::firstOrCreate(['genre'=>$genreName]);
                if(!in_array($genre->id, $genreIds)) $genreIds[] = $genre->id;
            }
        };
        $book->genres()->sync($genreIds);
        return redirect()->route('books.show', ['id' => $book->id])->with('message', 'Book has been updated successfully!');
    }

    function destroy($id) {
        $book = Book::findOrFail($id);
        $book->delete();
        return redirect()->route('books.index')->with('message', 'Book has been deleted successfully!');
    }
}
