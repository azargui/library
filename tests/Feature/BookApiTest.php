<?php

use App\Models\Book;
use App\Models\User;

// ── Helpers ──────────────────────────────────────────────────────────────────

function apiBookPayload(array $overrides = []): array
{
    return array_merge([
        'designation' => 'API Book ' . uniqid(),
        'auteur'      => 'Jane Doe',
        'editeur'     => 'Test Publisher',
        'prix'        => 19.99,
        'type'        => 'Texte',
        'categorie'   => 'Classique',
        'description' => 'A test description.',
    ], $overrides);
}

function apiUser(): User
{
    return User::factory()->create();
}

// ── Authorization ─────────────────────────────────────────────────────────────

describe('API authorization', function () {

    it('returns 401 on every books route when unauthenticated', function (string $method, string $url) {
        $this->json($method, $url)->assertUnauthorized();
    })->with([
        ['GET',    '/api/books'],
        ['GET',    '/api/books/1'],
        ['POST',   '/api/books'],
        ['PUT',    '/api/books/1'],
        ['DELETE', '/api/books/1'],
    ]);
});

// ── Index ─────────────────────────────────────────────────────────────────────

describe('GET /api/books', function () {

    it('returns all books as JSON', function () {
        Book::factory()->count(3)->create();

        $this->actingAs(apiUser(), 'sanctum')
            ->getJson('/api/books')
            ->assertOk()
            ->assertJsonCount(3);
    });

    it('returns an empty array when there are no books', function () {
        $this->actingAs(apiUser(), 'sanctum')
            ->getJson('/api/books')
            ->assertOk()
            ->assertExactJson([]);
    });
});

// ── Show ──────────────────────────────────────────────────────────────────────

describe('GET /api/books/{id}', function () {

    it('returns the correct book', function () {
        $book = Book::factory()->create();

        $this->actingAs(apiUser(), 'sanctum')
            ->getJson("/api/books/{$book->id}")
            ->assertOk()
            ->assertJsonFragment(['designation' => $book->designation]);
    });

    it('returns 404 for a missing book', function () {
        $this->actingAs(apiUser(), 'sanctum')
            ->getJson('/api/books/99999')
            ->assertNotFound();
    });
});

// ── Store ─────────────────────────────────────────────────────────────────────

describe('POST /api/books', function () {

    it('creates a book and returns it', function () {
        $payload = apiBookPayload();

        $this->actingAs(apiUser(), 'sanctum')
            ->postJson('/api/books', $payload)
            ->assertOk()
            ->assertJsonFragment(['designation' => $payload['designation']]);

        $this->assertDatabaseHas('books', ['designation' => $payload['designation']]);
    });

    it('returns 422 with an empty body', function () {
        $this->actingAs(apiUser(), 'sanctum')
            ->postJson('/api/books', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['designation', 'auteur', 'editeur', 'prix', 'type']);
    });

    it('returns 422 when designation is already taken', function () {
        $existing = Book::factory()->create();

        $this->actingAs(apiUser(), 'sanctum')
            ->postJson('/api/books', apiBookPayload(['designation' => $existing->designation]))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['designation']);
    });

    it('returns 422 when prix is negative', function () {
        $this->actingAs(apiUser(), 'sanctum')
            ->postJson('/api/books', apiBookPayload(['prix' => -5]))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['prix']);
    });
});

// ── Update ────────────────────────────────────────────────────────────────────

describe('PUT /api/books/{id}', function () {

    it('updates a book and returns it', function () {
        $book    = Book::factory()->create();
        $payload = apiBookPayload(['designation' => $book->designation, 'auteur' => 'Updated Author']);

        $this->actingAs(apiUser(), 'sanctum')
            ->putJson("/api/books/{$book->id}", $payload)
            ->assertOk()
            ->assertJsonFragment(['auteur' => 'Updated Author']);

        $this->assertDatabaseHas('books', ['id' => $book->id, 'auteur' => 'Updated Author']);
    });

    it('returns 404 for a missing book', function () {
        $this->actingAs(apiUser(), 'sanctum')
            ->putJson('/api/books/99999', apiBookPayload())
            ->assertNotFound();
    });

    it('returns 422 when required fields are missing', function () {
        $book = Book::factory()->create();

        $this->actingAs(apiUser(), 'sanctum')
            ->putJson("/api/books/{$book->id}", [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['designation', 'auteur', 'editeur', 'prix', 'type']);
    });

    it('returns 422 when designation is already taken by another book', function () {
        $bookA = Book::factory()->create();
        $bookB = Book::factory()->create();

        $this->actingAs(apiUser(), 'sanctum')
            ->putJson("/api/books/{$bookB->id}", apiBookPayload(['designation' => $bookA->designation]))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['designation']);
    });

    it('allows keeping a book\'s own designation on update', function () {
        $book = Book::factory()->create();

        $this->actingAs(apiUser(), 'sanctum')
            ->putJson("/api/books/{$book->id}", apiBookPayload(['designation' => $book->designation]))
            ->assertOk()
            ->assertJsonFragment(['designation' => $book->designation]);
    });
});

// ── Destroy ───────────────────────────────────────────────────────────────────

describe('DELETE /api/books/{id}', function () {

    it('deletes a book and returns a success message', function () {
        $book = Book::factory()->create();

        $this->actingAs(apiUser(), 'sanctum')
            ->deleteJson("/api/books/{$book->id}")
            ->assertOk()
            ->assertJson(['message' => 'Book deleted successfully']);

        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    });

    it('returns 404 for a missing book', function () {
        $this->actingAs(apiUser(), 'sanctum')
            ->deleteJson('/api/books/99999')
            ->assertNotFound();
    });
});
