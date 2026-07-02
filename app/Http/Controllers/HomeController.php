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
public function edit(Chirp $chirp)
{
    return view('chirps.edit', [
        'chirp' => $chirp,
    ]);
}

public function update(Request $request, Chirp $chirp)
{
    $validated = $request->validate([
        'message' => 'required|string|max:255',
    ], [
        'message.required' => 'Please write something to chirp!',
        'message.max' => 'Chirps must be 255 characters or less.',
    ]);

    $chirp->update($validated);

    return redirect('/')->with('success', 'Chirp updated!');
}

public function destroy(Chirp $chirp)
{
    $chirp->delete();

    return redirect('/')->with('success', 'Chirp deleted!');
}
}
