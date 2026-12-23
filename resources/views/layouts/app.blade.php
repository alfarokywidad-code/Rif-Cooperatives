<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'RIF Cooperatives' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="min-h-screen bg-[#F8F4EA] font-sans text-[#2D3748] antialiased">
    {{-- Website Header --}}
    <x-site-header />
    <x-cart-sidebar />
    {{-- Page Content --}}
    <main class="min-h-[60vh]">
        {{ $slot }}
    </main>

    {{-- Website Footer --}}
    <x-site-footer />
    @stack('modals')
    @stack('scripts')

</body>
</html>