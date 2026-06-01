<?php

use App\Events\BookActivityEvent;
use App\Models\Book;
use App\Models\BookLog;
use App\Models\User;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;

// ── Shared payload factory ────────────────────────────────────────────────────
// Returns the minimum valid POST data for BookController / BookApiController.
// uniqid() prevents unique-constraint violations between tests that skip RefreshDatabase.
function bookFormData(array $overrides = []): array
{
    return array_merge([
        'designation' => 'Test Book ' . uniqid(),
        'auteur'      => 'Jane Doe',
        'editeur'     => 'Test Publisher',
        'prix'        => 12.50,
        'type'        => 'Texte',
        'description' => 'A short description.',
        'categorie'   => 'Classique',
    ], $overrides);
}

// ══════════════════════════════════════════════════════════════════════════════
// 1. EVENT DISPATCHING
//    Event::fake() stops the listener from running — we only assert the event
//    itself was dispatched with the right payload.
// ══════════════════════════════════════════════════════════════════════════════

describe('Event Dispatching', function () {

    it('dispatches BookActivityEvent(created, web) when a book is stored via the web controller', function () {
        Event::fake();
        $user = User::factory()->create();

        $this->actingAs($user)
             ->post(route('book.store'), bookFormData())
             ->assertRedirect();

        Event::assertDispatched(BookActivityEvent::class, function (BookActivityEvent $e) {
            return $e->action === 'created' && $e->origin === 'web';
        });
    });

    it('dispatches BookActivityEvent(updated, web) carrying the correct book id', function () {
        $user = User::factory()->create();
        $book = Book::factory()->create();

        Event::fake();

        $this->actingAs($user)
             ->put(route('book.update', $book), bookFormData(['designation' => $book->designation]))
             ->assertRedirect();

        Event::assertDispatched(BookActivityEvent::class, function (BookActivityEvent $e) use ($book) {
            return $e->action === 'updated'
                && $e->origin === 'web'
                && $e->book->id === $book->id;
        });
    });

    it('dispatches BookActivityEvent(deleted, web) BEFORE the row is removed', function () {
        $user = User::factory()->create();
        $book = Book::factory()->create();

        Event::fake();

        $this->actingAs($user)
             ->delete(route('book.destroy', $book))
             ->assertRedirect();

        // Event must carry a fully-populated Book model (id still set)
        Event::assertDispatched(BookActivityEvent::class, function (BookActivityEvent $e) use ($book) {
            return $e->action === 'deleted'
                && $e->origin === 'web'
                && $e->book->id === $book->id
                && $e->book->designation === $book->designation;
        });
    });

    it('dispatches BookActivityEvent(created, api) when a book is stored via the API', function () {
        Event::fake();
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum')
             ->postJson('/api/books', bookFormData())
             ->assertOk();

        Event::assertDispatched(BookActivityEvent::class, function (BookActivityEvent $e) {
            return $e->action === 'created' && $e->origin === 'api';
        });
    });

    it('dispatches BookActivityEvent(deleted, api) when a book is deleted via the API', function () {
        $user = User::factory()->create();
        $book = Book::factory()->create();

        Event::fake();

        $this->actingAs($user, 'sanctum')
             ->deleteJson("/api/books/{$book->id}")
             ->assertOk();

        Event::assertDispatched(BookActivityEvent::class, function (BookActivityEvent $e) use ($book) {
            return $e->action === 'deleted'
                && $e->origin === 'api'
                && $e->book->id === $book->id;
        });
    });
});

// ══════════════════════════════════════════════════════════════════════════════
// 2. DATABASE LOGGING  (listener runs — Event::fake() is NOT used)
//    We assert actual rows inside book_logs after the full request cycle.
// ══════════════════════════════════════════════════════════════════════════════

