<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class ProductController extends Controller
{
    // Menampilkan halaman data users
    public function dashboard()
    {
        try {
            $data = User::all();
        } catch (\Exception $e) {
            // If DB/table doesn't exist yet, return empty collection so the view still renders
            $data = collect();
        }

        return view('data', compact('data'));
    }
}