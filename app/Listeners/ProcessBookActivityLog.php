<?php

namespace App\Listeners;

use App\Events\BookActivityEvent;
use App\Models\BookLog;
use Illuminate\Support\Facades\Log;

class ProcessBookActivityLog
{
    public function handle(BookActivityEvent $event): void
    {
        $userId      = auth()->id();
        $ip          = request()->ip();
        $action      = $event->action;
        $origin      = $event->origin;
        $designation = $event->book->designation;
        $bookId      = $event->book->id;

        Log::info("Book [{$designation}] {$action} by user [{$userId}] from IP [{$ip}] via [{$origin}].");

        BookLog::create([
            'user_id'          => $userId,
            'action'           => $action,
            'book_id'          => $bookId,
            'book_designation' => $designation,
            'ip_address'       => $ip,
            'origin'           => $origin,
        ]);
    }
}
