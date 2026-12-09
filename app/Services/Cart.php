<?php

namespace App\Services;

use App\Models\Book;
use Illuminate\Support\Collection;

/**
 * Session based shopping cart. Stores only [book_id => quantity];
 * prices and stock are always re-read from the database.
 */
class Cart
{
    private const KEY = 'cart';

    public const MAX_QTY = 20;

    public function raw(): array
    {
        $raw = session(self::KEY, []);

        return is_array($raw) ? $raw : [];
    }

    private function save(array $items): void
    {
        session([self::KEY => $items]);
    }

    /** Add a book; returns the quantity actually in the cart afterwards. */
    public function add(Book $book, int $qty = 1): int
    {
        $items = $this->raw();
        $current = (int) ($items[$book->id] ?? 0);
        $new = min($current + max(1, $qty), $book->stock, self::MAX_QTY);
        if ($new <= 0) {
            unset($items[$book->id]);
        } else {
            $items[$book->id] = $new;
        }
        $this->save($items);

        return max(0, $new);
    }

    public function update(Book $book, int $qty): int
    {
        $items = $this->raw();
        $qty = min(max(0, $qty), $book->stock, self::MAX_QTY);
        if ($qty <= 0) {
            unset($items[$book->id]);
        } else {
            $items[$book->id] = $qty;
        }
        $this->save($items);

        return $qty;
    }

    public function remove(int $bookId): void
    {
        $items = $this->raw();
        unset($items[$bookId]);
        $this->save($items);
    }

    public function clear(): void
    {
        session()->forget(self::KEY);
    }

    public function count(): int
    {
        return (int) array_sum($this->raw());
    }

    /**
     * Cart lines with live book data. Books that were removed, deactivated or sold out
     * are dropped and quantities are clamped to current stock.
     *
     * @return Collection<int, object{book: Book, qty: int, total: int}>
     */
    public function lines(): Collection
    {
        $items = $this->raw();
        if (! $items) {
            return collect();
        }

        $books = Book::active()->whereIn('id', array_keys($items))->get()->keyBy('id');
        $clean = [];
        $lines = collect();

        foreach ($items as $id => $qty) {
            $book = $books->get($id);
            if (! $book || $book->stock <= 0) {
                continue;
            }
            $qty = min((int) $qty, $book->stock, self::MAX_QTY);
            if ($qty <= 0) {
                continue;
            }
            $clean[$id] = $qty;
            $lines->push((object) ['book' => $book, 'qty' => $qty, 'total' => $book->currentPrice() * $qty]);
        }

        if ($clean !== $items) {
            $this->save($clean);
        }

        return $lines;
    }

    public static function shippingFor(int $subtotal): int
    {
        if ($subtotal <= 0) {
            return 0;
        }
        $threshold = (int) setting('free_shipping_threshold', '0');
        if ($threshold > 0 && $subtotal >= $threshold) {
            return 0;
        }

        return (int) setting('shipping_fee', '0');
    }

    public function totals(?Collection $lines = null): array
    {
        $lines ??= $this->lines();
        $subtotal = (int) $lines->sum('total');
        $shipping = self::shippingFor($subtotal);

        return ['subtotal' => $subtotal, 'shipping' => $shipping, 'total' => $subtotal + $shipping];
    }
}
