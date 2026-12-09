<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="font-sans antialiased bg-gray-100">
    <main class="min-h-screen flex items-center justify-center p-6">
        <div class="w-full max-w-md bg-white p-6 rounded-lg shadow">{{ $slot }}</div>
    </main>
</body>
</html>
