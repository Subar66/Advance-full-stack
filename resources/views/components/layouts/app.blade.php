@props(['title' => 'Home'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Training Institute</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-white font-sans text-black">
    <x-navbar />

    <main class="container mx-auto flex w-full max-w-[960px] flex-1 flex-col p-4 sm:p-6">
        <x-alert />
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
