<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>E-Voting Kriptografi | Masuk & Daftar</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-900 antialiased">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-indigo-50 via-white to-slate-100 px-4">

        {{-- Logo E-Voting --}}
        <div class="text-center mb-4">
            <a href="/" class="inline-flex items-center space-x-2">
                <span class="px-3 py-1.5 bg-indigo-600 text-white font-extrabold text-lg rounded-lg shadow-sm">
                    E-VOTE
                </span>
                <span class="text-2xl font-extrabold text-gray-800 tracking-tight">
                    Kriptografi
                </span>
            </a>
            <p class="text-xs text-gray-500 mt-1">
                Sistem Pemungutan Suara Digital • RSA-2048 &amp; SHA-256
            </p>
        </div>

        {{-- Kartu Form --}}
        <div class="w-full sm:max-w-md mt-2 px-8 py-8 bg-white shadow-lg border border-gray-100 overflow-hidden rounded-2xl">
            {{ $slot }}
        </div>

        <p class="mt-6 text-xs text-gray-400">
            &copy; {{ date('Y') }} E-Voting Kriptografi. Dilindungi Tanda Tangan Digital.
        </p>
    </div>
</body>

</html>