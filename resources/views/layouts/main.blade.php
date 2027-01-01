<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Book Review App</title>
  <link href="{{ asset('/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
</head>
<body>
  <a class="skip-link" href="#main-content">Skip to content</a>
  <!-- Shared navbar, adapted from the lecturer's template -->
  <nav class="navbar navbar-expand-lg navbar-dark" aria-label="Main navigation">
    <div class="container">
      <a class="navbar-brand mr-lg-5" href="{{ route('books.index') }}">Book Review App</a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar-toggler" aria-controls="navbar-toggler" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbar-toggler">
        <ul class="navbar-nav">
          <li class="nav-item"><a href="{{ route('books.index') }}" class="nav-link">Book catalogue</a></li>
          <li class="nav-item"><a href="{{ route('books.create') }}" class="nav-link">Add book</a></li>
        </ul>
      </div>
    </div>
  </nav>

  @if (session()->has('message'))
    <div class="container mt-3">
        <div class="alert alert-success" role="alert">
            {{ session('message') }}
        </div>
    </div>`
  @endif

  @yield('content')

  <!-- Original local Bootstrap 4.3.1 dependencies. No application scripts. -->
  <script src="{{ asset('js/jquery.min.js') }}"></script>
  <script src="{{ asset('js/popper.min.js') }}"></script>
  <script src="{{ asset('js/bootstrap.min.js') }}"></script>
</body>
</html>