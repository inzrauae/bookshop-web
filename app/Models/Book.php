<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
        'description', 'condition', 'condition_note', 'price', 'compare_price', 'stock', 'image',
        'is_featured', 'is_bestseller', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'compare_price' => 'integer',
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
                ->orWhere('publisher', 'like', $like);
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

    public function discountPercent(): ?int
    {
        if ($this->compare_price && $this->compare_price > $this->price) {
            return (int) round(100 - ($this->price / $this->compare_price * 100));
        }

        return null;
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
