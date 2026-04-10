<?php

namespace App\Console\Commands;

use App\Models\BorrowingRecord;
use App\Notifications\BookReturnDue;
use Illuminate\Console\Command;

class NotifyOverdueBooks extends Command
{
    protected $signature = 'books:notify-overdue';
    protected $description = 'Send notifications for overdue borrowed books';

    public function handle()
    {
        $this->info('Checking for overdue books...');

        // Find all active borrowing records that are overdue and haven't been notified yet
        $overdueRecords = BorrowingRecord::where('returned_at', null)
            ->where('due_date', '<', now())
            ->where('overdue_notified', false)
            ->with('user', 'book')
            ->get();

        if ($overdueRecords->isEmpty()) {
            $this->info('No overdue books found.');
            return;
        }

        foreach ($overdueRecords as $record) {
            $record->user->notify(new BookReturnDue($record->book, $record->due_date->format('M d, Y')));
            $record->update(['overdue_notified' => true]);

            $this->line("Notified {$record->user->name} about overdue book: {$record->book->title}");
        }

        $this->info("Sent {$overdueRecords->count()} overdue notifications.");
    }
}
