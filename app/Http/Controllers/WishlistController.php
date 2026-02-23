<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Book;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlistItems = Wishlist::with('book')
                                ->where('user_id', auth()->id())
                                ->paginate(12);

        return view('wishlist.index', compact('wishlistItems'));
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id'
        ]);

        $wishlist = Wishlist::where('user_id', auth()->id())
                           ->where('book_id', $request->book_id)
                           ->first();

        if ($wishlist) {
            $wishlist->delete();
            $message = 'Book removed from wishlist!';
            $inWishlist = false;
        } else {
            Wishlist::create([
                'user_id' => auth()->id(),
                'book_id' => $request->book_id
            ]);
            $message = 'Book added to wishlist!';
            $inWishlist = true;
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'in_wishlist' => $inWishlist
            ]);
        }

        return redirect()->back()->with('success', $message);
    }
}