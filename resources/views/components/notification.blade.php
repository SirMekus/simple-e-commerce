@if (session()->has('success'))
        <div class="mb-4 rounded bg-green-100 border border-green-400 text-green-800 px-4 py-3">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-4 rounded bg-red-100 border border-red-400 text-red-800 px-4 py-3">
            {{ session('error') }}
        </div>
    @endif