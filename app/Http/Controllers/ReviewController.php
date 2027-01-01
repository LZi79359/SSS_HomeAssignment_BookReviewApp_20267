<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\User;
use App\Models\Book;

class ReviewController extends Controller
{
    function store($bookId, Request $request) {
        $book = Book::findOrFail($bookId);
        $validated = $request->validate([
            'user_id'=>[
                'required',
                'integer',
                'exists:users,id',
                Rule::unique('reviews','user_id')->where('book_id', $book->id)
            ],
            'rating'=>'required|integer|min:1|max:10',
            'comment'=>'required|string',
        ]);
        $book->reviews()->create($validated);
        return redirect()->route('books.show', ['id' => $book->id])->with('message', 'Review has been created successfully!');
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
