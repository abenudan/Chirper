<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Chirper</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="max-w-xl mx-auto mt-10">
        <h1 class="text-2xl font-bold mb-4">Chirper</h1>
         <x-notification />
<form method="POST" action="/chirps" class="mb-6">
    @csrf
    <textarea
        name="message"
        placeholder="What's happening?"
        maxlength="255"
        class="w-full border rounded p-2"
    >{{ old('message') }}</textarea>

    @error('message')
        <p class="text-red-500 text-sm">{{ $message }}</p>
    @enderror

    <button type="submit" class="mt-2 bg-blue-500 text-white px-4 py-2 rounded">
        Chirp
    </button>
</form>
        @forelse ($chirps as $chirp)
            <x-chirp :chirp="$chirp" />
        @empty
            <p>No chirps yet. Be the first!</p>
        @endforelse
    </div>
</body>
</html>