<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="font-bold text-xl text-gray-900 leading-tight">
                    {{ __('Bilik Suara Digital') }}
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    Dilindungi Tanda Tangan Digital RSA-2048 &amp; Rantai Hash SHA-256
                </p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $user->has_voted ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                {{ $user->has_voted ? '✓ Sudah Memilih' : '• Belum Menggunakan Hak Suara' }}
            </span>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Notifikasi --}}
            @if (session('success'))
            <div class="p-4 bg-green-50 border-l-4 border-green-500 text-green-800 rounded-r-lg shadow-sm text-sm">
                {{ session('success') }}
            </div>
            @endif

            @if (session('error'))
            <div class="p-4 bg-red-50 border-l-4 border-red-500 text-red-800 rounded-r-lg shadow-sm text-sm">
                {{ session('error') }}
            </div>
            @endif

            {{-- Banner Unduh Private Key --}}
            @if (session('new_private_key'))
            <div class="p-6 bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200 rounded-2xl shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <span class="px-2.5 py-0.5 bg-amber-200 text-amber-900 text-xs font-bold rounded-full">
                        KUNCI RSA BARU
                    </span>
                    <h3 class="text-lg font-bold text-amber-950 mt-2">Unduh Private Key Anda Sekarang!</h3>
                    <p class="text-sm text-amber-800 mt-1">
                        File <code>.pem</code> ini dibutuhkan untuk menandatangani suara dan <strong>hanya bisa diunduh satu kali</strong>.
                    </p>
                </div>
                <a href="{{ route('voting.download-key') }}"
                    class="shrink-0 px-5 py-3 bg-amber-600 text-white text-sm font-bold rounded-xl shadow-sm hover:bg-amber-700 transition text-center">
                    Unduh Private Key (.pem)
                </a>
            </div>
            @endif

            {{-- Jika Sudah Memilih -> Resi Kriptografi --}}
            @if ($user->has_voted && $userVote)
            <div class="bg-white shadow-md rounded-2xl border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-green-600 to-emerald-600 px-6 py-5 text-white">
                    <h3 class="text-lg font-bold">✓ Suara Anda Berhasil Tercatat &amp; Terverifikasi</h3>
                    <p class="text-xs text-green-100 mt-1">
                        Simpan kode Current Hash di bawah ini untuk memverifikasi suara Anda kapan saja di halaman Audit.
                    </p>
                </div>

                <div class="p-6 space-y-4">
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 font-mono text-xs space-y-4 break-all">
                        <div>
                            <span class="font-sans font-bold text-gray-700 uppercase tracking-wider block mb-1">
                                Current Hash (SHA-256)
                            </span>
                            <span class="text-indigo-700 font-semibold text-sm">{{ $userVote->current_hash }}</span>
                        </div>
                        <div class="pt-3 border-t border-slate-200">
                            <span class="font-sans font-bold text-gray-700 uppercase tracking-wider block mb-1">
                                Previous Hash
                            </span>
                            <span class="text-gray-600">{{ $userVote->previous_hash }}</span>
                        </div>
                        <div class="pt-3 border-t border-slate-200">
                            <span class="font-sans font-bold text-gray-700 uppercase tracking-wider block mb-1">
                                Digital Signature (RSA-2048)
                            </span>
                            <span class="text-gray-500">{{ Str::limit($userVote->digital_signature, 200) }}</span>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <a href="{{ route('audit.index', ['hash' => $userVote->current_hash]) }}"
                            class="px-5 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition">
                            Verifikasi Resi di Halaman Audit →
                        </a>
                    </div>
                </div>
            </div>

            {{-- Jika Belum Memilih -> Form Voting --}}
            @else
            <form action="{{ route('voting.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf

                <div>
                    <h3 class="text-base font-bold text-gray-800 mb-4">1. Pilih Kandidat Pilihan Anda</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach ($candidates as $candidate)
                        <label class="group cursor-pointer flex flex-col bg-white rounded-2xl shadow-sm border-2 border-gray-100 hover:border-indigo-300 has-[:checked]:border-indigo-600 has-[:checked]:ring-4 has-[:checked]:ring-indigo-100 overflow-hidden transition">
                            {{-- Foto / Placeholder --}}
                            <div class="relative h-48 bg-slate-100 overflow-hidden">
                                @if ($candidate->photo)
                                <img src="{{ asset('storage/' . $candidate->photo) }}" alt="{{ $candidate->name }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-indigo-50 to-slate-200 text-indigo-300 font-extrabold text-4xl">
                                    0{{ $candidate->number }}
                                </div>
                                @endif

                                <span class="absolute top-3 left-3 px-3 py-1 bg-white/90 backdrop-blur text-indigo-700 text-xs font-extrabold rounded-full shadow-sm">
                                    No. Urut {{ $candidate->number }}
                                </span>
                            </div>

                            {{-- Info Kandidat --}}
                            <div class="p-5 flex-1 flex flex-col justify-between">
                                <div>
                                    <h4 class="text-lg font-bold text-gray-900">{{ $candidate->name }}</h4>
                                    <p class="text-sm text-gray-600 mt-2 leading-relaxed">
                                        {{ $candidate->vision_mission }}
                                    </p>
                                </div>

                                <div class="mt-5 pt-4 border-t border-gray-100 flex items-center justify-between">
                                    <span class="text-xs font-semibold text-indigo-600">Pilih Kandidat Ini</span>
                                    <input type="radio" name="candidate_id" value="{{ $candidate->id }}" required
                                        class="h-5 w-5 text-indigo-600 focus:ring-indigo-500 border-gray-300">
                                </div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- Upload Private Key --}}
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                    <h3 class="text-base font-bold text-gray-800 mb-1">2. Tanda Tangan Digital (RSA-2048)</h3>
                    <p class="text-sm text-gray-500 mb-4">
                        Unggah file <strong>Private Key (.pem)</strong> milik Anda untuk menandatangani pilihan secara kriptografis.
                    </p>

                    <div class="p-4 border-2 border-dashed border-indigo-200 rounded-xl bg-indigo-50/40">
                        <input type="file" name="private_key" id="private_key" accept=".pem" required
                            class="block w-full text-sm text-gray-700 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 cursor-pointer">
                        @error('private_key')
                        <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-6 flex justify-end">
                        <button type="submit"
                            class="px-7 py-3 bg-indigo-600 text-white font-bold rounded-xl shadow-sm hover:bg-indigo-700 transition">
                            Tandatangani &amp; Kirim Suara
                        </button>
                    </div>
                </div>
            </form>
            @endif

        </div>
    </div>
</x-app-layout>