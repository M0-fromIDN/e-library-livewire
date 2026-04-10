<?php

use App\Models\Book;
use App\Models\BorrowingRecord;
use App\Notifications\BookBorrowed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('E-Library')] class extends Component
{
    public string $search = '';
    public string $selectedCategory = '';
    public string $statusMessage = '';
    public string $messageClass = '';
    public array $selectedBook = [];
    public bool $showAdminPanel = false;
    public bool $showAddBookForm = false;
    public array $newBook = [
        'title' => '',
        'author' => '',
        'publisher' => '',
        'genre' => '',
        'type' => 'Non-fiction',
        'published_date' => '',
        'image' => '',
        'description' => '',
    ];

    public function render()
    {
        $books = Book::all()->toArray();
        $filteredBooks = $this->getFilteredBooks($books);
        $availableGenres = $this->getAvailableGenres($books);
        $borrowedBooks = [];

        if (auth()->check()) {
            $borrowedBooks = auth()->user()
                ->borrowingRecords()
                ->whereNull('returned_at')
                ->with('book')
                ->get()
                ->pluck('book.title')
                ->toArray();
        }

        return view('pages.books', [
            'books' => $filteredBooks,
            'availableGenres' => $availableGenres,
            'borrowedBooks' => $borrowedBooks,
        ]);
    }

    public function getFilteredBooks(array $books): array
    {
        $filtered = $books;

        if (trim($this->selectedCategory) !== '') {
            $filtered = array_filter($filtered, fn ($book) => $book['genre'] === $this->selectedCategory);
        }

        if (trim($this->search) !== '') {
            $keyword = mb_strtolower(trim($this->search));
            $filtered = array_filter($filtered, function ($book) use ($keyword) {
                return str_contains(mb_strtolower($book['title']), $keyword)
                    || str_contains(mb_strtolower($book['author']), $keyword)
                    || str_contains(mb_strtolower($book['genre']), $keyword);
            });
        }

        return array_values($filtered);
    }

    public function getAvailableGenres(array $books): array
    {
        $genres = array_unique(array_map(fn ($book) => $book['genre'], $books));
        sort($genres);
        return array_values($genres);
    }

    public function seeBook(int $bookId): void
    {
        $book = Book::find($bookId);
        if (!$book) {
            $this->statusMessage = 'Book not found.';
            $this->messageClass = 'alert-error';
            $this->selectedBook = [];
            return;
        }
        $this->selectedBook = $book->toArray();
        $this->statusMessage = "Showing details for '{$book->title}'.";
        $this->messageClass = 'alert-info';
    }

    public function borrowBook(int $bookId): void
    {
        if (!auth()->check()) {
            $this->statusMessage = 'Please login to borrow books.';
            $this->messageClass = 'alert-error';
            return;
        }

        $book = Book::find($bookId);
        if (!$book) {
            $this->statusMessage = 'Book not found.';
            $this->messageClass = 'alert-error';
            return;
        }

        $alreadyBorrowed = BorrowingRecord::where('user_id', auth()->id())
            ->where('book_id', $bookId)
            ->whereNull('returned_at')
            ->exists();

        if ($alreadyBorrowed) {
            $this->statusMessage = 'You have already borrowed this book.';
            $this->messageClass = 'alert-warning';
            return;
        }

        $dueDate = now()->addDays(14);
        BorrowingRecord::create([
            'user_id' => auth()->id(),
            'book_id' => $bookId,
            'borrowed_at' => now(),
            'due_date' => $dueDate,
        ]);

        auth()->user()->notify(new BookBorrowed($book, $dueDate->format('M d, Y')));

        $this->statusMessage = "You have borrowed '{$book->title}'. Due: " . $dueDate->format('M d, Y');
        $this->messageClass = 'alert-success';
        $this->dispatch('bookBorrowed');
    }

    public function toggleAdminPanel(): void
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            $this->statusMessage = 'Admin access required.';
            $this->messageClass = 'alert-error';
            return;
        }
        $this->showAdminPanel = !$this->showAdminPanel;
    }

    public function toggleAddBookForm(): void
    {
        $this->showAddBookForm = !$this->showAddBookForm;
        if (!$this->showAddBookForm) {
            $this->resetNewBook();
        }
    }

    public function addBook(): void
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            $this->statusMessage = 'Admin access required.';
            $this->messageClass = 'alert-error';
            return;
        }

        if (empty($this->newBook['title']) || empty($this->newBook['author']) || empty($this->newBook['published_date'])) {
            $this->statusMessage = 'Please fill required fields.';
            $this->messageClass = 'alert-error';
            return;
        }

        Book::create($this->newBook);
        $this->statusMessage = "Book '{$this->newBook['title']}' added!";
        $this->messageClass = 'alert-success';
        $this->resetNewBook();
        $this->showAddBookForm = false;
    }

    public function deleteBook(int $bookId): void
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            $this->statusMessage = 'Admin access required.';
            $this->messageClass = 'alert-error';
            return;
        }

        $book = Book::find($bookId);
        if (!$book) {
            $this->statusMessage = 'Book not found.';
            $this->messageClass = 'alert-error';
            return;
        }

        $title = $book->title;
        $book->delete();
        $this->statusMessage = "Book '{$title}' deleted.";
        $this->messageClass = 'alert-success';
    }

    public function resetNewBook(): void
    {
        $this->newBook = [
            'title' => '',
            'author' => '',
            'publisher' => '',
            'genre' => '',
            'type' => 'Non-fiction',
            'published_date' => '',
            'image' => '',
            'description' => '',
        ];
    }

    public function closeBookDetails(): void
    {
        $this->selectedBook = [];
        $this->statusMessage = '';
        $this->messageClass = '';
    }

    public function logout(): void
    {
        auth()->logout();
        $this->redirect('/login', navigate: true);
    }
};
?>

