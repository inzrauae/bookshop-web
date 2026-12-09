<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return view('account.index', [
            'user' => $user,
            'orders' => $user->orders()->withCount('items')->paginate(10),
        ]);
    }

    public function order(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        return view('account.order', ['order' => $order->load('items.book')]);
    }

    public function cancelOrder(Request $request, Order $order, OrderService $service)
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        if ($order->status !== 'pending') {
            return back()->with('error', 'Only pending orders can be cancelled. Please contact us for help.');
        }
        $service->cancel($order);

        return back()->with('success', 'Your order has been cancelled.');
    }

    public function profile(Request $request)
    {
        return view('account.profile', [
            'user' => $request->user(),
            'districts' => CheckoutController::DISTRICTS,
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'district' => ['nullable', Rule::in(CheckoutController::DISTRICTS)],
        ]);
        $user->update($data);

        return back()->with('success', 'Your profile has been updated.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);
        $request->user()->update(['password' => Hash::make($request->input('password'))]);

        return back()->with('success', 'Your password has been changed.');
    }

    public function wishlist(Request $request)
    {
        return view('account.wishlist', [
            'books' => $request->user()->wishlist()->where('is_active', true)->with('category')->latest('wishlists.created_at')->get(),
        ]);
    }

    public function toggleWishlist(Request $request, Book $book)
    {
        $user = $request->user();
        $exists = $user->wishlist()->where('books.id', $book->id)->exists();
        if ($exists) {
            $user->wishlist()->detach($book->id);
            $message = '“' . $book->title . '” removed from your wishlist.';
        } else {
            $user->wishlist()->attach($book->id);
            $message = '“' . $book->title . '” saved to your wishlist.';
        }

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'saved' => ! $exists, 'message' => $message]);
        }

        return back()->with('success', $message);
    }
}
