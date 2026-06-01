<?php

namespace App\Http\Controllers;

use App\Events\BookActivityEvent;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::all();
        return view('book.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('book.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'designation' => 'required|unique:books,designation|string|max:255',
            'auteur' => 'required|string|max:255',
            'editeur' => 'required|string|max:255',
            'prix' => 'required|numeric|min:0',
            'type'=>'required|string|max:255',
            'description'=>'nullable|string',
            'cover'=>'nullable|image|mimes:jpeg,jpg,png,gif'
        ]);
        $book = new Book;
        $book->designation = $request->input('designation');
        $book->auteur = $request->input('auteur');
        $book->editeur = $request->input('editeur');
        $book->categorie = $request->input('categorie');
        $book->prix = $request->input('prix');
        $book->type = $request->input('type');
        $book->description = $request->input('description');

        if ($request->hasFile('cover')){
            $fileName = time().'_'.Str::random(length: 16).'.'.$request->file('cover')->extension();
            $request->file('cover')->storeAs('covers', $fileName,'public');
            $book->cover = $fileName;
            //$book->path = $filePath;
        }

        $book->save();
        event(new BookActivityEvent($book, 'created', 'web'));
        return redirect('book')->with('success', 'Book created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $book = Book::findOrFail($id);
        return view('book.show', compact('book'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $book = Book::findOrFail($id);
        return view('book.edit', compact('book'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,Book $book)
    {

        //$book = Book::findOrFail($id);
        $validatedData = $request->validate([
            'designation' => [
                'required',
                'max:255',
                'string',
                Rule::unique('books','designation')->ignore($book->id)
            ],
            'auteur' => 'required|string|max:255',
            'prix' => 'required|numeric|min:0',
            'type'=>'required|string|max:255',
            'description'=>'nullable|string',
            'cover'=>'nullable|image|mimes:jpeg,jpg,png,gif'
        ]);
        if($request->hasFile('cover')){
            $oldCover = $book->cover;

            $fileName = time() . '_' . Str::random(16) . '.' . $request->file('cover')->extension();
            $request->file('cover')->storeAs('covers', $fileName,  'public');

            $validatedData['cover'] = $fileName;

            if($oldCover && $oldCover !== 'no_cover.jpg' && Storage::disk('public')->exists('covers/' . $oldCover)){
                Storage::disk('public')->delete('covers/' . $oldCover);
            }

        }
        $bookUpdated = $book->update($validatedData);

        if ($bookUpdated) {
            event(new BookActivityEvent($book, 'updated', 'web'));
            return redirect('book/'.$book->id)->with('success', 'Book updated successfully.');
        }
        Log::error('book not updated with id '.$book->id. '. for ip '.$request->ip().'.');
        return redirect( url()->previous())->withInput()->with('error', 'book not updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        $oldCover = $book->cover;

        if($oldCover && $oldCover !== 'no_cover.jpg' && Storage::disk('public')->exists('covers/' . $oldCover)){
            Storage::disk('public')->delete('covers/' . $oldCover);
        }

        event(new BookActivityEvent($book, 'deleted', 'web'));
        $book->delete();
        return redirect('book')->with('success', 'Book deleted successfully.');
    }
    function search(Request $request){
        $categories = \App\Models\Categorie::all();
        $types = \App\Models\Type::all();
        $tags = \App\Models\tag::all();

        $allowdSorts = ['prix', 'created_at', 'designation'];
        $sortBy = $request->get('sort_by', 'created_at');
        if (!in_array($sortBy,$allowdSorts)){
            $sortBy = 'created_at';
        }

        $books = Book::orderBy($sortBy, $sortBy == 'created_at' ? 'desc' : 'asc')->paginate(10);

        return view('livewire.search', compact(['books', 'categories', 'types', 'tags']));
    }
}

