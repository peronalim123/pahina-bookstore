@extends('layouts.app')

@section('title', 'Shopping Cart - Pahina')

@section('content')
<div class="container py-5">
    <h1 class="display-5 mb-4">Shopping Cart</h1>
    
    @if(empty($books))
        <div class="text-center py-5">
            <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
            <h3>Your cart is empty</h3>
            <p class="text-muted mb-4">Looks like you haven't added any books to your cart yet.</p>
            <a href="{{ route('books.index') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-book me-2"></i>Browse Books
            </a>
        </div>
    @else
        <div class="row">
            <div class="col-lg-8">
                @foreach($books as $item)
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-2 col-4">
                                <div class="bg-light rounded d-flex align-items-center justify-content-center p-2" style="height: 80px;">
                                    @if($item['book']->cover_image)
                                        <img src="{{ asset('storage/'.$item['book']->cover_image) }}" class="img-fluid" alt="{{ $item['book']->title }}">
                                    @else
                                        <i class="fas fa-book fa-2x text-muted"></i>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-4 col-8">
                                <h6 class="mb-1">{{ $item['book']->title }}</h6>
                                <p class="small text-muted mb-0">by {{ $item['book']->author }}</p>
                            </div>
                            <div class="col-md-2 col-4 mt-2 mt-md-0">
                                <form action="{{ route('cart.update') }}" method="POST" class="d-flex align-items-center">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="book_id" value="{{ $item['book']->id }}">
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" 
                                           min="0" max="{{ $item['book']->stock_quantity }}" 
                                           class="form-control form-control-sm" style="width: 70px;"
                                           onchange="this.form.submit()">
                                </form>
                            </div>
                            <div class="col-md-2 col-4 mt-2 mt-md-0 text-end">
                                <span class="h6 mb-0">${{ number_format($item['subtotal'], 2) }}</span>
                            </div>
                            <div class="col-md-2 col-4 mt-2 mt-md-0 text-end">
                                <form action="{{ route('cart.remove', $item['book']->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link text-danger p-0">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                
                <div class="d-flex justify-content-between mt-3">
                    <a href="{{ route('books.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                    </a>
                    <form action="{{ route('cart.clear') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="fas fa-trash me-2"></i>Clear Cart
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Order Summary</h5>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span>${{ number_format($total, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping</span>
                            <span>Free</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <strong>Total</strong>
                            <strong class="h5" style="color: var(--primary-color);">${{ number_format($total, 2) }}</strong>
                        </div>
                        
                        <a href="{{ route('checkout') }}" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-lock me-2"></i>Proceed to Checkout
                        </a>
                        
                        <p class="small text-muted text-center mt-3 mb-0">
                            <i class="fas fa-shield-alt me-1"></i>Secure Checkout
                        </p>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection