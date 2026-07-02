<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Chirp;


class HomeController extends Controller
{
    //
      public function index()
    {
        $chirps = Chirp::latest()->get();

        return view('home', [
            'chirps' => $chirps,
        ]);
    }
}
