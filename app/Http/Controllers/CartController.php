<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Cart;
use App\Models\Books;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(){
        $cart = Cart::with('book')
            ->where('userId', auth('web')->id())
            ->get();

        $estimatedTotal = $cart->sum(fn ($item) => (int) $item->total);

        return view('user.cart.index', compact('cart', 'estimatedTotal'));
    }

    public function store(Request $request){
        $input = $request->validate([
            'bookId' => ['required', 'exists:books,id'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $input['userId'] = auth('web')->id();
        $input['quantity'] = (int)($input['quantity'] ?? 1);

        $cart = Cart::where('userId', $input['userId'])
            ->where('bookId', $input['bookId'])
            ->first();

        $book = Book::findOrFail($input['bookId']);

        if ((int) $book->qtyInStock <= 0) {
            return redirect()->back()->with('error', "Out of stock — you can't add this book right now.");
        }

        if (!$cart) {
            if ($input['quantity'] > $book->qtyInStock) {
                return redirect()->back()->with('error', "Only {$book->qtyInStock} left in stock — you can't add {$input['quantity']}.");
            }

            Cart::create($input);
            return redirect()->route('user.cart.index')->with('success', 'Added to cart.');
        }

        if ((int) $book->qtyInStock <= 0) {
            return redirect()->back()->with('error', 'This book is now out of stock (the last copy was taken).');
        }

        if ((int) $cart->quantity >= (int) $book->qtyInStock) {
            return redirect()->back()->with('error', "You already have the last available copy in your cart.");
        }

        $cartqty = $cart->quantity + 1;

        $cart->quantity = $cartqty;
        $cart->save();

        return redirect()->route('user.cart.index')->with('success', 'Updated cart.');
    }
    public function update(Request $request,string $bookid){
        $cart=Cart::where('userId',auth('web')->id())->where('bookId',$bookid)->first();
        if (!$cart) {
            return redirect()->back()->with('error', "This item isn't in your cart.");
        }

        $book = Book::findOrFail($bookid);
        if ((int) $book->qtyInStock <= 0) {
            return redirect()->back()->with('error', 'This book is now out of stock (the last copy was taken).');
        }

        if ((int) $cart->quantity >= (int) $book->qtyInStock) {
            return redirect()->back()->with('error', "You already have the last available copy in your cart.");
        }

        $cartqty=$cart->quantity +1;
        $cart->quantity=$cartqty;
        $cart->save();
        return redirect()->route('user.cart.index')->with('success', 'Updated cart.');
    }

    public function remove(string $bookid){
        $cart=Cart::where('userId',auth('web')->id())->where('bookId',$bookid)->first();
        $cartqty=$cart->quantity -1;
        if($cartqty<1){
            return redirect()->back()->with('error', "Quantity can't be less than 1.");
        }
        $cart->quantity=$cartqty;
        $cart->save();
        return redirect()->route('user.cart.index')->with('success', 'Updated cart.');
    }

    public function destroy(string $bookid){
        $cart=Cart::where('userId',auth('web')->id())->where('bookId',$bookid)->first();
        $cart->delete();
        return redirect()->route('user.cart.index')->with('success', 'Removed from cart.');
    }
    
}
