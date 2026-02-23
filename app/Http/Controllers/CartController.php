<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);
        $total = 0;
        $books = [];

        foreach ($cart as $id => $quantity) {
            $book = Book::find($id);
            if ($book) {
                $books[] = [
                    'book' => $book,
                    'quantity' => $quantity,
                    'subtotal' => $book->price * $quantity
                ];
                $total += $book->price * $quantity;
            }
        }

        return view('cart.index', compact('books', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $book = Book::findOrFail($request->book_id);
        
        if ($book->stock_quantity < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Not enough stock available.'
            ]);
        }

        $cart = Session::get('cart', []);
        
        if (isset($cart[$request->book_id])) {
            $cart[$request->book_id] += $request->quantity;
        } else {
            $cart[$request->book_id] = $request->quantity;
        }

        Session::put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => 'Book added to cart successfully!',
            'cart_count' => array_sum($cart)
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'quantity' => 'required|integer|min:0'
        ]);

        $cart = Session::get('cart', []);
        
        if ($request->quantity > 0) {
            $cart[$request->book_id] = $request->quantity;
        } else {
            unset($cart[$request->book_id]);
        }

        Session::put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Cart updated successfully!');
    }

    public function remove($id)
    {
        $cart = Session::get('cart', []);
        unset($cart[$id]);
        Session::put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Item removed from cart!');
    }

    public function clear()
    {
        Session::forget('cart');
        return redirect()->route('cart.index')->with('success', 'Cart cleared successfully!');
    }
}