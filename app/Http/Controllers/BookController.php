<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;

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
        Log::info('book created with id '.$book->id. '. for ip '.$request->ip().'.');
        return redirect('book')->with('success', 'created item successfuly');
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
            Log::info('book updated with id '.$book->id. '. for ip '.$request->ip().'.');
            return redirect('book/'.$book->id)->with('success', 'updated item successfuly');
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

        $book->delete();
        Log::info('book deleted with id '.$book->id.'.');
        return redirect('book')->with('success', 'Deleted item succussfuly');
    }
    function search(Request $request){
        $categories = \App\Models\Categorie::all();
        $types = \App\Models\Type::all();
        $tags = \App\Models\tag::all();

        $allowdSorts = ['prix', 'create_at', 'designation'];
        $sortBy = $request->get('sort_by', 'created_at');
        if (!in_array($sortBy,$allowdSorts)){
            $sortBy = 'created_at';
        }

        $books = Book::orderBy($sortBy)->paginate(10);

        return view('book.search_', compact(['books', 'categories', 'types', 'tags']));
    }
}

