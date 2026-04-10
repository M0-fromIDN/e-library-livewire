<?php

namespace App\Notifications;

use App\Models\Book;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class BookBorrowed extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private Book $book, private string $dueDate)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => "Book Borrowed Successfully",
            'message' => "You have borrowed '{$this->book->title}' by {$this->book->author}. Please return it by {$this->dueDate}.",
            'book_id' => $this->book->id,
            'type' => 'borrowed',
        ];
    }
}
