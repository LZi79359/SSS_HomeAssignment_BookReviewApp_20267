<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card">
        <div class="card-header card-title"><h2 class="h4 mb-0">Book information</h2></div>
        <div class="card-body">
            <div class="form-section">

                <div class="form-group row">
                    <label for="isbn" class="col-md-3 col-form-label">ISBN</label>
                    <div class="col-md-9">
                        <input type="text" class="form-control  @error('isbn') is-invalid @enderror" id="isbn" name="isbn" value="{{ old('isbn', $book->isbn) }}" placeholder="e.g. 978-1-23456-789-7" required>
                        @error('isbn')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <div class="form-group row">
                    <label for="title" class="col-md-3 col-form-label">Title</label>
                    <div class="col-md-9">
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $book->title) }}" placeholder="Book title" required">
                        @error('title')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
                

                <div class="form-group row">
                    <label for="author" class="col-md-3 col-form-label">Author</label>
                    <div class="col-md-9">
                        <input type="text" class="form-control  @error('author') is-invalid @enderror" id="author" name="author" value="{{ old('author', $book->author) }}" placeholder="Book author" required">
                        @error('author')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <div class="form-group row">
                    <label for="series" class="col-md-3 col-form-label">Series <small class="text-muted font-weight-normal">(optional)</small></label>
                    <div class="col-md-9">
                        <input type="text" class="form-control  @error('series') is-invalid @enderror" id="series" name="series" value="{{ old('series', $book->series) }}" placeholder="Book series">
                        @error('series')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <div class="form-group row">
                    <label for="volume" class="col-md-3 col-form-label">Volume <small class="text-muted font-weight-normal">(optional)</small></label>
                    <div class="col-md-4">
                        <input type="number" min="1" step="1" id="volume" name="volume" class="form-control  @error('volume') is-invalid @enderror" placeholder="e.g. 1" value="{{ old('volume', $book->volume) }}">
                        @error('volume')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <div class="form-group row mb-0">
                    <label for="description" class="col-md-3 col-form-label">Description <small class="text-muted font-weight-normal">(optional)</small></label>
                    <div class="col-md-9">
                        <textarea class="form-control  @error('description') is-invalid @enderror" id="description" name="description" rows="5" placeholder="A short summary of the book">{{ old('description', $book->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
            </div>
            
                        
            <div class="form-section">
                <fieldset>
                <legend class="h4">Genres</legend>
                <p class="text-muted small">Select all genres that apply to the book.</p>
                <div class="genre-grid">
                    @foreach ($genres as $id => $genre)    
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="genre-{{ $id }}" name="genres[]" value="{{ $id }}" @checked(in_array($id, old('genres', $book->genres->pluck('id')->toArray()))) >
                            <label class="custom-control-label" for="genre-{{ $id }}">{{ $genre }}</label>
                        </div>
                    @endforeach
                </div>
                 @error('genres')
                    <div class="text-danger small">
                        {{ $message }}
                    </div>
                @enderror
                @error('genres.*')
                    <div class="text-danger small">
                        {{ $message }}
                    </div>
                @enderror
                </fieldset>
                <div class="form-group mt-3 mb-0">
                    <label for="new-genres">New genres <small class="text-muted font-weight-normal">(optional)</small></label>
                    <input type="text" id="new-genres" name="new_genres" class="form-control  @error('new_genres') is-invalid @enderror" placeholder="e.g. Folklore, Steampunk" aria-describedby="genre-help" value="{{ old('new_genres') }}">
                    <small id="genre-help" class="form-text text-muted">Separate multiple new genres with commas.</small>
                    @error('new_genres')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>
            
            <hr class="my-4">
            <div class="d-flex flex-wrap">
                <button type="submit" class="btn btn-primary mr-2">Save book</button>
                <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </div>
        </div>
    </div>
</div>