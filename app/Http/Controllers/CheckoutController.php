<?php

namespace App\Http\Controllers;

use App\Mail\OrderPlaced;
use App\Models\Book;
use App\Models\Order;
use App\Services\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class CheckoutController extends Controller
{
    public const DISTRICTS = [
        'Ampara', 'Anuradhapura', 'Badulla', 'Batticaloa', 'Colombo', 'Galle', 'Gampaha', 'Hambantota',
        'Jaffna', 'Kalutara', 'Kandy', 'Kegalle', 'Kilinochchi', 'Kurunegala', 'Mannar', 'Matale',
        'Matara', 'Monaragala', 'Mullaitivu', 'Nuwara Eliya', 'Polonnaruwa', 'Puttalam', 'Ratnapura',
        'Trincomalee', 'Vavuniya',
    ];

    public function __construct(private Cart $cart)
    {
    }

    public function index()
    {
        $lines = $this->cart->lines();
        if ($lines->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        return view('checkout.index', [
            'lines' => $lines,
            'totals' => $this->cart->totals($lines),
            'districts' => self::DISTRICTS,
            'user' => auth()->user(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{9,20}$/'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'district' => ['required', Rule::in(self::DISTRICTS)],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['required', Rule::in(array_keys(Order::PAYMENT_METHODS))],
            'save_details' => ['nullable', 'boolean'],
        ], [
            'phone.regex' => 'Please enter a valid phone number.',
        ]);

        $cartItems = $this->cart->raw();
        if (! $cartItems) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        try {
            $order = $this->placeOrder($data, $cartItems);
        } catch (ValidationException $e) {
            return redirect()->route('cart.index')
                ->with('error', implode(' ', $e->errors()['cart'] ?? []) . ' Please review your cart.');
        }

        if (($data['save_details'] ?? false) && $user = auth()->user()) {
            $user->update([
                'phone' => $data['phone'],
                'address' => $data['address'],
                'city' => $data['city'],
                'district' => $data['district'],
            ]);
        }

        $this->cart->clear();
        session()->put('placed_orders', array_merge((array) session('placed_orders', []), [$order->order_number]));

        $this->sendMails($order);

        return redirect()->route('checkout.success', $order);
    }

    private function placeOrder(array $data, array $cartItems): Order
    {
        return DB::transaction(function () use ($data, $cartItems) {
            $books = Book::whereIn('id', array_keys($cartItems))->lockForUpdate()->get()->keyBy('id');
            $lines = [];
            $problems = [];

            foreach ($cartItems as $id => $qty) {
                $book = $books->get($id);
                $qty = (int) $qty;
                if (! $book || ! $book->is_active) {
                    $problems[] = 'A book in your cart is no longer available.';
                    continue;
                }
                if ($qty < 1) {
                    continue;
                }
                if ($book->stock < $qty) {
                    $problems[] = $book->stock > 0
                        ? "Only {$book->stock} copies of “{$book->title}” are left."
                        : "“{$book->title}” has just sold out.";
                    continue;
                }
                $lines[] = [$book, $qty];
            }

            if ($problems || ! $lines) {
                throw ValidationException::withMessages(['cart' => $problems ?: ['Your cart is empty.']]);
            }

            $subtotal = array_sum(array_map(fn ($l) => $l[0]->currentPrice() * $l[1], $lines));
            $shipping = Cart::shippingFor($subtotal);

            $order = Order::create([
                'order_number' => Order::generateNumber(),
                'user_id' => auth()->id(),
                'customer_name' => $data['customer_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'city' => $data['city'],
                'district' => $data['district'],
                'postal_code' => $data['postal_code'] ?? null,
                'notes' => $data['notes'] ?? null,
                'payment_method' => $data['payment_method'],
                'payment_status' => 'pending',
                'status' => 'pending',
                'subtotal' => $subtotal,
                'shipping' => $shipping,
                'total' => $subtotal + $shipping,
            ]);

            foreach ($lines as [$book, $qty]) {
                $order->items()->create([
                    'book_id' => $book->id,
                    'title' => $book->title,
                    'condition' => $book->condition,
                    'price' => $book->currentPrice(),
                    'quantity' => $qty,
                    'line_total' => $book->currentPrice() * $qty,
                ]);
                $book->decrement('stock', $qty);
            }

            return $order;
        }, 3);
    }

    public function success(Order $order)
    {
        $allowed = in_array($order->order_number, (array) session('placed_orders', []), true)
            || (auth()->check() && $order->user_id === auth()->id());
        abort_unless($allowed, 404);

        return view('checkout.success', ['order' => $order->load('items')]);
    }

    private function sendMails(Order $order): void
    {
        $order->load('items');
        try {
            Mail::to($order->email)->send(new OrderPlaced($order));
        } catch (Throwable $e) {
            Log::warning('Order mail to customer failed: ' . $e->getMessage());
        }
        try {
            if ($admin = setting('email')) {
                Mail::to($admin)->send(new OrderPlaced($order, true));
            }
        } catch (Throwable $e) {
            Log::warning('Order mail to admin failed: ' . $e->getMessage());
        }
    }
}
