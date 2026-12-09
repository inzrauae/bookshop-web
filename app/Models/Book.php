<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Support\Html;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Book extends Model
{
    use HasFactory;

    public const CONDITIONS = [
        'new' => 'Brand New',
        'used' => 'Used',
        'bargain' => 'Bargain',
    ];

    protected $fillable = [
        'category_id', 'title', 'slug', 'author', 'isbn', 'publisher', 'language', 'format', 'pages',
        'description', 'short_description', 'condition', 'condition_note', 'price', 'compare_price',
        'sale_price', 'sale_starts_at', 'sale_ends_at', 'stock', 'image',
        'is_featured', 'is_bestseller', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'compare_price' => 'integer',
            'sale_price' => 'integer',
            'sale_starts_at' => 'datetime',
            'sale_ends_at' => 'datetime',
            'stock' => 'integer',
            'pages' => 'integer',
            'views' => 'integer',
            'is_featured' => 'boolean',
            'is_bestseller' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class)->orderBy('name');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    public function scopeSearch(Builder $q, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $q;
        }
        $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term) . '%';

        return $q->where(function (Builder $w) use ($like) {
            $w->where('title', 'like', $like)
                ->orWhere('author', 'like', $like)
                ->orWhere('isbn', 'like', $like)
                ->orWhere('publisher', 'like', $like)
                ->orWhereHas('tags', fn (Builder $t) => $t->where('name', 'like', $like));
        });
    }

    public function inStock(): bool
    {
        return $this->stock > 0;
    }

    public function conditionLabel(): string
    {
        return self::CONDITIONS[$this->condition] ?? ucfirst((string) $this->condition);
    }

    /* ---------- Pricing ---------- */

    /** A discounted price is set and today is inside its (optional) schedule. */
    public function isOnSale(): bool
    {
        if ($this->sale_price === null || $this->sale_price >= $this->price) {
            return false;
        }
        $now = now();

        return (! $this->sale_starts_at || $this->sale_starts_at <= $now)
            && (! $this->sale_ends_at || $this->sale_ends_at >= $now);
    }

    /** A discount is saved but its start date is still in the future. */
    public function saleIsScheduled(): bool
    {
        return $this->sale_price !== null && $this->sale_price < $this->price
            && $this->sale_starts_at && $this->sale_starts_at > now();
    }

    /** The price the customer pays right now. */
    public function currentPrice(): int
    {
        return $this->isOnSale() ? (int) $this->sale_price : (int) $this->price;
    }

    /** The higher price shown crossed out, if any. */
    public function wasPrice(): ?int
    {
        $was = max((int) $this->compare_price, $this->isOnSale() ? (int) $this->price : 0);

        return $was > $this->currentPrice() ? $was : null;
    }

    public function discountPercent(): ?int
    {
        $was = $this->wasPrice();

        return $was ? (int) round(100 - ($this->currentPrice() / $was * 100)) : null;
    }

    /** SQL for the current price, for filtering and sorting in the database. */
    public static function currentPriceSql(): array
    {
        $now = now()->format('Y-m-d H:i:s');

        return [
            '(CASE WHEN books.sale_price IS NOT NULL AND books.sale_price < books.price'
            . ' AND (books.sale_starts_at IS NULL OR books.sale_starts_at <= ?)'
            . ' AND (books.sale_ends_at IS NULL OR books.sale_ends_at >= ?)'
            . ' THEN books.sale_price ELSE books.price END)',
            [$now, $now],
        ];
    }

    /* ---------- Descriptions (rich text, or plain text from older entries) ---------- */

    public function descriptionHtml(): string
    {
        return Html::render($this->description);
    }

    public function shortDescriptionHtml(): string
    {
        return Html::render($this->short_description);
    }

    public function plainDescription(): string
    {
        return Html::toText($this->short_description ?: $this->description);
    }

    public function imageUrl(): ?string
    {
        return $this->image ? asset('uploads/books/' . $this->image) : null;
    }

    /** Deterministic colours for the generated cover used when no photo is uploaded. */
    public function coverStyle(): string
    {
        $palettes = [
            ['#114750', '#0c363d', '#e2b955'],
            ['#6a2c1d', '#3a1409', '#f2c45a'],
            ['#1c3a78', '#0d1f4a', '#f2c45a'],
            ['#0f4a2a', '#06301a', '#e8c46a'],
            ['#c3932d', '#a87a1f', '#0c363d'],
            ['#4a2c6a', '#26133d', '#f0d59a'],
            ['#8a3b2b', '#5a1f14', '#fbe3b0'],
            ['#2f5a5a', '#173838', '#f6e7c1'],
        ];
        $p = $palettes[crc32($this->title ?? '') % count($palettes)];

        return "background:linear-gradient(135deg,{$p[0]},{$p[1]});color:{$p[2]};";
    }
}
