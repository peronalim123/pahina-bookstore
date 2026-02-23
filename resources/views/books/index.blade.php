@extends('layouts.app')

@section('title', 'Browse Books - Pahina')

@section('content')
<div class="hero-section">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-4">Discover Your Next Favorite Book</h1>
        <p class="lead mb-5">Browse our curated collection of new and pre-loved titles</p>
        
        <div class="row justify-content-center">
            <div class="col-md-8">
                <form action="{{ route('books.index') }}" method="GET" class="search-bar d-flex align-items-center">
                    <i class="fas fa-search text-muted me-2"></i>
                    <input type="text" name="search" placeholder="Search by title, author, or ISBN..." 
                           value="{{ request('search') }}" class="form-control border-0 bg-transparent">
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Search</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2 class="section-title">All Books</h2>
        </div>
        <div class="col-md-6">
            <div class="d-flex justify-content-md-end">
                <form action="{{ route('books.index') }}" method="GET" class="d-flex gap-2">
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif
                    <select name="condition" class="form-select" style="width: auto;" onchange="this.form.submit()">
                        <option value="">All Conditions</option>
                        <option value="new" {{ request('condition') == 'new' ? 'selected' : '' }}>New</option>
                        <option value="pre-loved" {{ request('condition') == 'pre-loved' ? 'selected' : '' }}>Pre-loved</option>
                    </select>
                </form>
            </div>
        </div>
    </div>

    @if($featuredBooks->count() > 0 && !request('search') && !request('condition'))
    <div class="mb-5">
        <h3 class="h4 mb-4" style="color: var(--primary-color);">Featured Books</h3>
        <div class="row">
            @foreach($featuredBooks as $book)
            <div class="col-lg-2 col-md-4 col-6 mb-4">
                <div class="card h-100 position-relative">
                    <span class="badge-condition">{{ ucfirst($book->condition) }}</span>
                    <div class="book-cover d-flex align-items-center justify-content-center bg-light p-3">
                        @if($book->cover_image)
                            <img src="{{ asset('storage/'.$book->cover_image) }}" class="img-fluid" alt="{{ $book->title }}">
                        @else
                            <i class="fas fa-book fa-3x text-muted"></i>
                        @endif
                    </div>
                    <div class="card-body">
                        <h6 class="card-title text-truncate">{{ $book->title }}</h6>
                        <p class="card-text small text-muted">{{ $book->author }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="h6 mb-0" style="color: var(--primary-color);">${{ number_format($book->price, 2) }}</span>
                            <a href="{{ route('books.show', $book->id) }}" class="btn btn-sm btn-outline-primary">View</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <div class="row">
        @forelse($books as $book)
        <div class="col-lg-3 col-md-4 col-6 mb-4">
            <div class="card h-100 position-relative">
                <span class="badge-condition">{{ ucfirst($book->condition) }}</span>
                <div class="book-cover d-flex align-items-center justify-content-center bg-light p-3">
                    @if($book->cover_image)
                        <img src="{{ asset('storage/'.$book->cover_image) }}" class="img-fluid" alt="{{ $book->title }}">
                    @else
                        <i class="fas fa-book fa-3x text-muted"></i>
                    @endif
                </div>
                <div class="card-body">
                    <h6 class="card-title text-truncate">{{ $book->title }}</h6>
                    <p class="card-text small text-muted">{{ $book->author }}</p>
                    <p class="card-text small text-muted mb-2">
                        <i class="fas fa-box me-1"></i>Stock: {{ $book->stock_quantity }}
                    </p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="h6 mb-0" style="color: var(--primary-color);">${{ number_format($book->price, 2) }}</span>
                        <a href="{{ route('books.show', $book->id) }}" class="btn btn-sm btn-outline-primary">View</a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <i class="fas fa-book-open fa-4x text-muted mb-3"></i>
            <h4>No Books Found</h4>
            <p class="text-muted">Try adjusting your search or filter to find what you're looking for.</p>
        </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $books->withQueryString()->links() }}
    </div>
</div>
@endsection