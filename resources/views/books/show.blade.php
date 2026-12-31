@extends('layouts.main')

@section('content')
<h1>Show '{{ $book->title }}'</h1>
<p>{{ $book }}</p>
@endsection