<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\Post;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Sample catalogue so the shop looks complete on first launch.
 * Edit or delete these from the admin panel before going live.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $cat = Category::pluck('id', 'slug');

        // [title, author, category, condition, price, compare, stock, featured, bestseller, note]
        $books = [
            ['The Alchemist', 'Paulo Coelho', 'fiction-literature', 'new', 2450, null, 8, true, true, null],
            ['Ceylon: An Account of the Island (1860, facsimile)', 'Sir James Emerson Tennent', 'rare-out-of-print', 'used', 8500, null, 1, true, false, 'Collectable — out of print, good condition for its age'],
            ['The Village in the Jungle (early edition)', 'Leonard Woolf', 'rare-out-of-print', 'used', 4800, null, 1, false, false, 'Out of print edition — some foxing to pages'],
            ['To Kill a Mockingbird', 'Harper Lee', 'classics', 'used', 1150, 2600, 1, false, true, 'Very good — light shelf wear on cover'],
            ['Atomic Habits', 'James Clear', 'self-help-growth', 'new', 3950, null, 12, true, true, null],
            ['The Sealed Nectar', 'Safiur Rahman Mubarakpuri', 'islamic-books', 'new', 3200, null, 6, true, true, null],
            ['Rich Dad Poor Dad', 'Robert T. Kiyosaki', 'business-finance', 'bargain', 990, 2750, 4, false, true, 'Bargain copy — remainder mark on edge'],
            ['The Very Hungry Caterpillar', 'Eric Carle', 'childrens-books', 'new', 1850, null, 10, true, false, null],
            ['Pride and Prejudice', 'Jane Austen', 'classics', 'used', 850, 1900, 2, false, false, 'Good — name written inside cover'],
            ['Sapiens: A Brief History of Humankind', 'Yuval Noah Harari', 'biography-history', 'new', 4250, null, 5, true, true, null],
            ['The Power of Habit', 'Charles Duhigg', 'self-help-growth', 'used', 1300, 3400, 1, false, false, 'Like new'],
            ['Stories of the Prophets', 'Ibn Kathir', 'islamic-books', 'new', 2800, null, 7, false, true, null],
            ['Harry Potter and the Philosopher\'s Stone', 'J.K. Rowling', 'childrens-books', 'used', 1400, 3200, 2, true, false, 'Very good paperback'],
            ['Think and Grow Rich', 'Napoleon Hill', 'business-finance', 'bargain', 750, 1800, 6, false, false, 'Bargain — slight cover crease'],
            ['1984', 'George Orwell', 'classics', 'new', 1950, null, 9, false, true, null],
            ['The Diary of a Young Girl', 'Anne Frank', 'biography-history', 'used', 950, 2200, 1, false, false, 'Good — some yellowing'],
            ['Oxford Advanced Learner\'s Dictionary', 'Oxford University Press', 'education-reference', 'new', 6900, null, 3, true, false, null],
            ['The Kite Runner', 'Khaled Hosseini', 'fiction-literature', 'used', 1100, 2900, 2, false, true, 'Very good'],
            ['Don\'t Be Sad', 'Aid al-Qarni', 'islamic-books', 'new', 2600, null, 9, true, true, null],
            ['The Little Prince', 'Antoine de Saint-Exupéry', 'childrens-books', 'bargain', 690, 1600, 5, false, false, 'Bargain — gently read'],
            ['Deep Work', 'Cal Newport', 'self-help-growth', 'bargain', 1250, 3600, 3, false, false, 'Bargain — publisher overstock'],
            ['The Old Man and the Sea', 'Ernest Hemingway', 'classics', 'used', 650, 1500, 1, false, false, 'Fair — reading copy'],
            ['Long Walk to Freedom', 'Nelson Mandela', 'biography-history', 'new', 3600, null, 4, false, false, null],
            ['The Psychology of Money', 'Morgan Housel', 'business-finance', 'new', 3450, null, 10, true, true, null],
            ['Cambridge IGCSE English Workbook', 'Cambridge University Press', 'education-reference', 'used', 1500, 4200, 2, false, false, 'Good — few pencil marks, erasable'],
            ['One Hundred Years of Solitude', 'Gabriel García Márquez', 'fiction-literature', 'new', 2950, null, 4, false, false, null],
        ];

        foreach ($books as [$title, $author, $catSlug, $condition, $price, $compare, $stock, $featured, $best, $note]) {
            $slug = Str::slug($title);
            Book::firstOrCreate(['slug' => $slug], [
                'title' => $title,
                'author' => $author,
                'category_id' => $cat[$catSlug] ?? null,
                'condition' => $condition,
                'condition_note' => $note,
                'price' => $price,
                'compare_price' => $compare,
                'stock' => $stock,
                'language' => 'English',
                'format' => 'Paperback',
                'is_featured' => $featured,
                'is_bestseller' => $best,
                'is_active' => true,
                'description' => "{$title} by {$author} — a handpicked " . strtolower(Book::CONDITIONS[$condition]) . " copy from our shelves.\n\nEvery book is checked page by page before it is listed, packed carefully and delivered islandwide. Message us on WhatsApp if you would like photos of this exact copy.",
            ]);
        }

        $posts = [
            ['How we grade our used books', 'Every pre-loved book on our shelves is checked page by page. Here is what “Like new”, “Very good”, “Good” and “Fair” mean when you shop with us.',
                "When you buy a used book from Deen The Bookman, you should know exactly what will arrive at your door.\n\nLike new — no visible wear, clean pages, tight binding.\n\nVery good — light shelf wear on the cover, clean pages.\n\nGood — some wear, maybe a name inside the cover or a few pencil marks that can be erased.\n\nFair — a well-loved reading copy. Every page is present and readable.\n\nIf you are unsure about a copy, message us on WhatsApp and we will gladly send you photos."],
            ['10 books every young reader should own', 'A shortlist of timeless titles to start a child’s home library — and keep them reading for years.',
                "Building a home library is one of the best gifts you can give a child. Start with picture books that invite you to read aloud together, then move to early chapter books and timeless classics.\n\nVisit our Children's Books section for new, used and bargain copies of many favourites, and ask us for age-based recommendations any time."],
            ['Why bargain books are the smartest way to build a library', 'Remainders, overstock and gently used titles — what “bargain” means and why it is great value.',
                "Bargain books are brand new or nearly new titles that publishers or shops have in surplus. Some carry a small remainder mark on the edge, others have a slight cover crease — but the reading experience is exactly the same.\n\nThat means you can buy two or three books for the price of one. Browse our Bargain section — new finds are added every week."],
        ];
        foreach ($posts as $i => [$title, $excerpt, $body]) {
            Post::firstOrCreate(['slug' => Str::slug($title)], [
                'title' => $title,
                'excerpt' => $excerpt,
                'body' => $body,
                'is_published' => true,
                'published_at' => now()->subDays(($i + 1) * 5),
            ]);
        }

        if (Testimonial::count() === 0) {
            $samples = [
                ['Sample Customer', 'Colombo', 'Replace this with a real customer review from the admin panel (Admin → Reviews).', 5],
                ['Sample Customer', 'Kandy', 'Real reviews build trust — copy them from Google, Facebook or WhatsApp with the customer’s permission.', 5],
                ['Sample Customer', 'Galle', 'You can hide or delete these sample reviews at any time from the admin panel.', 5],
            ];
            foreach ($samples as $i => [$name, $loc, $msg, $rating]) {
                Testimonial::create(['name' => $name, 'location' => $loc, 'message' => $msg, 'rating' => $rating, 'sort_order' => $i, 'is_active' => true]);
            }
        }
    }
}
