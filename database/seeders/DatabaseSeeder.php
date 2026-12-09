<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Base data needed by every installation (safe to run more than once).
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['Fiction & Literature', 'fiction-literature', 'fa-solid fa-book-open', 'Novels, short stories and literary favourites from around the world.'],
            ['Rare & Out-of-Print', 'rare-out-of-print', 'fa-solid fa-gem', 'Hard-to-find, collectable and out-of-print titles from a lifetime of collecting.'],
            ['Islamic Books', 'islamic-books', 'fa-solid fa-mosque', 'Quran, Seerah, Hadith, Islamic history and guidance for every age.'],
            ['Children\'s Books', 'childrens-books', 'fa-solid fa-children', 'Picture books, early readers and stories that build a love of reading.'],
            ['Self-Help & Growth', 'self-help-growth', 'fa-solid fa-chart-line', 'Personal development, productivity, psychology and wellbeing.'],
            ['Education & Reference', 'education-reference', 'fa-solid fa-graduation-cap', 'Study guides, dictionaries, languages and reference titles.'],
            ['Biography & History', 'biography-history', 'fa-solid fa-landmark', 'Remarkable lives, memoirs and the stories that shaped our world.'],
            ['Business & Finance', 'business-finance', 'fa-solid fa-briefcase', 'Entrepreneurship, leadership, money and management.'],
            ['Classics', 'classics', 'fa-solid fa-feather-pointed', 'Timeless works every reader should own.'],
        ];

        foreach ($categories as $i => [$name, $slug, $icon, $desc]) {
            Category::firstOrCreate(['slug' => $slug], [
                'name' => $name,
                'icon' => $icon,
                'description' => $desc,
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }

        // Optional admin from .env (useful with SSH: php artisan db:seed)
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');
        if ($email && $password && strlen($password) >= 8) {
            $admin = User::firstOrNew(['email' => strtolower($email)]);
            if (! $admin->exists) {
                $admin->name = 'Admin';
                $admin->password = $password;
            }
            $admin->is_admin = true;
            $admin->save();
        }
    }
}
