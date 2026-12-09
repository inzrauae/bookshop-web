<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Tag extends Model
{
    protected $fillable = ['name', 'slug'];

    public function books(): BelongsToMany
    {
        return $this->belongsToMany(Book::class);
    }

    public static function slugFor(string $name): string
    {
        $slug = Str::slug($name);

        // Names in Sinhala / Tamil etc. have no ASCII slug: use a short stable hash instead
        return $slug !== '' ? Str::limit($slug, 70, '') : 'tag-' . substr(md5(mb_strtolower($name)), 0, 10);
    }

    /**
     * Turn "crime, thriller , Crime" into tag ids, creating new tags as needed.
     *
     * @return array<int>
     */
    public static function idsFromString(?string $input): array
    {
        $names = [];
        foreach (explode(',', (string) $input) as $name) {
            $name = trim(preg_replace('/\s+/u', ' ', $name));
            $name = mb_substr($name, 0, 50);
            if ($name === '') {
                continue;
            }
            $names[static::slugFor($name)] ??= $name; // de-duplicate, case-insensitive
        }

        $ids = [];
        foreach (array_slice($names, 0, 15, true) as $slug => $name) {
            $ids[] = static::firstOrCreate(['slug' => $slug], ['name' => $name])->id;
        }

        return $ids;
    }
}
