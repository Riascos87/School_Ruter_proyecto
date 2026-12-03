<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'Acceso | School Route Tracker' }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        @include('components.loading-overlay')
        <main class="sr-guest">
            <div class="sr-auth-shell">
                <aside class="sr-auth-intro">
                    <a class="sr-brand" href="{{ route('home') }}">
                        <img src="{{ asset('images/school-route-tracker-logo.jpeg') }}" alt="Logo School Route Tracker">
                        <span>School Route<br><strong>Tracker</strong></span>
                    </a>
                    <h2 class="mt-16 text-3xl font-extrabold leading-tight">Rutas más claras.<br>Comunidad más conectada.</h2>
                    <p class="mt-5">Gestiona recorridos, asistencia, novedades y solicitudes escolares desde un solo lugar.</p>
                    <p class="mt-12 text-sm text-blue-100">● Plataforma de transporte escolar</p>
                </aside>
                <section class="sr-auth-form">
                    {{ $slot }}
                </section>
            </div>
        </main>
        @include('layouts.footer')
    </body>
</html>
