<?php

namespace App\Events;

use App\Models\Book;

class BookActivityEvent
{
    public function __construct(
        public readonly Book $book,
        public readonly string $action,  // created | updated | deleted
        public readonly string $origin,  // web | api
    ) {}
}