<div>
    <div class="hero">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px;">
            <div>
                <h2>Welcome to Your Digital Library</h2>
                <p>Explore books, borrow favorites, and view full details.</p>
            </div>

            <div style="text-align: right;">
                <div style="font-weight: bold;">
                    @auth
                        {{ auth()->user()->name }}
                        @if(auth()->user()->isAdmin()) <span style="color: #d97706;">[ADMIN]</span> @endif
                    @else
                        Guest
                    @endauth
                </div>
                @auth
                    @if(auth()->user()->isAdmin())
                        <button type="button" wire:click="toggleAdminPanel" style="margin-top: 8px; background: #d97706;">Admin</button>
                    @endif
                    <button type="button" onclick="window.location.href='/borrowing-history'" style="margin-top: 8px;">My History</button>
                    <button type="button" wire:click="logout" style="margin-top: 8px;">Logout</button>
                @else
                    <button type="button" onclick="window.location.href='/login'" style="margin-top: 8px;">Login</button>
                @endauth
            </div>
        </div>

        <div class="search-bar">
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Search books by title, author, or genre..."
            >
        </div>

        <div class="category-section" style="margin-top: 20px; padding: 15px; background: #fff; border-radius: 8px; border: 1px solid #eee;">
            <h4 style="margin-bottom: 12px;">Filter by Category</h4>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <button type="button" wire:click="$set('selectedCategory', '')" style="height: auto; padding: 8px 16px; {{ $this->selectedCategory === '' ? 'background: #333; color: white;' : 'background: #f0f0f0; color: #333;' }}">All</button>
                @foreach($availableGenres as $genre)
                    <button type="button" wire:click="$set('selectedCategory', '{{ $genre }}')" style="height: auto; padding: 8px 16px; {{ $this->selectedCategory === $genre ? 'background: #333; color: white;' : 'background: #f0f0f0; color: #333;' }}">{{ $genre }}</button>
                @endforeach
            </div>
        </div>
    </div>

    <div class="container">
        @if($statusMessage)
            <div class="alert {{ $messageClass }}" style="margin-bottom: 20px;">
                {{ $statusMessage }}
            </div>
        @endif

        @auth
            @if(auth()->user()->isAdmin() && $showAdminPanel)
                <div style="background: #fef3c7; padding: 20px; border-radius: 8px; margin-bottom: 20px; border: 2px solid #f59e0b;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                        <h3 style="margin: 0;">Admin Panel</h3>
                        <button type="button" wire:click="toggleAdminPanel" style="background: #666;">Close</button>
                    </div>

                    @if(!$showAddBookForm)
                        <button type="button" wire:click="toggleAddBookForm" style="background: #10b981; margin-bottom: 15px;">+ Add Book</button>
                    @endif

                    @if($showAddBookForm)
                        <div style="background: white; padding: 20px; border-radius: 8px; margin-bottom: 15px;">
                            <h4>Add New Book</h4>
                            <div style="display: grid; gap: 12px; margin-top: 15px;">
                                <input type="text" wire:model="newBook.title" placeholder="Title *" style="padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                                <input type="text" wire:model="newBook.author" placeholder="Author *" style="padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                                <input type="text" wire:model="newBook.publisher" placeholder="Publisher" style="padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                                <select wire:model="newBook.genre" style="padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                                    <option value="">Select Genre</option>
                                    @foreach(['Fiction', 'Non-fiction', 'Self-Help', 'Finance', 'History', 'Psychology', 'Science', 'Mystery', 'Dystopian'] as $g)
                                        <option value="{{ $g }}">{{ $g }}</option>
                                    @endforeach
                                </select>
                                <input type="date" wire:model="newBook.published_date" style="padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                                <input type="text" wire:model="newBook.image" placeholder="Image URL" style="padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                                <textarea wire:model="newBook.description" placeholder="Description" style="padding: 10px; border: 1px solid #ccc; border-radius: 4px; min-height: 80px;"></textarea>
                                <div style="display: flex; gap: 10px;">
                                    <button type="button" wire:click="addBook" style="background: #10b981;">Add</button>
                                    <button type="button" wire:click="toggleAddBookForm" style="background: #666;">Cancel</button>
                                </div>
                            </div>
                        </div>
                    @endif

                    <h4 style="margin-top: 20px;">Books</h4>
                    <div style="max-height: 400px; overflow-y: auto; border: 1px solid #ddd; border-radius: 4px;">
                        @forelse(\App\Models\Book::all() as $book)
                            <div style="padding: 15px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <strong>{{ $book->title }}</strong><br>
                                    <small>{{ $book->author }} • {{ $book->genre }}</small>
                                </div>
                                <button type="button" wire:click="deleteBook({{ $book->id }})" style="background: #ef4444;" onclick="return confirm('Delete?')">Delete</button>
                            </div>
                        @empty
                            <div style="padding: 15px; text-align: center; color: #999;">No books</div>
                        @endforelse
                    </div>
                </div>
            @endif
        @endauth

        <h3 style="margin-bottom: 20px;">Popular Books @if($selectedCategory) <span style="color: #666; font-size: 0.9em;">— {{ $selectedCategory }}</span> @endif</h3>

        @if(count($books) > 0)
            <div class="book-grid">
                @foreach($books as $book)
                    <div class="book-card">
                        <img src="{{ $book['image'] }}" alt="{{ $book['title'] }}" style="height: 250px; object-fit: cover;">
                        <h4 style="margin-top: 10px;">{{ $book['title'] }}</h4>
                        <p style="margin-top: 5px;">{{ $book['author'] }}</p>
                        <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-top: 12px;">
                            <button type="button" wire:click="seeBook({{ $book['id'] }})">Details</button>
                            @auth
                                <button type="button" wire:click="borrowBook({{ $book['id'] }})">Borrow</button>
                            @else
                                <button type="button" onclick="window.location.href='/login'" style="background: #6b7280;">Login</button>
                            @endauth
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <h4>No books found</h4>
                <p>Try another search</p>
            </div>
        @endif

        @if(!empty($selectedBook))
            <div class="book-details" style="margin-top: 40px; padding: 20px; border: 1px solid #ccc; border-radius: 8px; background: #fff;">
                <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px;">
                    <h3 style="margin: 0;">Book Information</h3>
                    <button type="button" wire:click="closeBookDetails" style="background: #6b7280; color: white; padding: 8px 12px; border: none; border-radius: 4px;">Close</button>
                </div>
                <div style="display: grid; gap: 8px; max-width: 700px; margin-top: 16px;">
                    <div><strong>Title:</strong> {{ $selectedBook['title'] }}</div>
                    <div><strong>Author:</strong> {{ $selectedBook['author'] }}</div>
                    <div><strong>Publisher:</strong> {{ $selectedBook['publisher'] }}</div>
                    <div><strong>Genre:</strong> {{ $selectedBook['genre'] }}</div>
                    <div><strong>Type:</strong> {{ $selectedBook['type'] }}</div>
                    <div><strong>Published:</strong> {{ \Illuminate\Support\Carbon::parse($selectedBook['published_date'])->format('F j, Y') }}</div>
                    <div><strong>Description:</strong> {{ $selectedBook['description'] }}</div>
                </div>
            </div>
        @endif
    </div>

    <div class="footer">
        <p>© 2026 E-Library. All rights reserved.</p>
    </div>
</div>

<script>
document.addEventListener('livewire:initialized', () => {
    Livewire.on('bookBorrowed', () => {
        alert('Book borrowed successfully!');
    });
});
</script>
