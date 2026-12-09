<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'slug', 'excerpt', 'body', 'image', 'is_published', 'published_at'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'published_at' => 'datetime'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('is_published', true)
            ->where(fn ($w) => $w->whereNull('published_at')->orWhere('published_at', '<=', now()))
            ->orderByDesc('published_at')->orderByDesc('id');
    }

    public function imageUrl(): ?string
    {
        if ($this->image) {
            return asset('uploads/posts/' . $this->image);
        }

        $illustrations = [
            'a-readers-guide-to-rare-and-out-of-print-books' => 'rare-books',
            'how-we-grade-our-used-books' => 'used-book-grading',
            '10-books-every-young-reader-should-own' => 'young-readers',
            'why-bargain-books-are-the-smartest-way-to-build-a-library' => 'bargain-books',
        ];

        return isset($illustrations[$this->slug])
            ? asset('images/blog/' . $illustrations[$this->slug] . '.webp')
            : null;
    }

    /** Rich text (editor) or plain text (older posts), always sanitised. */
    public function bodyHtml(): string
    {
        return \App\Support\Html::render($this->body);
    }

    public function summary(int $limit = 160): string
    {
        return $this->excerpt ?: Str::limit(\App\Support\Html::toText($this->body), $limit);
    }
}
