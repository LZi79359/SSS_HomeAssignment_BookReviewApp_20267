@extends('layouts.main')

@section('content')
    <main class="py-5">
        <div class="container">
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('books.index') }}">Book catalogue</a></li>
                <li class="breadcrumb-item active" aria-current="page">Add book</li>
                </ol>
            </nav>
            <div class="page-heading">
                <h1 class="mb-1">Add book</h1>
                <p class="text-muted">Enter the information for a new catalogue entry.</p>
            </div>
            <form action="{{ route('books.store') }}" method="POST">
                @csrf
                @include('books._form')
            </form>
        </div>
    </main>
@endsection