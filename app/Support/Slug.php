<?php

namespace App\Support;

use Illuminate\Support\Str;

class Slug
{
    /** Build a unique slug for the given model class, ignoring $ignoreId. */
    public static function unique(string $modelClass, string $source, ?int $ignoreId = null, string $fallbackPrefix = 'item'): string
    {
        $base = Str::slug(Str::limit($source, 80, ''));
        if ($base === '') {
            $base = $fallbackPrefix . '-' . Str::lower(Str::random(6));
        }
        $slug = $base;
        $i = 2;
        while ($modelClass::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
