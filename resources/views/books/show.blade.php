@extends('layouts.app')

@section('title', $book->title . ' - Pahina')

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('books.index') }}" class="text-decoration-none">Books</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $book->title }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="book-cover d-flex align-items-center justify-content-center bg-light p-4" style="height: 400px;">
                    @if($book->cover_image)
                        <img src="{{ asset('storage/'.$book->cover_image) }}" class="img-fluid" alt="{{ $book->title }}">
                    @else
                        <i class="fas fa-book fa-6x text-muted"></i>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <span class="badge bg-secondary mb-3">{{ ucfirst($book->condition) }}</span>
            <h1 class="display-5 mb-2">{{ $book->title }}</h1>
            <p class="lead mb-3">by {{ $book->author }}</p>
            <p class="text-muted mb-3">ISBN: {{ $book->isbn }}</p>
            
            <div class="mb-4">
                <h5>Synopsis</h5>
                <p>{{ $book->synopsis }}</p>
            </div>
            
            <div class="mb-4">
                <h3 class="mb-3" style="color: var(--primary-color);">${{ number_format($book->price, 2) }}</h3>
                
                @if($book->stock_quantity > 0)
                    <p class="text-success mb-3">
                        <i class="fas fa-check-circle"></i> In Stock ({{ $book->stock_quantity }} available)
                    </p>
                    
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <input type="number" id="quantity" class="form-control" value="1" min="1" max="{{ $book->stock_quantity }}">
                        </div>
                        <div class="col-md-8">
                            <button class="btn btn-primary btn-lg w-100" onclick="addToCart({{ $book->id }})">
                                <i class="fas fa-cart-plus"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                    
                    @auth
                        <button class="btn btn-outline-danger" onclick="toggleWishlist({{ $book->id }})" id="wishlistBtn">
                            <i class="fas fa-heart {{ $book->isInWishlist(auth()->id()) ? 'text-danger' : 'text-muted' }}"></i>
                            {{ $book->isInWishlist(auth()->id()) ? 'Remove from Wishlist' : 'Add to Wishlist' }}
                        </button>
                    @endauth
                @else
                    <p class="text-danger mb-3">
                        <i class="fas fa-times-circle"></i> Out of Stock
                    </p>
                    @auth
                        <button class="btn btn-outline-secondary" onclick="notifyWhenAvailable({{ $book->id }})">
                            <i class="fas fa-bell"></i> Notify When Available
                        </button>
                    @endauth
                @endif
            </div>
        </div>
    </div>

    @if($relatedBooks->count() > 0)
    <div class="mt-5">
        <h3 class="section-title">More from {{ $book->author }}</h3>
        <div class="row">
            @foreach($relatedBooks as $related)
            <div class="col-lg-3 col-md-4 col-6 mb-4">
                <div class="card h-100">
                    <div class="book-cover d-flex align-items-center justify-content-center bg-light p-3" style="height: 200px;">
                        @if($related->cover_image)
                            <img src="{{ asset('storage/'.$related->cover_image) }}" class="img-fluid" alt="{{ $related->title }}">
                        @else
                            <i class="fas fa-book fa-3x text-muted"></i>
                        @endif
                    </div>
                    <div class="card-body">
                        <h6 class="card-title text-truncate">{{ $related->title }}</h6>
                        <p class="card-text small text-muted">{{ $related->author }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="h6 mb-0" style="color: var(--primary-color);">${{ number_format($related->price, 2) }}</span>
                            <a href="{{ route('books.show', $related->id) }}" class="btn btn-sm btn-outline-primary">View</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
function addToCart(bookId) {
    const quantity = document.getElementById('quantity').value;
    
    fetch('{{ route("cart.add") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            book_id: bookId,
            quantity: quantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert(data.message);
        }
    });
}

@auth
function toggleWishlist(bookId) {
    fetch('{{ route("wishlist.toggle") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            book_id: bookId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const btn = document.getElementById('wishlistBtn');
            const heart = btn.querySelector('i');
            
            if (data.in_wishlist) {
                heart.classList.remove('text-muted');
                heart.classList.add('text-danger');
                btn.innerHTML = '<i class="fas fa-heart text-danger"></i> Remove from Wishlist';
            } else {
                heart.classList.remove('text-danger');
                heart.classList.add('text-muted');
                btn.innerHTML = '<i class="fas fa-heart text-muted"></i> Add to Wishlist';
            }
            
            alert(data.message);
        }
    });
}
@endauth

function notifyWhenAvailable(bookId) {
    alert('We will notify you when this book is back in stock!');
}
</script>
@endpush
@endsection