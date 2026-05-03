<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'RandomChat - Secure Messaging')</title>
    <meta name="description" content="RandomChat provides seamless real-time messaging. Join today to connect globally.">
    <link rel="canonical" href="{{ url()->current() }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-slate-900 antialiased bg-white">
    <div class="min-h-screen flex flex-col md:flex-row">

        <!-- Left Side / Branding (Hidden on Mobile) -->
        <div
            class="hidden md:flex flex-col flex-1 bg-gradient-to-br from-indigo-900 via-indigo-800 to-blue-900 justify-center items-center text-white p-10 lg:p-20 relative overflow-hidden">
            <!-- Decorative subtle blur circles -->
            <div
                class="absolute top-0 left-0 w-[40rem] h-[40rem] bg-indigo-500 rounded-full mix-blend-screen filter blur-[100px] opacity-30 -translate-x-1/2 -translate-y-1/4">
            </div>
            <div
                class="absolute bottom-0 right-0 w-[30rem] h-[30rem] bg-cyan-400 rounded-full mix-blend-screen filter blur-[80px] opacity-20 translate-x-1/3 translate-y-1/3 animate-pulse">
            </div>

            <div class="z-10 text-center flex flex-col items-center">
                <!-- High-quality Logo Layout -->

                <h2 class="text-4xl lg:text-5xl font-extrabold tracking-tight mb-6 drop-shadow-md">Welcome Back.</h2>
                <p class="text-lg lg:text-xl text-indigo-200 max-w-lg font-medium leading-relaxed">
                    Experience the next generation of seamless, real-time messaging. Connect instantly, communicate
                    flawlessly.
                </p>
            </div>
        </div>

        <!-- Right Side / Form Container -->
        <div class="flex-1 flex flex-col justify-center items-center p-6 sm:p-12 relative bg-slate-50 md:bg-white">
            <!-- Mobile Logo -->
            <div class="md:hidden w-full flex flex-col items-center mb-8">
                <x-application-logo class="w-16 h-16 fill-current text-indigo-600 mb-4" />
                <h2 class="text-2xl font-bold text-slate-800">Random Chat</h2>
            </div>

            <div
                class="w-full max-w-md bg-white md:bg-transparent rounded-2xl shadow-xl md:shadow-none p-8 md:p-0 border border-slate-100 md:border-none">
                {{ $slot }}
            </div>
        </div>

    </div>
</body>

</html>