describe('Database Logging via Listener', function () {

    it('inserts a book_logs row with action=created, origin=web, and the correct user_id', function () {
        $user    = User::factory()->create();
        $payload = bookFormData();

        $this->actingAs($user)
             ->post(route('book.store'), $payload);

        $this->assertDatabaseHas('book_logs', [
            'user_id'          => $user->id,
            'action'           => 'created',
            'origin'           => 'web',
            'book_designation' => $payload['designation'],
        ]);
    });

    it('inserts a book_logs row with action=updated containing the correct book_id', function () {
        $user = User::factory()->create();
        $book = Book::factory()->create();

        $this->actingAs($user)
             ->put(route('book.update', $book), bookFormData(['designation' => $book->designation]));

        $this->assertDatabaseHas('book_logs', [
            'user_id'          => $user->id,
            'action'           => 'updated',
            'origin'           => 'web',
            'book_id'          => $book->id,
            'book_designation' => $book->designation,
        ]);
    });

    it('preserves book_id and book_designation in book_logs after the books row is hard-deleted', function () {
        $user        = User::factory()->create();
        $book        = Book::factory()->create();
        $bookId      = $book->id;
        $designation = $book->designation;

        $this->actingAs($user)
             ->delete(route('book.destroy', $book));

        // Confirm the source row is gone
        $this->assertDatabaseMissing('books', ['id' => $bookId]);

        // Confirm the audit row survived with intact references
        $this->assertDatabaseHas('book_logs', [
            'action'           => 'deleted',
            'origin'           => 'web',
            'book_id'          => $bookId,
            'book_designation' => $designation,
        ]);
    });

    it('inserts a book_logs row with origin=api when a book is created via the API', function () {
        $user    = User::factory()->create();
        $payload = bookFormData();

        $this->actingAs($user, 'sanctum')
             ->postJson('/api/books', $payload);

        $this->assertDatabaseHas('book_logs', [
            'user_id'          => $user->id,
            'action'           => 'created',
            'origin'           => 'api',
            'book_designation' => $payload['designation'],
        ]);
    });

    it('inserts a book_logs row with origin=api when a book is deleted via the API', function () {
        $user   = User::factory()->create();
        $book   = Book::factory()->create();

        $this->actingAs($user, 'sanctum')
             ->deleteJson("/api/books/{$book->id}");

        $this->assertDatabaseHas('book_logs', [
            'action'  => 'deleted',
            'origin'  => 'api',
            'book_id' => $book->id,
            'user_id' => $user->id,
        ]);
    });

    it('produces exactly 3 book_logs rows for a full create → update → delete cycle', function () {
        $user = User::factory()->create();
        $data = bookFormData();

        // create
        $this->actingAs($user)->post(route('book.store'), $data);
        $book = Book::where('designation', $data['designation'])->firstOrFail();

        // update (keep the same designation to pass unique rule)
        $this->actingAs($user)->put(route('book.update', $book), bookFormData(['designation' => $book->designation]));

        // delete
        $this->actingAs($user)->delete(route('book.destroy', $book));

        expect(BookLog::where('user_id', $user->id)->count())->toBe(3);
    });
});

// ══════════════════════════════════════════════════════════════════════════════
// 3. FILE LOGGING  (listener runs — Log::spy() records calls for assertion)
// ══════════════════════════════════════════════════════════════════════════════

describe('File Logging via Listener', function () {

    it('calls Log::info once containing the book designation and the word "created" on web creation', function () {
        Log::spy();

        $user    = User::factory()->create();
        $payload = bookFormData();

        $this->actingAs($user)
             ->post(route('book.store'), $payload);

        Log::shouldHaveReceived('info')
            ->once()
            ->withArgs(function (string $msg) use ($payload) {
                return str_contains($msg, $payload['designation'])
                    && str_contains($msg, 'created');
            });
    });

    it('calls Log::info once containing "[api]" and "created" on API book creation', function () {
        Log::spy();

        $user    = User::factory()->create();
        $payload = bookFormData();

        $this->actingAs($user, 'sanctum')
             ->postJson('/api/books', $payload);

        Log::shouldHaveReceived('info')
            ->once()
            ->withArgs(function (string $msg) use ($payload) {
                return str_contains($msg, $payload['designation'])
                    && str_contains($msg, 'created')
                    && str_contains($msg, '[api]');
            });
    });
});
