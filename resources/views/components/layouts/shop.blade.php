<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-100 text-gray-900">
    <div class="min-h-screen">
        <x-layouts.navigation />

        <main class="max-w-7xl mx-auto py-8 px-4">
            {{ $slot }}
        </main>
    </div>

    @livewireScripts
</body>
</html>