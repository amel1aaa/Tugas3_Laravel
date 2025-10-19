<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Genre;

class GenresController extends Controller
{
    public function index(){
       $genres = Genre::all();
        
       //kirim data
       return response()->json([
        'succes' => 'true',
        'message' => 'Data genre berhasil diambil',
        'data' => $genres
        ],200); 
    }
}