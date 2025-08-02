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
        <style>
            body {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
            }
            header.bg-white {
                box-shadow: 0 4px 24px rgba(102,126,234,0.08);
                border-bottom: 4px solid;
                border-image: linear-gradient(90deg, #667eea, #764ba2, #f093fb) 1;
            }
            main {
                padding: 32px 0;
            }
            .main-card {
                background: rgba(255,255,255,0.97);
                border-radius: 18px;
                box-shadow: 0 8px 32px rgba(102,126,234,0.10);
                padding: 32px;
                margin: 0 auto;
                max-width: 1200px;
            }
            @media (max-width: 640px) {
                .main-card {
                    padding: 16px;
                }
                main {
                    padding: 12px 0;
                }
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                <div class="main-card">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
