<?php

use App\Mail\BookMail;
use App\Models\Book;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

// ── Helpers ───────────────────────────────────────────────────────────────────

function webBookPayload(array $overrides = []): array
{
    return array_merge([
        'designation' => 'Web Book ' . uniqid(),
        'auteur'      => 'John Doe',
        'editeur'     => 'Web Publisher',
        'prix'        => 9.99,
        'type'        => 'Texte',
        'categorie'   => 'Classique',
        'description' => 'A description.',
    ], $overrides);
}

function webUser(): User
{
    return User::factory()->create();
}

// ── Create / Store ────────────────────────────────────────────────────────────

describe('POST /book (store)', function () {

    it('creates a book and redirects with a success flash', function () {
        $payload = webBookPayload();

        $this->actingAs(webUser())
            ->post(route('book.store'), $payload)
            ->assertRedirect(route('book.index'))
            ->assertSessionHas('success', 'Book created successfully.');

        $this->assertDatabaseHas('books', ['designation' => $payload['designation']]);
    });

    it('redirects back with errors when the form is empty', function () {
        $this->actingAs(webUser())
            ->post(route('book.store'), [])
            ->assertRedirect()
            ->assertSessionHasErrors(['designation', 'auteur', 'editeur', 'prix', 'type']);
    });

    it('redirects back with a validation error for a duplicate designation', function () {
        $existing = Book::factory()->create();

        $this->actingAs(webUser())
            ->post(route('book.store'), webBookPayload(['designation' => $existing->designation]))
            ->assertRedirect()
            ->assertSessionHasErrors(['designation']);
    });

    it('redirects back with an error when prix is negative', function () {
        $this->actingAs(webUser())
            ->post(route('book.store'), webBookPayload(['prix' => -1]))
            ->assertRedirect()
            ->assertSessionHasErrors(['prix']);
    });
});

// ── Edit / Update ─────────────────────────────────────────────────────────────

describe('PUT /book/{book} (update)', function () {

    it('updates a book and redirects with a success flash', function () {
        $book = Book::factory()->create();

        $this->actingAs(webUser())
            ->put(route('book.update', $book), webBookPayload([
                'designation' => $book->designation,
                'auteur'      => 'New Author',
            ]))
            ->assertRedirect(route('book.show', $book->id))
            ->assertSessionHas('success', 'Book updated successfully.');

        $this->assertDatabaseHas('books', ['id' => $book->id, 'auteur' => 'New Author']);
    });

    it('redirects back with errors when required fields are missing', function () {
        $book = Book::factory()->create();

        $this->actingAs(webUser())
            ->put(route('book.update', $book), [])
            ->assertRedirect()
            ->assertSessionHasErrors(['designation', 'auteur', 'prix', 'type']);
    });

    it('allows updating a book keeping its own designation (unique-ignore self)', function () {
        $book = Book::factory()->create();

        $this->actingAs(webUser())
            ->put(route('book.update', $book), webBookPayload([
                'designation' => $book->designation,
            ]))
            ->assertRedirect(route('book.show', $book->id))
            ->assertSessionHas('success', 'Book updated successfully.');
    });
});

// ── Destroy ───────────────────────────────────────────────────────────────────

describe('DELETE /book/{book} (destroy)', function () {

    it('deletes a book and redirects with a success flash', function () {
        $book = Book::factory()->create();

        $this->actingAs(webUser())
            ->delete(route('book.destroy', $book))
            ->assertRedirect(route('book.index'))
            ->assertSessionHas('success', 'Book deleted successfully.');

        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    });
});

// ── Index / Show ──────────────────────────────────────────────────────────────

describe('GET /book (index)', function () {

    it('returns 200 and lists books', function () {
        Book::factory()->count(2)->create();

        $this->actingAs(webUser())
            ->get(route('book.index'))
            ->assertOk();
    });
});

describe('GET /book/{book} (show)', function () {

    it('returns 200 and shows the correct book', function () {
        $book = Book::factory()->create();

        $this->actingAs(webUser())
            ->get(route('book.show', $book))
            ->assertOk()
            ->assertSee($book->designation);
    });

    it('returns 404 for a missing book', function () {
        $this->actingAs(webUser())
            ->get(route('book.show', 99999))
            ->assertNotFound();
    });
});

// ── Create / Edit forms ───────────────────────────────────────────────────────

describe('GET /book/create', function () {

    it('returns 200', function () {
        $this->actingAs(webUser())
            ->get(route('book.create'))
            ->assertOk();
    });
});

describe('GET /book/{book}/edit', function () {

    it('returns 200 with the book data pre-filled', function () {
        $book = Book::factory()->create();

        $this->actingAs(webUser())
            ->get(route('book.edit', $book))
            ->assertOk()
            ->assertSee($book->designation);
    });

    it('returns 404 for a missing book', function () {
        $this->actingAs(webUser())
            ->get(route('book.edit', 99999))
            ->assertNotFound();
    });
});

// ── Search page ───────────────────────────────────────────────────────────────

describe('GET /search', function () {

    it('returns 200', function () {
        $this->actingAs(webUser())
            ->get(route('book.search'))
            ->assertOk();
    });
});

// ── Mail ──────────────────────────────────────────────────────────────────────

describe('POST /sendBook/{book}', function () {

    it('sends the book email and redirects with a success flash', function () {
        Mail::fake();

        $user = webUser();
        $book = Book::factory()->create();

        $this->actingAs($user)
            ->post(route('book.sendBookViaEmail', $book))
            ->assertRedirect()
            ->assertSessionHas('success');

        Mail::assertSent(BookMail::class, function (BookMail $mail) use ($user, $book) {
            return $mail->book->id === $book->id
                && $mail->name === $user->name
                && $mail->hasTo($user->email);
        });
    });

    it('redirects guests to login', function () {
        $book = Book::factory()->create();

        $this->post(route('book.sendBookViaEmail', $book))
            ->assertRedirect(route('login'));
    });
});
