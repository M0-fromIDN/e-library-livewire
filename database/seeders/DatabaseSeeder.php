<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@library.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create regular viewer user
        User::create([
            'name' => 'Viewer User',
            'email' => 'viewer@library.com',
            'password' => bcrypt('password'),
            'role' => 'viewer',
        ]);

        // Seed books
        $books = [
            [
                'title' => 'Atomic Habits',
                'author' => 'James Clear',
                'publisher' => 'Avery',
                'genre' => 'Self-Help',
                'type' => 'Non-fiction',
                'published_date' => '2018-10-16',
                'image' => 'images/JamesClear.jpeg',
                'description' => 'A practical guide to building better habits and breaking bad ones.',
            ],
            [
                'title' => 'Rich Dad Poor Dad',
                'author' => 'Robert Kiyosaki',
                'publisher' => 'Warner Books',
                'genre' => 'Finance',
                'type' => 'Non-fiction',
                'published_date' => '1997-04-01',
                'image' => 'images/RobertKiyosaki.jpeg',
                'description' => 'A personal finance classic that compares two different financial mindsets.',
            ],
            [
                'title' => 'The Alchemist',
                'author' => 'Paulo Coelho',
                'publisher' => 'HarperCollins',
                'genre' => 'Fiction',
                'type' => 'Novel',
                'published_date' => '1988-04-15',
                'image' => 'images/PauloCoelho.jpeg',
                'description' => 'A spiritual journey about following your dreams and listening to your heart.',
            ],
            [
                'title' => '1984',
                'author' => 'George Orwell',
                'publisher' => 'Secker & Warburg',
                'genre' => 'Dystopian',
                'type' => 'Novel',
                'published_date' => '1949-06-08',
                'image' => 'images/GeorgeOrwell.jpeg',
                'description' => 'A chilling vision of a totalitarian future and the power of surveillance.',
            ],
            [
                'title' => 'To Kill a Mockingbird',
                'author' => 'Harper Lee',
                'publisher' => 'J. B. Lippincott & Co.',
                'genre' => 'Fiction',
                'type' => 'Novel',
                'published_date' => '1960-07-11',
                'image' => 'https://covers.openlibrary.org/b/id/8239331-M.jpg',
                'description' => 'A gripping tale of racial injustice and childhood innocence in the American South.',
            ],
            [
                'title' => 'The Great Gatsby',
                'author' => 'F. Scott Fitzgerald',
                'publisher' => 'Charles Scribner\'s Sons',
                'genre' => 'Fiction',
                'type' => 'Novel',
                'published_date' => '1925-04-10',
                'image' => 'https://covers.openlibrary.org/b/id/7999531-M.jpg',
                'description' => 'A classic novel about the American Dream, wealth, and love in the Jazz Age.',
            ],
            [
                'title' => 'Sapiens: A Brief History of Humankind',
                'author' => 'Yuval Noah Harari',
                'publisher' => 'Harper',
                'genre' => 'History',
                'type' => 'Non-fiction',
                'published_date' => '2011-01-01',
                'image' => 'https://covers.openlibrary.org/b/id/8239393-M.jpg',
                'description' => 'An exploration of the history of our species from the Stone Age to the modern age.',
            ],
            [
                'title' => 'Thinking, Fast and Slow',
                'author' => 'Daniel Kahneman',
                'publisher' => 'Farrar, Straus and Giroux',
                'genre' => 'Psychology',
                'type' => 'Non-fiction',
                'published_date' => '2011-10-25',
                'image' => 'https://covers.openlibrary.org/b/id/8248778-M.jpg',
                'description' => 'A groundbreaking work on how we think, make decisions, and perceive the world.',
            ],
            [
                'title' => 'The 7 Habits of Highly Effective People',
                'author' => 'Stephen Covey',
                'publisher' => 'Simon & Schuster',
                'genre' => 'Self-Help',
                'type' => 'Non-fiction',
                'published_date' => '1989-08-15',
                'image' => 'https://covers.openlibrary.org/b/id/8220487-M.jpg',
                'description' => 'Timeless principles for achieving personal and professional effectiveness.',
            ],
            [
                'title' => 'The Intelligent Investor',
                'author' => 'Benjamin Graham',
                'publisher' => 'Harper & Row',
                'genre' => 'Finance',
                'type' => 'Non-fiction',
                'published_date' => '1949-09-30',
                'image' => 'https://covers.openlibrary.org/b/id/8236547-M.jpg',
                'description' => 'A comprehensive guide to value investing and stock market fundamentals.',
            ],
            [
                'title' => 'Pride and Prejudice',
                'author' => 'Jane Austen',
                'publisher' => 'T. Egerton',
                'genre' => 'Fiction',
                'type' => 'Novel',
                'published_date' => '1813-01-28',
                'image' => 'https://covers.openlibrary.org/b/id/8241849-M.jpg',
                'description' => 'A romantic novel about manners, marriage, and social class in England.',
            ],
            [
                'title' => 'Brave New World',
                'author' => 'Aldous Huxley',
                'publisher' => 'Chatto & Windus',
                'genre' => 'Dystopian',
                'type' => 'Novel',
                'published_date' => '1932-07-30',
                'image' => 'https://covers.openlibrary.org/b/id/8239327-M.jpg',
                'description' => 'A futuristic world where society is controlled through conditioning and drugs.',
            ],
            [
                'title' => 'The Woman in Cabin 10',
                'author' => 'Ruth Ware',
                'publisher' => 'Harvill Secker',
                'genre' => 'Mystery',
                'type' => 'Novel',
                'published_date' => '2016-07-12',
                'image' => 'https://covers.openlibrary.org/b/id/8269644-M.jpg',
                'description' => 'A thrilling mystery set aboard a luxury yacht with a missing passenger.',
            ],
            [
                'title' => 'A Brief History of Time',
                'author' => 'Stephen Hawking',
                'publisher' => 'Bantam Books',
                'genre' => 'Science',
                'type' => 'Non-fiction',
                'published_date' => '1988-04-01',
                'image' => 'https://covers.openlibrary.org/b/id/8239430-M.jpg',
                'description' => 'An exploration of space, time, blackholes, and the universe\'s origins.',
            ],
            [
                'title' => 'Mindset: The New Psychology of Success',
                'author' => 'Carol Dweck',
                'publisher' => 'Random House',
                'genre' => 'Self-Help',
                'type' => 'Non-fiction',
                'published_date' => '2006-02-28',
                'image' => 'https://covers.openlibrary.org/b/id/8236540-M.jpg',
                'description' => 'How a growth mindset can lead to greater achievement and success.',
            ],
            [
                'title' => 'The Money Game',
                'author' => 'Adam Smith',
                'publisher' => 'Harper Press',
                'genre' => 'Finance',
                'type' => 'Non-fiction',
                'published_date' => '1967-03-15',
                'image' => 'https://covers.openlibrary.org/b/id/8236550-M.jpg',
                'description' => 'An engaging look at psychology, investing, and wealth management.',
            ],
            [
                'title' => 'Wuthering Heights',
                'author' => 'Emily Brontë',
                'publisher' => 'Thomas Cautley Newby',
                'genre' => 'Fiction',
                'type' => 'Novel',
                'published_date' => '1847-12-23',
                'image' => 'https://covers.openlibrary.org/b/id/8239329-M.jpg',
                'description' => 'A dark, passionate story of love and revenge on the Yorkshire moors.',
            ],
            [
                'title' => 'The Hunger Games',
                'author' => 'Suzanne Collins',
                'publisher' => 'Scholastic',
                'genre' => 'Dystopian',
                'type' => 'Novel',
                'published_date' => '2008-09-14',
                'image' => 'https://covers.openlibrary.org/b/id/8240242-M.jpg',
                'description' => 'A teenager must fight for survival in a dystopian reality TV competition.',
            ],
            [
                'title' => 'The Da Vinci Code',
                'author' => 'Dan Brown',
                'publisher' => 'Doubleday',
                'genre' => 'Mystery',
                'type' => 'Novel',
                'published_date' => '2003-03-18',
                'image' => 'https://covers.openlibrary.org/b/id/8252819-M.jpg',
                'description' => 'A fast-paced mystery involving art, history, and religious secrets.',
            ],
            [
                'title' => 'A Thousand Splendid Suns',
                'author' => 'Khaled Hosseini',
                'publisher' => 'Riverhead Books',
                'genre' => 'Fiction',
                'type' => 'Novel',
                'published_date' => '2007-05-22',
                'image' => 'https://covers.openlibrary.org/b/id/8239319-M.jpg',
                'description' => 'Two women form an unlikely bond amid the chaos of Afghanistan.',
            ],
            [
                'title' => 'Zero to One',
                'author' => 'Peter Thiel',
                'publisher' => 'Crown Business',
                'genre' => 'Finance',
                'type' => 'Non-fiction',
                'published_date' => '2014-10-07',
                'image' => 'https://covers.openlibrary.org/b/id/8247985-M.jpg',
                'description' => 'Notes on startups and how to build the future of business.',
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
