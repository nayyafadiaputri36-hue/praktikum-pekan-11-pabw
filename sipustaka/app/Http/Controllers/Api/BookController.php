<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index()
    {
        return response()->json(Book::all());
    }

    public function show(Book $book)
    {
        return response()->json($book);
    }

    public function store(StoreBookRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('cover')) {
            $data['cover'] = Storage::disk('local')
                ->putFile('covers', $request->file('cover'));
        }

        $book = Book::create($data);

        return response()->json([
            'message' => 'Buku berhasil ditambahkan',
            'data' => $book
        ], 201);
    }

    public function update(UpdateBookRequest $request, Book $book)
    {
        $data = $request->validated();

        if ($request->hasFile('cover')) {
            $oldCover = $book->cover;

            $data['cover'] = Storage::disk('local')
                ->putFile('covers', $request->file('cover'));

            if ($oldCover) {
                Storage::disk('local')->delete($oldCover);
            }
        }

        $book->update($data);

        return response()->json([
            'message' => 'Buku berhasil diperbarui',
            'data' => $book
        ]);
    }

    public function destroy(Book $book)
    {
        if ($book->cover) {
            Storage::disk('local')->delete($book->cover);
        }

        $book->delete();

        return response()->json([
            'message' => 'Buku berhasil dihapus'
        ]);
    }

    // Membuka cover buku
    public function cover(Book $book)
    {
        if (!$book->cover ||
            !Storage::disk('local')->exists($book->cover)) {
            abort(404, 'Cover tidak ditemukan');
        }

        return response()->file(
            Storage::disk('local')->path($book->cover)
        );
    }
}