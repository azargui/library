<?php

namespace App\Http\Controllers;

use App\Events\BookActivityEvent;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BookApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $book = Book::all();
        return response()->json($book);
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
        $book->auteur      = $request->input('auteur');
        $book->editeur     = $request->input('editeur');
        $book->categorie   = $request->input('categorie', 'Nouveau');
        $book->prix        = $request->input('prix');
        $book->type        = $request->input('type');
        $book->description = $request->input('description', '');
        $book->langue      = $request->input('langue', 'Francais');

        if ($request->hasFile('cover')) {
            $fileName = time().'_'.Str::random(16).'.'.$request->file('cover')->extension();
            $request->file('cover')->storeAs('covers', $fileName, 'public');
            $book->cover = $fileName;
        }
        $book->save();
        event(new BookActivityEvent($book, 'created', 'api'));
        return response()->json($book);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json(['message' => 'Book not found'], 404);
        }
        return response()->json($book);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json(['message' => 'Book not found'], 404);
        }

        $request->validate([
            'designation' => 'required|string|max:255',
            'auteur' => 'required|string|max:255',
            'editeur' => 'required|string|max:255',
            'prix' => 'required|numeric|min:0',
            'type'=>'required|string|max:255',
            'description'=>'nullable|string',
            'cover'=>'nullable|image|mimes:jpeg,jpg,png,gif'
        ]);

        $book->designation = $request->input('designation');
        $book->auteur      = $request->input('auteur');
        $book->editeur     = $request->input('editeur');
        $book->prix        = $request->input('prix');
        $book->type        = $request->input('type');
        if ($request->has('categorie'))   $book->categorie   = $request->input('categorie');
        if ($request->has('description')) $book->description = $request->input('description');
        if ($request->has('langue'))      $book->langue      = $request->input('langue');

        if ($request->hasFile('cover')){
            if ($book->cover) {
                Storage::disk('public')->delete('covers/' . $book->cover);
            }

            $fileName = time().'_'.Str::random(length: 16).'.'.$request->file('cover')->extension();
            $request->file('cover')->storeAs('covers', $fileName,'public');
            $book->cover = $fileName;
        }
        $book->save();
        event(new BookActivityEvent($book, 'updated', 'api'));
        return response()->json($book);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json(['message' => 'Book not found'], 404);
        }

        if ($book->cover) {
            Storage::disk('public')->delete('covers/' . $book->cover);
        }

        event(new BookActivityEvent($book, 'deleted', 'api'));
        $book->delete();
        return response()->json(['message' => 'Book deleted successfully']);
    }
}
