<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = ['isbn', 'title', 'author', 'volume', 'series', 'stock', 'imgPath'];

    public function genres () {
        return $this->belongsToMany(Genre::class, 'book_genre');
    }

    public function reviews() {
        return $this->hasMany(Review::class);
    }
}
