<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    private static ?array $memo = null;

    public const DEFAULTS = [
        'site_name' => 'Deen The Bookman',
        'tagline' => 'Handpicked books from around the world',
        'tagline_sub' => 'Used, new & bargain titles for every reader',
        'phone' => '+94 77 283 1810',
        'phone2' => '+94 72 215 0250',
        'whatsapp' => '94772831810',
        'email' => 'info@deenthebookman.lk',
        'address' => 'No. 310/21, Brandiyawatte Road, Wellampitiya, Sri Lanka',
        'opening_hours' => 'Mon – Sat: 9.00 am – 8.00 pm',
        'shipping_fee' => '450',
        'free_shipping_threshold' => '5000',
        'bank_details' => "Bank: (your bank name)\nAccount Name: Deen The Bookman\nAccount No: (your account number)\nBranch: (branch)",
        'facebook' => '',
        'instagram' => '',
        'youtube' => '',
        'tiktok' => '',
        'announcement' => 'Free delivery islandwide for orders over LKR 5,000',
        'about_text' => "For more than four decades, Deen The Bookman has been a familiar name to Colombo's readers as a bookseller and collector. What started with a love of secondhand books has grown into a trusted source for affordable reading, rare and out-of-print titles, imported books and a much-loved children's collection.\n\nReaders know us for hard-to-find books, fair prices and our pop-up book sales — and now you can browse our shelves online and have books delivered anywhere in Sri Lanka.",
        'meta_description' => 'Deen The Bookman — Colombo bookseller since 1983. Secondhand, rare, out-of-print, imported and children\'s books at affordable prices, delivered islandwide in Sri Lanka.',
        'map_embed' => '',
        'popup_sale' => '',
    ];

    public static function allCached(): array
    {
        if (self::$memo !== null) {
            return self::$memo;
        }

        try {
            // Only the saved values are cached; defaults are merged at runtime so that
            // new defaults added in a code update show up without clearing the cache.
            $saved = Cache::get('site_settings_saved');
            if (! is_array($saved)) {
                if (! Schema::hasTable('settings')) {
                    return self::DEFAULTS; // not installed yet: do not cache
                }
                $saved = static::pluck('value', 'key')->map(fn ($v) => (string) $v)->all();
                Cache::forever('site_settings_saved', $saved);
            }

            return self::$memo = array_merge(self::DEFAULTS, $saved);
        } catch (Throwable) {
            return self::DEFAULTS;
        }
    }

    public static function val(string $key, ?string $default = null): ?string
    {
        $all = self::allCached();

        return array_key_exists($key, $all) ? $all[$key] : $default;
    }

    public static function put(array $values): void
    {
        foreach ($values as $key => $value) {
            static::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        self::flush();
    }

    public static function flush(): void
    {
        self::$memo = null;
        Cache::forget('site_settings');
        Cache::forget('site_settings_saved');
    }
}
