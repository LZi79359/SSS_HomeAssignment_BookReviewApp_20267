<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Arr;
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

    function update($bookId, $id, Request $request) {
        $book = Book::findOrFail($bookId);
        $review = $book->reviews()->findOrFail($id);
        $validated = $request->validate([
            'edit_rating'=>'required|integer|min:1|max:10',
            'edit_comment'=>'required|string',
        ]);
        $review->update(['rating'=>$validated['edit_rating'], 'comment'=>$validated['edit_comment']]);
        return redirect()->route('books.show', ['id' => $book->id])->with('message', 'Review has been updated successfully!');
    }

    function destroy($bookId, $id) {
        $book = Book::findOrFail($bookId);
        $review = $book->reviews()->findOrFail($id);
        $review->delete();
        return redirect()->route('books.show', ['id' => $book->id])->with('message', 'Review has been deleted successfully!');
    }
}
