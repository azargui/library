<?php

namespace App\Livewire;

use App\Models\Book;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
class Search extends Component
{
    use WithPagination;

    public string $current_categorie = 'all';
    public string $current_type = '';
    public array $current_tags = [];
    public string $sortBy = 'none';

    public function updatingCurrentCategorie(): void { $this->resetPage(); }
    public function updatingCurrentType(): void { $this->resetPage(); }
    public function updatingCurrentTags(): void { $this->resetPage(); }
    public function updatingSortBy(): void { $this->resetPage(); }

    public function render()
    {
        $categories = \App\Models\Categorie::all();
        $types = \App\Models\Type::all();
        $tags = \App\Models\Tag::all();

        $allowedSorts = ['prix', 'created_at', 'designation', 'auteur'];
        $sortBy = in_array($this->sortBy, $allowedSorts) ? $this->sortBy : 'created_at';

        $books = Book::withCategorie($this->current_categorie)
            ->withType($this->current_type)
            ->withTags($this->current_tags)
            ->orderBy($sortBy, $sortBy === 'created_at' ? 'desc' : 'asc')
            ->paginate(10);

        return view('livewire.search', compact('books', 'categories', 'types', 'tags'));
    }
}
