@if (session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded animate-fade-out">
        {{ session('success') }}
    </div>
@endif