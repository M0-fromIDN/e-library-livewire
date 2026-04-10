<?php

use App\Models\BorrowingRecord;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('My Borrowing History')] class extends Component
{
    public function render()
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        $borrowedBooks = auth()->user()
            ->borrowingRecords()
            ->with('book')
            ->orderBy('borrowed_at', 'desc')
            ->get();

        $returnedBooks = $borrowedBooks->filter(fn($record) => $record->returned_at !== null);
        $notReturnedBooks = $borrowedBooks->filter(fn($record) => $record->returned_at === null);

        return view('pages.borrowing-history', [
            'returnedBooks' => $returnedBooks,
            'notReturnedBooks' => $notReturnedBooks,
        ]);
    }

    public function returnBook(int $recordId): void
    {
        $record = BorrowingRecord::find($recordId);
        if (!$record || $record->user_id !== auth()->id()) {
            $this->dispatch('error', 'Record not found or access denied.');
            return;
        }

        if ($record->returned_at) {
            $this->dispatch('error', 'Book already returned.');
            return;
        }

        $record->update(['returned_at' => now()]);
        $this->dispatch('success', 'Book returned successfully.');
    }
};
?>

<div>
    <div class="hero">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px;">
            <div>
                <h2>My Borrowing History</h2>
                <p>View books you've borrowed and returned.</p>
            </div>

            <div style="text-align: right;">
                <div style="font-weight: bold;">
                    {{ auth()->user()->name }}
                    @if(auth()->user()->isAdmin()) <span style="color: #d97706;">[ADMIN]</span> @endif
                </div>
                <button type="button" onclick="window.location.href='/books'" style="margin-top: 8px;">Back to Books</button>
                <button type="button" wire:click="logout" style="margin-top: 8px;">Logout</button>
            </div>
        </div>
    </div>

    <div class="container">
        <h3>Books Not Returned</h3>
        @if($notReturnedBooks->count() > 0)
            <div class="book-grid">
                @foreach($notReturnedBooks as $record)
                    <div class="book-card">
                        <img src="{{ $record->book->image }}" alt="{{ $record->book->title }}" style="height: 250px; object-fit: cover;">
                        <h4>{{ $record->book->title }}</h4>
                        <p>{{ $record->book->author }}</p>
                        <p><strong>Borrowed:</strong> {{ $record->borrowed_at->format('M d, Y') }}</p>
                        <p><strong>Due:</strong> {{ $record->due_date->format('M d, Y') }}</p>
                        <button type="button" wire:click="returnBook({{ $record->id }})" style="background: #10b981;">Return Book</button>
                    </div>
                @endforeach
            </div>
        @else
            <p>You have no outstanding borrowed books.</p>
        @endif

        <h3 style="margin-top: 40px;">Books Returned</h3>
        @if($returnedBooks->count() > 0)
            <div class="book-grid">
                @foreach($returnedBooks as $record)
                    <div class="book-card">
                        <img src="{{ $record->book->image }}" alt="{{ $record->book->title }}" style="height: 250px; object-fit: cover;">
                        <h4>{{ $record->book->title }}</h4>
                        <p>{{ $record->book->author }}</p>
                        <p><strong>Borrowed:</strong> {{ $record->borrowed_at->format('M d, Y') }}</p>
                        <p><strong>Returned:</strong> {{ $record->returned_at->format('M d, Y') }}</p>
                    </div>
                @endforeach
            </div>
        @else
            <p>You have not returned any books yet.</p>
        @endif
    </div>

    <div class="footer">
        <p>© 2026 E-Library. All rights reserved.</p>
    </div>
</div>

<script>
document.addEventListener('livewire:initialized', () => {
    Livewire.on('success', (message) => {
        alert(message);
    });
    Livewire.on('error', (message) => {
        alert(message);
    });
});
</script>
