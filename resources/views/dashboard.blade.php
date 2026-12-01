<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard E-Voting Kriptografi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Kartu Ringkasan Statistik --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-lg shadow-sm border">
                    <span class="text-xs font-semibold text-gray-500 uppercase">Pemilih Terdaftar</span>
                    <p class="text-3xl font-extrabold text-gray-900 mt-2">{{ $totalVoters }}</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm border">
                    <span class="text-xs font-semibold text-gray-500 uppercase">Total Kandidat</span>
                    <p class="text-3xl font-extrabold text-indigo-600 mt-2">{{ $totalCandidates }}</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm border">
                    <span class="text-xs font-semibold text-gray-500 uppercase">Suara Masuk</span>
                    <p class="text-3xl font-extrabold text-green-600 mt-2">{{ $totalVotes }}</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm border">
                    <span class="text-xs font-semibold text-gray-500 uppercase">Partisipasi</span>
                    <p class="text-3xl font-extrabold text-amber-600 mt-2">{{ $participationRate }}%</p>
                </div>
            </div>

            {{-- Panel Akses Cepat & Info Keamanan --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border">
                <h3 class="text-lg font-bold text-gray-900">
                    Selamat datang, {{ Auth::user()->name }}!
                </h3>
                <p class="text-sm text-gray-600 mt-1">
                    Sistem pemungutan suara ini diamankan menggunakan <strong>Tanda Tangan Digital (RSA-2048)</strong> dan <strong>Rantai Hash (SHA-256)</strong> untuk menjamin keaslian serta integritas setiap suara.
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    @if (Auth::user()->role === 'voter')
                    <a href="{{ route('voting.index') }}"
                        class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700">
                        {{ Auth::user()->has_voted ? 'Lihat Resi Suara Saya' : 'Mulai Voting Sekarang' }}
                    </a>
                    @endif

                    <a href="{{ route('audit.index') }}"
                        class="px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-md hover:bg-green-700">
                        Buka Audit & Rekapitulasi
                    </a>

                    @if (Auth::user()->role === 'admin')
                    <a href="{{ route('candidates.index') }}"
                        class="px-4 py-2 bg-gray-800 text-white text-sm font-semibold rounded-md hover:bg-gray-900">
                        Kelola Data Kandidat
                    </a>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>