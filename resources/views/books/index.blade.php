@extends('layouts.main')

@section('content')
<main id="main-content" class="py-4 py-md-5">
    <div class="container">
      <div class="page-heading d-flex flex-wrap justify-content-between align-items-center">
        <div class="mr-3 mb-2">
          <h1 class="mb-1">Book catalogue</h1>
          <p class="text-muted">Browse books and discover reader reviews.</p>
        </div>
        <a href="{{ route('books.create') }}" class="btn btn-primary mb-2">+ Add book</a>
      </div>
      <section class="card catalogue-controls" aria-label="Catalogue filters">
        <div class="card-body">
          <form method="GET" action="{{ route('books.index') }}">
            <div class="form-row align-items-end">
              <div class="form-group col-md-4">
                <label for="search">Search books</label>
                <input type="search" class="form-control" id="search" name="search" placeholder="Title, author or ISBN" value="{{ request('search') }}">
              </div>
              <div class="form-group col-sm-6 col-md-3">
                <label for="genre">Genre</label>
                <select id="genre" name="genre" class="custom-select">
                  <option value="">All genres</option>
                  @foreach($genres as $id => $genre)
                    <option @selected(request('genre') == $id) value="{{ $id }}">{{ $genre }}</option>
                  @endforeach
                </select>
              </div>
              <div class="form-group col-sm-6 col-md-3">
                <label for="sort">Sort by</label>
                <select id="sort" name="sort" class="custom-select">
                  <option value="recent" @selected(request('sort') == 'recent') >Recently added</option>
                  <option value="title_asc" @selected(request('sort') == 'title_asc') >Title A–Z</option>
                  <option value="title_desc" @selected(request('sort') == 'title_desc') >Title Z–A</option>
                  <option value="rating_desc" @selected(request('sort') == 'rating_desc') >Highest rating</option>
                  <option value="reviews_desc" @selected(request('sort') == 'reviews_desc') >Most reviewed</option>
                </select>
              </div>
              <div class="form-group col-md-2">
                <button type="submit" class="btn btn-primary btn-block px-2">Apply</button>
              </div>
            </div>
            <a href="{{ route('books.index') }}" class="btn btn-sm btn-outline-secondary">Reset filters</a>
          </form>
        </div>
      </section>
      
      @if ($books->count())
      <p class="text-muted small mt-3 mb-0">Showing {{ $books->count() }} books</p>
      <div class="row book-grid">
        @foreach  ($books as $index => $book)
        <div class="col-sm-6 col-lg-4">
          <article class="card book-card">
            <div class="cover-shelf"><object class="book-cover " data="assets/img/ashen-atlas.jpg" type="image/jpeg" aria-label="Cover of The Ashen Atlas"><img src="assets/img/cover-placeholder.png" alt="Cover unavailable for {{ $book->title }}"></object></div>
            <div class="card-body">
              <h2 class="h4 book-title">{{ $book->title }}</h2>
              <p class="book-author">{{ $book->author }}</p>
              <div class="genres">
                @foreach ($book->genres as $genreIndex => $genre)
                <span class="genre">{{ $genre->genre }}</span>
               @endforeach 
              </div>
              <div class="rating-line"><span class="rating"> @if ($book->reviews->count())<span class="rating-star" aria-hidden="true">★</span> {{ $book->reviews->avg('rating') }} <span class="rating-scale"> / 10</span></span>@endif<span class="review-count ml-2"> {{ $book->reviews->count() }} reviews</span></div>
            </div>
            <div class="card-footer">
              <a href="{{ route('books.show', ['id' => $book->id]) }}" class="btn btn-outline-primary btn-block" aria-label="{{ $book->title }} details">View details</a>
            </div>
          </article>
        </div>
        @endforeach
      </div>
      @else
        <br><p>There are currently no books</p>
      @endif
    </div>
  </main>
@endsection