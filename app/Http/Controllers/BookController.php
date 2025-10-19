<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function index()
    {
        // Ambil semua data buku beserta relasi author & genre
        $books = Book::with(['author', 'genre'])->get();

        // Kirim data 
        return response()->json([
            'status' => 'success',
            'message' => 'Daftar semua buku',
            'data' => $books
        ]);
    }
}