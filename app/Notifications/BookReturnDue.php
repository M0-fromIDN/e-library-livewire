<?php

namespace App\Notifications;

use App\Models\Book;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class BookReturnDue extends Notification implements ShouldQueue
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
            'title' => "Book Return Due",
            'message' => "The book '{$this->book->title}' by {$this->book->author} was due on {$this->dueDate}. Please return it as soon as possible.",
            'book_id' => $this->book->id,
            'type' => 'overdue',
        ];
    }
}
