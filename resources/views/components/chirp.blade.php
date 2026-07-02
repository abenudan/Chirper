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
        </div>
    </div>
</div>