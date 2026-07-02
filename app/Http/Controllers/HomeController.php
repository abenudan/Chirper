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
   public function store(Request $request)
{
    $validated = $request->validate([
        'message' => 'required|string|max:255',
    ], [
        'message.required' => 'Please write something to chirp!',
        'message.max' => 'Chirps must be 255 characters or less.',
    ]);

    Chirp::create([
        'message' => $validated['message'],
        'user_id' => null,
    ]);

    return redirect('/')->with('success', 'Chirp posted!');
}
}
