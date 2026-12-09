<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Services\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private Cart $cart)
    {
    }

    public function index()
    {
        $lines = $this->cart->lines();

        return view('cart.index', [
            'lines' => $lines,
            'totals' => $this->cart->totals($lines),
        ]);
    }

    public function add(Request $request, Book $book)
    {
        $qty = max(1, min(Cart::MAX_QTY, (int) $request->input('qty', 1)));

        if (! $book->is_active || $book->stock <= 0) {
            return $this->respond($request, false, 'Sorry, “' . $book->title . '” is out of stock.');
        }

        $before = (int) ($this->cart->raw()[$book->id] ?? 0);
        $after = $this->cart->add($book, $qty);

        if ($request->boolean('buy_now') && $after > 0) {
            return redirect()->route('checkout.index');
        }

        if ($after <= $before) {
            return $this->respond($request, false, 'You already have all available copies of “' . $book->title . '” in your cart.');
        }

        $message = '“' . $book->title . '” added to your cart.';
        if ($after - $before < $qty) {
            $message = 'Only ' . $book->stock . ' in stock — your cart now has ' . $after . '.';
        }

        return $this->respond($request, true, $message);
    }

    public function update(Request $request, Book $book)
    {
        $request->validate(['qty' => ['required', 'integer', 'min:0', 'max:' . Cart::MAX_QTY]]);
        $qty = $this->cart->update($book, (int) $request->input('qty'));
        $message = $qty < (int) $request->input('qty')
            ? 'Only ' . $book->stock . ' copies of “' . $book->title . '” are available.'
            : 'Cart updated.';

        return redirect()->route('cart.index')->with($qty < (int) $request->input('qty') ? 'error' : 'success', $message);
    }

    public function remove(Request $request, Book $book)
    {
        $this->cart->remove($book->id);

        return $this->respond($request, true, '“' . $book->title . '” removed from your cart.', route('cart.index'));
    }

    public function clear()
    {
        $this->cart->clear();

        return redirect()->route('cart.index')->with('success', 'Your cart is now empty.');
    }

    private function respond(Request $request, bool $ok, string $message, ?string $redirect = null)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'ok' => $ok,
                'message' => $message,
                'count' => $this->cart->count(),
            ], $ok ? 200 : 422);
        }

        $response = $redirect ? redirect($redirect) : back();

        return $response->with($ok ? 'success' : 'error', $message);
    }
}
