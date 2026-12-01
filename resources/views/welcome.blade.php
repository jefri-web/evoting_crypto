<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Voting Kriptografi | RSA-2048 & SHA-256</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-900 antialiased min-h-screen flex flex-col">

    {{-- Navbar --}}
    <header class="bg-white border-b border-gray-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <span class="px-2.5 py-1 bg-indigo-600 text-white font-bold text-sm rounded-md">E-VOTE</span>
                <span class="font-bold text-gray-800 text-lg">Kriptografi</span>
            </div>

            <nav class="flex items-center space-x-3">
                @auth
                <a href="{{ route('dashboard') }}"
                    class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700 transition">
                    Dashboard
                </a>
                @else
                <a href="{{ route('login') }}"
                    class="px-4 py-2 text-sm font-semibold text-gray-700 hover:text-indigo-600 transition">
                    Masuk
                </a>
                <a href="{{ route('register') }}"
                    class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700 transition">
                    Daftar Pemilih
                </a>
                @endauth
            </nav>
        </div>
    </header>

    {{-- Hero Section --}}
    <main class="flex-1">
        <section class="py-20 px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl mx-auto text-center">
                <span class="inline-block px-3 py-1 text-xs font-semibold tracking-wide uppercase bg-indigo-100 text-indigo-700 rounded-full mb-4">
                    Keamanan RSA-2048 & Hash Chaining SHA-256
                </span>
                <h1 class="text-4xl sm:text-5xl font-extrabold text-gray-900 leading-tight">
                    Sistem Pemungutan Suara Digital yang Aman &amp; Dapat Diaudit
                </h1>
                <p class="mt-5 text-lg text-gray-600 max-w-2xl mx-auto">
                    Setiap suara ditandatangani secara digital menggunakan pasangan kunci asimetris RSA dan diikat ke dalam rantai hash SHA-256 untuk mencegah manipulasi data.
                </p>

                <div class="mt-8 flex flex-wrap justify-center gap-4">
                    @auth
                    <a href="{{ route('voting.index') }}"
                        class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg shadow-sm hover:bg-indigo-700 transition">
                        Menuju Halaman Voting
                    </a>
                    <a href="{{ route('audit.index') }}"
                        class="px-6 py-3 bg-white text-gray-800 font-semibold rounded-lg border border-gray-300 hover:bg-gray-100 transition">
                        Lihat Audit &amp; Hasil
                    </a>
                    @else
                    <a href="{{ route('register') }}"
                        class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg shadow-sm hover:bg-indigo-700 transition">
                        Daftar &amp; Buat Kunci RSA
                    </a>
                    <a href="{{ route('login') }}"
                        class="px-6 py-3 bg-white text-gray-800 font-semibold rounded-lg border border-gray-300 hover:bg-gray-100 transition">
                        Sudah Punya Akun? Masuk
                    </a>
                    @endauth
                </div>
            </div>
        </section>

        {{-- 3 Pilar Keamanan --}}
        <section class="pb-20 px-4 sm:px-6 lg:px-8">
            <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <div class="w-10 h-10 bg-indigo-100 text-indigo-700 rounded-lg flex items-center justify-center font-bold mb-4">
                        01
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Tanda Tangan Digital (RSA)</h3>
                    <p class="text-sm text-gray-600 mt-2">
                        Setiap pemilih memiliki Private Key unik (.pem) untuk menandatangani pilihan, menjamin autentikasi dan anti-penyangkalan (<em>non-repudiation</em>).
                    </p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <div class="w-10 h-10 bg-green-100 text-green-700 rounded-lg flex items-center justify-center font-bold mb-4">
                        02
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Rantai Hash (SHA-256)</h3>
                    <p class="text-sm text-gray-600 mt-2">
                        Setiap data suara terhubung dengan hash suara sebelumnya. Perubahan sekecil apa pun di database akan langsung memutus rantai.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <div class="w-10 h-10 bg-amber-100 text-amber-700 rounded-lg flex items-center justify-center font-bold mb-4">
                        03
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Audit &amp; Cek Resi Suara</h3>
                    <p class="text-sm text-gray-600 mt-2">
                        Pemilih mendapatkan resi hash unik setelah mencoblos dan dapat memverifikasi keutuhan suaranya secara langsung di halaman Audit.
                    </p>
                </div>
            </div>
        </section>
    </main>

    {{-- Footer --}}
    <footer class="bg-white border-t border-gray-200 py-6 text-center text-xs text-gray-500">
        Pengembangan Sistem Pemungutan Suara Digital Berbasis Web Menggunakan Hash dan Tanda Tangan Digital
    </footer>

</body>

</html>