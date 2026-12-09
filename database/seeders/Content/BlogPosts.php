<?php

namespace Database\Seeders\Content;

/**
 * Starter blog articles (HTML from the admin rich-text editor format).
 * Newest first: the first article gets the most recent publish date.
 *
 * @return array<int, array{0: string, 1: string, 2: string}> [title, excerpt, body]
 */
class BlogPosts
{
    public static function all(): array
    {
        return [
            [
                'A reader’s guide to rare and out-of-print books',
                'What makes a book rare, how to tell a first edition, how we track down titles that are no longer printed — and how to keep old books safe in Sri Lanka’s humid climate.',
                <<<'HTML'
<p>Every book lover has one: the title you read years ago and have never seen in a shop since. Maybe it was a school prize, a book from a grandparent’s shelf, or an edition with illustrations you still remember. Finding books like these has been part of our work for more than four decades — here is what we have learned along the way.</p>
<h2>Out of print is not the same as rare</h2>
<p>A book is <strong>out of print</strong> when the publisher no longer produces new copies. Thousands of good books go out of print every year, and many of them are still easy to find secondhand at fair prices.</p>
<p>A book is <strong>rare</strong> when very few copies survive, or when a particular copy has something special about it. Rarity usually comes from one or more of these:</p>
<ul>
<li><strong>Small print runs</strong> — local publications, early Sri Lankan imprints and limited editions.</li>
<li><strong>Age and survival</strong> — paper, especially in the tropics, does not last forever, so older copies in good condition become scarce.</li>
<li><strong>First editions</strong> of books that later became famous.</li>
<li><strong>Signed or inscribed copies</strong>, and books with an interesting history of ownership.</li>
<li><strong>Withdrawn or banned titles</strong> that were only available for a short time.</li>
</ul>
<h2>How to recognise a first edition</h2>
<p>Turn to the copyright page (the back of the title page). Many publishers print a “number line” such as <em>10 9 8 7 6 5 4 3 2 1</em> — if the lowest number is 1, it is usually a first printing. Others simply state “First published in…” with no later reprint dates listed. Rules differ between publishers and decades, so when in doubt, send us a photo of the copyright page and we will help you read it.</p>
<h2>What affects the value of an old book</h2>
<ul>
<li><strong>Condition</strong> — a clean, complete copy is always worth more than a damaged one.</li>
<li><strong>The dust jacket</strong> — for many twentieth-century books, the jacket is a large part of the value.</li>
<li><strong>Completeness</strong> — all pages, plates, maps and fold-outs present.</li>
<li><strong>Demand</strong> — a rare book that nobody is looking for is simply an old book. A sought-after title can be valuable even when it is not especially old.</li>
</ul>
<h2>How we search for a title for you</h2>
<p>Send us the details on WhatsApp — the title, the author, and anything else you remember, such as the cover, the edition or roughly when you read it. We check our own shelves and collection first, and keep your request on our list as new collections come in. When we find a copy, we send you photos and the price before you decide.</p>
<blockquote>Tip: even half-remembered details help. “A blue hardback about a lighthouse, read in the 1990s” has led us to the right book more than once.</blockquote>
<h2>Caring for old books in a humid climate</h2>
<p>Heat, humidity and insects are the biggest enemies of books in Sri Lanka. A few simple habits make a big difference:</p>
<ol>
<li><strong>Keep air moving.</strong> Do not pack books tightly against an outside wall; leave a little space behind the shelf.</li>
<li><strong>Avoid direct sunlight</strong>, which fades spines and dries out paper.</li>
<li><strong>Use silica gel sachets</strong> in closed cupboards and glass-fronted cases, and dry them out regularly.</li>
<li><strong>Open and dust books now and then.</strong> Books that are handled are less likely to develop mould or silverfish.</li>
<li><strong>Never store books in plastic bags</strong> for long periods — they trap moisture.</li>
<li><strong>Handle fragile copies with clean, dry hands</strong>, and support the spine when you open them.</li>
</ol>
<p>Small brown spots on the pages (called <em>foxing</em>) are common in older books and usually do not spread quickly if the book is kept dry. If you see white, fuzzy mould, keep that book away from the rest of your collection.</p>
<h2>Start your search</h2>
<p>Browse our <a href="/category/rare-out-of-print">Rare &amp; Out-of-Print</a> section, or simply message us the title you have been looking for. Finding it is half the fun.</p>
HTML,
            ],
            [
                'How we grade our used books',
                'Every pre-loved book on our shelves is checked page by page. Here is what “Like new”, “Very good”, “Good” and “Fair” mean when you shop with us.',
                <<<'HTML'
<p>When you buy a secondhand book online, you cannot pick it up and flip through it first. That is why every used book we list is checked page by page, and given an honest condition grade. Here is exactly what our grades mean, so you know what will arrive at your door.</p>
<h2>Our condition grades</h2>
<h3>Like new</h3>
<p>Looks unread or nearly so. Clean pages, a tight binding, and no writing, stamps or marks. The cover may show the faintest signs of having been on a shelf.</p>
<h3>Very good</h3>
<p>A carefully read copy. You may see light wear on the cover edges or a slightly creased spine, but the pages are clean and the binding is firm.</p>
<h3>Good</h3>
<p>A clearly used copy that is complete and perfectly readable. There may be a name written inside the cover, a few pencil marks, a creased cover or some yellowing of the pages. Anything more than that is mentioned in the condition note.</p>
<h3>Fair</h3>
<p>A well-loved reading copy — ideal when you want the text at the lowest price. Expect obvious wear such as a worn cover, notes in the margins or loose-feeling binding. Every page is present and readable.</p>
<h2>What we check before listing a book</h2>
<ul>
<li>All pages are present, in order and readable.</li>
<li>The binding holds together.</li>
<li>Writing, highlighting, stamps and stickers — and how much of it there is.</li>
<li>Water damage, mould, insect damage and strong smells (books with these problems are not sold as reading copies).</li>
<li>For textbooks and workbooks: whether exercises have been filled in.</li>
</ul>
<h2>Words you may see in our condition notes</h2>
<ul>
<li><strong>Ex-library</strong> — once part of a library, so it may have stamps, a pocket or a barcode label.</li>
<li><strong>Remainder mark</strong> — a small line or dot on the page edges added by the publisher to surplus stock. It does not affect reading at all.</li>
<li><strong>Foxing</strong> — small brown spots on the paper, common in older books.</li>
<li><strong>Inscription</strong> — a handwritten note or name, often from a gift.</li>
<li><strong>Reading copy</strong> — complete and readable, but not for collectors.</li>
</ul>
<h2>Want to see the exact copy?</h2>
<p>Many of our used books are single copies, so the one you order is the one we have checked. If you would like photos of the cover, the spine or a particular page before you buy, message us on WhatsApp with the book title and we will send them.</p>
<blockquote>If a book arrives in a worse condition than we described, contact us within 7 days and we will put it right.</blockquote>
HTML,
            ],
            [
                '10 books every young reader should own',
                'A shortlist of timeless titles to start a child’s home library — from first picture books to stories they will remember for life.',
                <<<'HTML'
<p>Building a home library is one of the best gifts you can give a child. Children who grow up with books they can reach, reread and call their own tend to keep reading for life. Here are ten timeless titles to start with, grouped by age — and many of them are easy to find secondhand at a fraction of the new price.</p>
<h2>For the youngest readers (ages 0–5)</h2>
<ul>
<li><strong><em>The Very Hungry Caterpillar</em> by Eric Carle</strong> — bright pictures, counting, days of the week and holes to poke little fingers through.</li>
<li><strong><em>Where the Wild Things Are</em> by Maurice Sendak</strong> — a short, brave adventure that is perfect for reading aloud at bedtime.</li>
<li><strong><em>The Gruffalo</em> by Julia Donaldson</strong> — clever rhymes that children learn by heart after just a few readings.</li>
</ul>
<h2>Early readers (ages 6–8)</h2>
<ul>
<li><strong><em>Charlotte’s Web</em> by E. B. White</strong> — a gentle story about friendship that is often a child’s first “real” chapter book.</li>
<li><strong><em>The Little Prince</em> by Antoine de Saint-Exupéry</strong> — short enough to read together, deep enough to return to as an adult.</li>
<li><strong><em>Fantastic Mr Fox</em> by Roald Dahl</strong> — funny, fast and a great introduction to Dahl’s books.</li>
</ul>
<h2>Confident readers (ages 9–12)</h2>
<ul>
<li><strong><em>Matilda</em> by Roald Dahl</strong> — a story that celebrates books, libraries and clever children.</li>
<li><strong><em>The Lion, the Witch and the Wardrobe</em> by C. S. Lewis</strong> — the classic doorway into a fantasy world.</li>
<li><strong><em>Harry Potter and the Philosopher’s Stone</em> by J. K. Rowling</strong> — the book that turned a generation into readers.</li>
<li><strong><em>Wonder</em> by R. J. Palacio</strong> — a moving story about kindness and being different.</li>
</ul>
<h2>Tips for a child’s first library</h2>
<ul>
<li><strong>Let them choose.</strong> A book they picked themselves is a book they will read.</li>
<li><strong>Keep books within reach</strong> — a low shelf or a basket on the floor works better than a high cupboard.</li>
<li><strong>Reread favourites.</strong> Reading the same story again and again is how young children build vocabulary and confidence.</li>
<li><strong>Mix new and secondhand.</strong> Board books and picture books survive well, so good used copies are excellent value.</li>
<li><strong>Read together</strong>, even after they can read on their own. Ten minutes a day makes a real difference.</li>
</ul>
<p>Browse our <a href="/category/childrens-books">Children’s Books</a> section for new, used and bargain copies, or message us on WhatsApp for recommendations for a particular age.</p>
HTML,
            ],
            [
                'Why bargain books are the smartest way to build a library',
                'Remainders, overstock and gently used titles — what “bargain” means, why it is great value, and how to make the most of every rupee.',
                <<<'HTML'
<p>Imported books are expensive, and prices have only gone up. Yet some of the best-read people we know built their libraries almost entirely from bargain shelves and secondhand stalls. Here is what “bargain” really means — and why it may be the smartest way to keep reading without stretching your budget.</p>
<h2>What is a bargain book?</h2>
<p>Our Bargain section is made up of three kinds of books:</p>
<ul>
<li><strong>Remainders</strong> — new books that publishers printed too many of. They are sold off cheaply and often carry a small mark on the page edges.</li>
<li><strong>Overstock and shop-soiled copies</strong> — new books with a slightly bent corner, a scuffed cover or a faded spine from sitting in a window display.</li>
<li><strong>Gently used copies</strong> priced to move, especially popular titles we have several copies of.</li>
</ul>
<p>In every case, the words on the page are exactly the same as in a full-price copy.</p>
<h2>Why it makes sense</h2>
<ul>
<li><strong>Read more for the same money.</strong> Often you can take home two or three bargain books for the price of one new one.</li>
<li><strong>Try new authors without the risk.</strong> If a book does not grab you, you have not lost much.</li>
<li><strong>Find the unexpected.</strong> Bargain shelves are full of excellent titles that simply did not become bestsellers.</li>
<li><strong>It is better for the planet.</strong> Every surplus book that finds a reader is one less book pulped.</li>
</ul>
<h2>How to shop the bargain shelves like a pro</h2>
<ol>
<li><strong>Check often.</strong> New bargain stock arrives regularly, and single copies go quickly.</li>
<li><strong>Read the condition note</strong> so you know whether a copy has a remainder mark or cover wear.</li>
<li><strong>Combine books in one order</strong> to reach free islandwide delivery.</li>
<li><strong>Think about gifts.</strong> Many bargain books are as good as new — perfect for birthdays and school prizes.</li>
<li><strong>Come to our pop-up book sales</strong>, where you can browse bargain tables in person.</li>
</ol>
<blockquote>A home library is not built in a day. A few good books at a time, chosen with care, adds up to a lifetime of reading.</blockquote>
<p>Ready to start? Browse the <a href="/shop?condition=bargain">Bargain Corner</a> — and if there is something specific you want, ask us on WhatsApp whether a cheaper copy is available.</p>
HTML,
            ],
        ];
    }
}
