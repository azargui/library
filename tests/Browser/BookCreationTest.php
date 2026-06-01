<?php

use App\Models\Book;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;

uses(DatabaseMigrations::class);

// ── Helpers ───────────────────────────────────────────────────────────────────

/**
 * Fill all required fields of the book creation form.
 */
function fillBookForm(Browser $browser, array $overrides = []): Browser
{
    $data = array_merge([
        'designation' => 'Dusk Test Book',
        'type'        => 'Texte',
        'auteur'      => 'Jane Dusk',
        'editeur'     => 'Dusk Publisher',
        'categorie'   => 'Classique',
        'prix'        => '24.99',
        'description' => 'A book created by Dusk.',
    ], $overrides);

    return $browser
        ->type('input[name="designation"]', $data['designation'])
        ->type('input[name="type"]',        $data['type'])
        ->type('input[name="auteur"]',      $data['auteur'])
        ->type('input[name="editeur"]',     $data['editeur'])
        ->type('input[name="categorie"]',   $data['categorie'])
        ->type('input[name="prix"]',        $data['prix'])
        ->type('input[name="description"]', $data['description']);
}

// ── Tests ─────────────────────────────────────────────────────────────────────

test('can create a book with valid data', function () {
    $this->browse(function (Browser $browser) {
        $browser
            ->visit('/lang/en')
            ->visit('/book/create')
            ->assertPresent('input[name="designation"]');

        fillBookForm($browser);

        $browser
            ->press('Add')
            ->assertPathIs('/book')
            ->assertSee('Book created successfully.');

        expect(Book::where('designation', 'Dusk Test Book')->exists())->toBeTrue();
    });
});

test('shows validation errors when form is submitted empty', function () {
    $this->browse(function (Browser $browser) {
        $browser
            ->visit('/book/create')
            ->press('Add')
            ->assertPathIs('/book/create')
            ->assertSee('Please fix the following errors:')
            ->assertSee('The designation field is required.')
            ->assertSee('The auteur field is required.')
            ->assertSee('The editeur field is required.')
            ->assertSee('The prix field is required.')
            ->assertSee('The type field is required.');
    });
});

test('shows a validation error for a duplicate designation', function () {
    Book::factory()->create(['designation' => 'Existing Book']);

    $this->browse(function (Browser $browser) {
        $browser
            ->visit('/book/create');

        fillBookForm($browser, ['designation' => 'Existing Book']);

        $browser
            ->press('Add')
            ->assertPathIs('/book/create')
            ->assertSee('The designation has already been taken.');
    });
});

test('old input is preserved after a failed submission', function () {
    $this->browse(function (Browser $browser) {
        $browser
            ->visit('/book/create');

        fillBookForm($browser, [
            'designation' => '',
            'auteur'      => 'Preserved Author',
        ]);

        $browser
            ->press('Add')
            ->assertPathIs('/book/create')
            ->assertInputValue('input[name="auteur"]', 'Preserved Author');
    });
});

test('created book appears on the book index page', function () {
    $this->browse(function (Browser $browser) {
        $browser
            ->visit('/book/create');

        fillBookForm($browser, ['designation' => 'Visible On Index']);

        $browser
            ->press('Add')
            ->assertPathIs('/book')
            ->assertSee('Visible On Index');
    });
});
