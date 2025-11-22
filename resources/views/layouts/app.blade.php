<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Styles & Scripts -->
    @vite([
        'resources/css/app.css',
        'resources/css/main.css',
        'resources/js/app.js'
    ])
</head>

<body class="m-0 p-0 antialiased">
    <div class="app-container flex h-screen overflow-hidden">

        <!-- Sidebar Navigation -->
        <aside class="sidebar w-64 bg-white border-r border-gray-200 flex-shrink-0">
            @include('layouts.navigation')
        </aside>

        <!-- Main Content -->
        <div class="content-area flex-1 flex flex-col overflow-y-auto bg-gray-50">

            <!-- Header (optional) -->
            @isset($header)
                <header class="page-header border-b bg-white shadow-sm px-6 py-4">
                    {{ $header }}
                </header>
            @endisset

            <!-- Page Content -->
            <main class="page-content flex-1 p-6">
                {{ $slot }}
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
