<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::all();
        return response()->json($books);
       
        
    }

  
    public function store(Request $request)
    {
        $validate = $request->validate([
            'title'=>'required|string|max:255',
            'author'=>'required|string|max:255',
            'publication_year'=>'required|digits:4|integer'
        ]);

        $book = Book::create($validate);
        return response()->json($book,201);
   
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $book = Book::findOrFail($id);
        return response()->json($book);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $book = Book::findOrFail($id);

        $validate = $request->validate([
            'title'=>'required|string|max:255',
            'author'=>'required|string|max:255',
            'publication_year'=>'required|digits:4|integer'
        ]);
        $book->update($validate);
        return response()->json($book);

        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);
        $book->delete();
        return response()->json(['message'=>'Book deleted successfully']);
    }
}
