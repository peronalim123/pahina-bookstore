<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = Session::get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        $books = [];
        $total = 0;

        foreach ($cart as $id => $quantity) {
            $book = Book::find($id);
            if ($book && $book->stock_quantity >= $quantity) {
                $books[] = [
                    'book' => $book,
                    'quantity' => $quantity
                ];
                $total += $book->price * $quantity;
            } else {
                return redirect()->route('cart.index')->with('error', 'Some items in your cart are no longer available.');
            }
        }

        return view('orders.checkout', compact('books', 'total'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string',
            'billing_address' => 'required|string',
            'payment_method' => 'required|in:credit_card,paypal,cod',
            'guest_email' => 'nullable|email|required_if:guest,true'
        ]);

        $cart = Session::get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        foreach ($cart as $id => $quantity) {
            $book = Book::find($id);
            if (!$book || $book->stock_quantity < $quantity) {
                return redirect()->route('cart.index')->with('error', 'Some items are out of stock.');
            }
        }

        $order = Order::create([
            'user_id' => auth()->id(),
            'order_number' => 'ORD-' . strtoupper(Str::random(10)),
            'total_amount' => 0,
            'shipping_address' => $request->shipping_address,
            'billing_address' => $request->billing_address,
            'payment_method' => $request->payment_method,
            'payment_status' => $request->payment_method === 'cod' ? 'pending' : 'paid',
            'guest_email' => auth()->guest() ? $request->guest_email : null,
        ]);

        $total = 0;

        foreach ($cart as $id => $quantity) {
            $book = Book::find($id);
            
            OrderItem::create([
                'order_id' => $order->id,
                'book_id' => $book->id,
                'quantity' => $quantity,
                'price' => $book->price
            ]);

            $book->decrement('stock_quantity', $quantity);
            $total += $book->price * $quantity;
        }

        $order->update(['total_amount' => $total]);
        Session::forget('cart');

        return redirect()->route('orders.confirmation', $order->order_number)
                        ->with('success', 'Order placed successfully!');
    }

    public function confirmation($orderNumber)
    {
        $order = Order::with('items.book')
                     ->where('order_number', $orderNumber)
                     ->firstOrFail();

        return view('orders.confirmation', compact('order'));
    }

    public function history()
    {
        $orders = Order::with('items.book')
                      ->where('user_id', auth()->id())
                      ->orderBy('created_at', 'desc')
                      ->paginate(10);

        return view('orders.history', compact('orders'));
    }
}