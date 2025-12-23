<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Type;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class bookController extends Controller
{
    public function index()
    {
 
        $books = Book::with('type')->get();

        return view('Admin.Book.index', compact('books'));
    }

    public function create()
    {
        $types = Type::all();
        return view('Admin.Book.create', compact('types'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titel'       => 'required|string|max:255',  
            'author'      => 'required|string|max:255',
            'publisher'   => 'required|string|max:255',
            'description' => 'required|string',
            'qtyInStock'  => 'required|integer|min:0',
            'price'       => 'required|numeric|min:0',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif',    
            'typeId'     => 'required|exists:types,id',
        ]);
$input = $request->except('image');
if ($request->hasFile('image')) {
    $image = $request->file('image');
    $imagePath = $image->store('Books', 'public');
    $input['imgUrl'] = Storage::url($imagePath);
}
        Book::create($input);

        return redirect()->route('book.index')->with('success', 'Book added successfully!');
    }

    public function show(Book $book)
    {
        return view('Admin.Book.details', compact('book'));
    }

    public function edit(Book $book)
    {
        $types = Type::all();
        return view('Admin.Book.edit', compact('book', 'types'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'titel'       => 'required|string|max:255',  
            'author'      => 'required|string|max:255',
            'publisher'   => 'required|string|max:255',
            'description' => 'required|string',
            'qtyInStock'  => 'required|integer|min:0',
            'price'       => 'required|numeric|min:0',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif',    
            'typeId'     => 'required|exists:types,id',
        ]);
$input = $request->except('image');
if ($request->hasFile('image')) {
    if ($book->imgUrl) {
        Storage::disk('public')->delete(str_replace('/storage', 'public', $book->imgUrl));
        
    }
     $image = $request->file('image');
    $imagePath = $image->store('Books', 'public');
    $input['imgUrl'] = Storage::url($imagePath);
    $book->update($input);

        return redirect()->route('book.index')->with('success', 'Book updated successfully!');
    }
}

    public function destroy(Book $book)
    {
        if($book->imgUrl) {
            Storage::disk('public')->delete(str_replace('/storage', 'public', $book->imgUrl));
        }
        $book->delete();

        return redirect()->route('book.index')->with('success', 'Book deleted successfully!');
    }
}
