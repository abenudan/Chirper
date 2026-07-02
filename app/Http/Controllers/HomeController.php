<?php

namespace App\Http\Controllers;

use App\Models\Chirp;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
    use AuthorizesRequests;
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

    $chirp = new Chirp($validated);
    $chirp->user_id = auth()->id();
    $chirp->save();

    return redirect('/')->with('success', 'Chirp posted!');
}
public function edit(Chirp $chirp)
{
    $this->authorize('update', $chirp);

    return view('chirps.edit', [
        'chirp' => $chirp,
    ]);
}

public function update(Request $request, Chirp $chirp)
{
    $this->authorize('update', $chirp);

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
    $this->authorize('delete', $chirp);

    $chirp->delete();

    return redirect('/')->with('success', 'Chirp deleted!');
}
}
