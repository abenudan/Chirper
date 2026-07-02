<div class="border-b border-base-300 p-4">
    <div class="flex gap-3">
        @if ($chirp->user)
            <img src="https://avatars.laravel.cloud/{{ $chirp->user->email }}?vibe=vibrant" class="w-10 h-10 rounded-full">
        @else
            <img src="https://avatars.laravel.cloud/anonymous?vibe=vibrant" class="w-10 h-10 rounded-full">
        @endif

        <div>
            <div class="font-semibold">
                {{ $chirp->user->name ?? 'Anonymous' }}
            </div>
            <div class="text-sm text-base-content/60">
                {{ $chirp->created_at->diffForHumans() ?? 'just now' }}
            </div>
            <p class="mt-1">
                {{ $chirp->message }}
            </p>

            <div class="flex gap-3 mt-2 text-sm">
                <a href="/chirps/{{ $chirp->id }}/edit" class="text-blue-500">Edit</a>

                <form method="POST" action="/chirps/{{ $chirp->id }}" onsubmit="return confirm('Are you sure you want to delete this chirp?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-500">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>