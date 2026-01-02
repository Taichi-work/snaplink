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

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-50 min-h-screen">
        <div class="min-h-screen flex flex-col">
            @include('layouts.navigation') <!-- もしナビゲーションがあれば -->

            <!-- フラッシュメッセージ表示 -->
            <div class="max-w-4xl mx-auto p-4 mt-4">
                @foreach (['success', 'error', 'warning', 'info'] as $msg)
                    @if(session($msg))
                        <div
                            class="mb-4 p-3 rounded text-white
                            {{ $msg === 'success' ? 'bg-green-500' : '' }}
                            {{ $msg === 'error' ? 'bg-red-500' : '' }}
                            {{ $msg === 'warning' ? 'bg-yellow-500' : '' }}
                            {{ $msg === 'info' ? 'bg-blue-500' : '' }}
                            "
                        >
                            {{ session($msg) }}
                        </div>
                    @endif
                @endforeach
            </div>

            <!-- Page Content -->
            <main class="flex-1">
                @yield('content')
            </main>
        </div>
    </body>
</html>
