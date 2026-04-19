<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class MahasiswaController extends Controller
{
    public function index()
    {
        return view('mahasiswa.index');
    }

    public function getData()
    {
        $path = resource_path('json/mahasiswa.json');
        
        if (!File::exists($path)) {
            return response()->json(['error' => 'File tidak ditemukan'], 404);
        }

        $json = File::get($path);
        $data = json_decode($json);

        return response()->json($data);
    }
}