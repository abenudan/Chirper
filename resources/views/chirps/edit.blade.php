<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Chirp</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="max-w-xl mx-auto mt-10">
        <h1 class="text-2xl font-bold mb-4">Edit Chirp</h1>

        <form method="POST" action="/chirps/{{ $chirp->id }}" class="mb-6">
            @csrf
            @method('PUT')

            <textarea
                name="message"
                maxlength="255"
                class="w-full border rounded p-2"
            >{{ old('message', $chirp->message) }}</textarea>

            @error('message')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror

            <button type="submit" class="mt-2 bg-blue-500 text-white px-4 py-2 rounded">
                Update
            </button>
        </form>

        <a href="/">Back to feed</a>
    </div>
</body>
</html>