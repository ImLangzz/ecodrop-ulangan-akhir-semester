<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>EcoDrop — Dashboard</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600,900&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-['Figtree'] antialiased overflow-x-hidden">
    
    <div class="min-h-screen relative bg-cover bg-center bg-fixed" style="background-image: url('https://images.unsplash.com/photo-1441974231531-c6227db76b6e?q=80&w=2560&auto=format&fit=crop');">
        
        <div class="absolute inset-0 bg-emerald-950/65 backdrop-blur-sm z-0"></div>

        <div class="relative z-50">
            @include('layouts/navigation')
        </div>

        <main class="relative z-10">
            {{ $slot }}
        </main>
    </div>

</body>
</html>