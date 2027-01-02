@extends('layouts.main')

@section('content')
<main id="main-content" class="py-4 py-md-5">
    <div class="container">
      <nav aria-label="Breadcrumb"><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('books.index') }}">Book catalogue</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $book->title }}</li>
      </ol></nav>
      <section class="card mb-4" aria-labelledby="book-title">
        <div class="card-body">
          <div class="row">
            <div class="col-md-4 col-lg-4 mb-4 mb-md-0">
              <div class="detail-cover-panel"><object class="book-cover book-detail-cover" data="assets/img/ashen-atlas.jpg" type="image/jpeg" aria-label="Cover of {{ $book->title }}"><img src="assets/img/cover-placeholder.png" alt="Cover unavailable for {{ $book->title }}"></object></div>
            </div>
            <div class="col-md-8">
              <h1 id="book-title" class="mb-1">{{ $book->title }}</h1>
              <p class="book-author lead">{{ $book->author }}</p>
              
              <div class="genres"> @foreach ($book->genres as $genreIndex => $genre) 
                <span class="genre">{{ $genre->genre }}</span> @endforeach 
              </div>
              <div class="mt-2">
                @if ($book->reviews->count())
                <span class="rating-star" aria-hidden="true">★</span> 
                {{ number_format($book->reviews->avg('rating'), 1) }}
                <span class="rating-scale"> / 10</span>
                @endif
                <span class="review-count ml-2"> {{ $book->reviews->count() }} reviews</span>
              </div>
              <hr>
              <dl class="detail-meta">
                <div><dt>ISBN</dt><dd>{{ $book->isbn }}</dd></div> {{-- how do i get the - in between numbers for isbn --}}
                @if ($book->series) 
                <div><dt>Series</dt><dd>{{ $book->series }}</dd></div>
                <div><dt>Volume</dt><dd>{{ $book->volume }}</dd></div>
                @endif
              </dl>
              <h2 class="h5 mt-3">Description</h2>
              <p class="description">{{ $book->description }}</p>
              <div class="d-flex flex-wrap">
                <a class="btn btn-primary mr-2 mb-2" href="{{ route('books.edit', ['id' => $book->id]) }}">Edit book</a>
                <form onsubmit="return confirm('Are you sure you want to delete this book?')" action="{{ route('books.destroy', $book->id) }}" method="POST">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-outline-danger mb-2" type="submit" >Delete book</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </section>

    <div class="row">
      {{-- Existing reviews --}}
      <div class="col-lg-7 mb-4">
        <section class="card" aria-labelledby="reviews-title">
          <div class="card-header card-title d-flex align-items-center justify-content-between">
            <h2 id="reviews-title" class="h4 mb-0">Reader reviews</h2>
            <span class="review-count">
              {{ $book->reviews->count() }} reviews
            </span>
          </div>
          <div class="card-body">
            @forelse ($book->reviews as $review)
              <article class="review">
                <div class="d-flex flex-wrap align-items-baseline justify-content-between mb-2">
                  <div>
                    <h3 class="h5 mb-0">{{ $review->user->first_name }} {{ $review->user->last_name }}</h3>
                    <time datetime="{{ $review->updated_at->toDateString() }}"
                          class="review-date">
                      {{ $review->updated_at->format('j F Y') }}
                    </time>
                  </div>
                  @if (request()->query('edit_review') != $review->id)
                    <span class="rating">
                      <span class="rating-star" aria-hidden="true">★</span> {{ $review->rating }} <span class="rating-scale">/ 10</span>
                    </span>
                  @endif
                </div>
                
                {{-- Editing mode --}}
                @if (request()->query('edit_review') == $review->id)
                  <form method="POST" action="{{ route('reviews.update', [$book->id, $review->id] ) }}">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                      <label for="edit-rating">Rating (1–10)</label>
                      <select class="custom-select @error('edit_rating') is-invalid @enderror" id="edit-rating" name="edit_rating" required>
                        @for ($rating = 1; $rating <= 10; $rating++)
                          <option value="{{ $rating }}" @selected(old('edit_rating', $review->rating) == $rating)> {{ $rating }} </option>
                        @endfor
                      </select>
                      @error('edit_rating')
                        <div class="invalid-feedback">
                          {{ $message }}
                        </div>
                      @enderror
                    </div>
                    <div class="form-group">
                      <label for="edit-comment">Comment</label>
                      <textarea class="form-control @error('edit_comment') is-invalid @enderror" id="edit-comment" name="edit_comment" rows="4" required>{{ old('edit_comment', $review->comment) }}</textarea>
                      @error('edit_comment')
                        <div class="invalid-feedback">
                          {{ $message }}
                        </div>
                      @enderror
                    </div>
                    <div class="review-actions">
                      <button type="submit" class="btn btn-primary btn-sm">Save changes</button>
                      <a href="{{ route('books.show', ['id' => $book->id]) }}" class="btn btn-outline-secondary btn-sm">Cancel</a>
                    </div>
                  </form>
                {{-- Normal display mode --}}
                @else
                  <p>{{ $review->comment }}</p>
                  <div class="review-actions">
                    <a href="{{ route('books.show', ['id' => $book->id,'edit_review' => $review->id]) }}" class="btn btn-sm btn-outline-secondary">Edit review</a>
                    <form onsubmit="return confirm('Are you sure you want to delte this review?')" action="{{ route('reviews.destroy', [$book->id, $review->id]) }}" method="POST">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger">Delete review</button>
                    </form>
                  </div>
                @endif
              </article>
            @empty
              <p class="text-muted">No reviews yet.</p>
            @endforelse
          </div>
        </section>
      </div>

      {{-- Create review --}}
      <div class="col-lg-5 mb-4">
        <section class="card" aria-labelledby="add-review-title">
          <div class="card-header card-title">
            <h2 class="h4 mb-0" id="add-review-title">Write a review</h2>
          </div>
          <div class="card-body">
            <form method="POST" action="{{ route('reviews.store', $book->id) }}">
              @csrf
              <div class="form-row">
                <div class="form-group col-sm-8">
                  <label for="new-reviewer">Reviewer</label>
                  <select class="custom-select @error('user_id') is-invalid @enderror" id="new-reviewer" name="user_id" required>
                    <option value="" selected>Select a reviewer</option>
                    @foreach ($reviewers as $reviewer)
                      <option {{ $reviewer->id == old('user_id') ? 'selected' : '' }} value="{{ $reviewer->id }}">{{ $reviewer->first_name }} {{ $reviewer->last_name }}</option>
                    @endforeach
                  </select>
                  @error('user_id')
                    <div class="invalid-feedback">
                      {{ $message }}
                    </div>
                  @enderror
                </div>
                <div class="form-group col-sm-4">
                    <label for="new-rating">Rating (1–10)</label>
                    <select class="custom-select @error('rating') is-invalid @enderror" name="rating" id="new-rating" required>
                    <option value="" selected>Select rating</option>
                    @for ($rating = 1; $rating <= 10; $rating++)
                      <option {{ $rating == old('rating') ? 'selected' : '' }} value="{{ $rating }}">{{ $rating }}</option>
                    @endfor
                  </select>
                  @error('rating')
                    <div class="invalid-feedback">
                        {{ $message }}
                      </div>
                  @enderror
                </div>
              </div>
              <div class="form-group">
                <label for="new-comment">Comment</label>
                <textarea class="form-control @error('comment') is-invalid @enderror" id="new-comment" name="comment" rows="4" placeholder="Share your thoughts about this book" required>{{ old('comment') }}</textarea>
                @error('comment')
                    <div class="invalid-feedback">
                        {{ $message }}
                      </div>
                @enderror
              </div>
              <button type="submit" class="btn btn-primary">Add review</button>
            </form>
          </div>
        </section>
      </div>
    
    </div>
  </div>
</main>
@endsection