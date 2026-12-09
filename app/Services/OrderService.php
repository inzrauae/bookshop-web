<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class OrderService
{
    /** Cancel an order and put its items back into stock (only once). */
    public function cancel(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $order = Order::whereKey($order->id)->lockForUpdate()->first();
            if (! $order || $order->status === 'cancelled') {
                return;
            }
            foreach ($order->items as $item) {
                if ($item->book_id) {
                    Book::whereKey($item->book_id)->increment('stock', $item->quantity);
                }
            }
            $order->update(['status' => 'cancelled']);
        });
    }
}
