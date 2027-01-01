@extends('layouts.main')

@section('content')
    <main class="py-5">
        <div class="container">
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('books.index') }}">Book catalogue</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit book</li>
                </ol>
            </nav>
            <div class="page-heading">
                <h1 class="mb-1">Edit book</h1>
                <p class="text-muted">Update the information and genres for this book.</p>
            </div>    
            <form action="{{ route('books.update', $book->id) }}" method="POST">
                @method('PUT')
                @csrf
                @include('books._form')
            </form>
        </div>
    </main>
@endsection