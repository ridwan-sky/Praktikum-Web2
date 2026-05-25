<?php

namespace App\Http\Controllers;

use App\Exports\BookExport;
use App\Imports\BookImport;
use App\Models\Book;
use App\Models\Bookshelf;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;



class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
{
    $search = $request->search;

    $books = Book::when($search, function ($query, $search) {
        return $query->where('title', 'like', "%{$search}%")
                     ->orWhere('author', 'like', "%{$search}%");
    })->get();

    return view('books.index', compact('books'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['bookshelves'] = Bookshelf::pluck('name', 'id');

        return view('books.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'year' => 'required|integer|digits:4|min:1950|max:' . date('Y'),
            'publisher' => 'required|max:255',
            'city' => 'required|max:255',
            'cover' => 'required|image',
            'bookshelf_id' => 'required',
        ]);

        // Upload cover
        if ($request->hasFile('cover')) {

            $path = $request->file('cover')->storeAs(
                'cover_buku',
                'cover_buku_' . time() . '.' . $request->file('cover')->extension(),
                'public'
            );

            $validated['cover'] = basename($path);
        }

        Book::create($validated);

        return redirect()->route('book.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['book'] = Book::findOrFail($id);
        $data['bookshelves'] = Bookshelf::pluck('name', 'id');

        return view('books.update', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'year' => 'required|integer|digits:4|min:1950|max:' . date('Y'),
            'publisher' => 'required|max:255',
            'city' => 'required|max:255',
            'cover' => 'nullable|image',
            'bookshelf_id' => 'required',
        ]);

        $book = Book::findOrFail($id);

        // Jika upload cover baru
        if ($request->hasFile('cover')) {

            // Hapus cover lama
            if ($book->cover != null) {
                Storage::disk('public')->delete('cover_buku/' . $book->cover);
            }

            // Upload cover baru
            $path = $request->file('cover')->storeAs(
                'cover_buku',
                'cover_buku_' . time() . '.' . $request->file('cover')->extension(),
                'public'
            );

            $validated['cover'] = basename($path);
        }

        $book->update($validated);

        return redirect()->route('book.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);

        // Hapus cover jika ada
        if ($book->cover != null) {
            Storage::disk('public')->delete('cover_buku/' . $book->cover);
        }

        $book->delete();

        return redirect()->route('book.index');
    }

    public function print_pdf(){
        $books = Book::all();

        $pdf = Pdf::loadView('books.print', ['books' => $books]);
        return $pdf->download('data_buku_pdf');
    }

    public function export()
    {
        return Excel::download(new BookExport(),'data-buku.xlsx');
    }

    public function import(Request $req)
    {
        $validated = $req->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new BookImport(), $req->file('file'));

        return redirect()->route('book.index');
    }
}