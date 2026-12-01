<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Audit Kriptografi & Rekapitulasi Suara') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Status Integritas Keseluruhan --}}
            @if ($totalVotes === 0)
            <div class="p-4 bg-gray-100 border border-gray-300 text-gray-700 rounded-lg">
                Belum ada suara yang masuk untuk diaudit.
            </div>
            @elseif ($isChainValid)
            <div class="p-5 bg-green-100 border-l-4 border-green-600 text-green-900 rounded-lg shadow-sm">
                <h3 class="text-lg font-bold">✓ INTEGRITAS DATA TERJAMIN (VALID)</h3>
                <p class="text-sm mt-1">
                    Seluruh {{ $totalVotes }} suara memiliki Tanda Tangan Digital RSA yang sah dan Rantai Hash SHA-256 yang utuh tanpa manipulasi.
                </p>
            </div>
            @else
            <div class="p-5 bg-red-100 border-l-4 border-red-600 text-red-900 rounded-lg shadow-sm">
                <h3 class="text-lg font-bold">⚠ PERINGATAN: MANIPULASI DATA TERDETEKSI (TAMPERED)</h3>
                <p class="text-sm mt-1">
                    Ditemukan ketidaksesuaian pada Tanda Tangan Digital atau Rantai Hash di database! Periksa baris berwarna merah di bawah.
                </p>
            </div>
            @endif

            {{-- Rekapitulasi Perolehan Suara --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Hasil Perolehan Suara</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach ($candidates as $candidate)
                    @php
                    $percent = $totalVotes > 0 ? round(($candidate->votes_count / $totalVotes) * 100, 1) : 0;
                    @endphp
                    <div class="p-4 border rounded-lg bg-gray-50">
                        <span class="text-xs font-bold text-indigo-700">No. Urut {{ $candidate->number }}</span>
                        <h4 class="font-bold text-gray-900 mt-1">{{ $candidate->name }}</h4>
                        <div class="mt-3 flex items-baseline justify-between">
                            <span class="text-2xl font-extrabold text-indigo-600">{{ $candidate->votes_count }}</span>
                            <span class="text-sm text-gray-600">{{ $percent }}%</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Form Cek Resi Hash --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-2">Verifikasi Resi Suara (Cek Hash)</h3>
                <form action="{{ route('audit.index') }}" method="GET" class="flex gap-3">
                    <input type="text" name="hash" value="{{ $searchHash }}"
                        placeholder="Tempelkan kode Current Hash (SHA-256) Anda di sini..."
                        class="flex-1 rounded-md border-gray-300 shadow-sm text-sm font-mono">
                    <button type="submit"
                        class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700">
                        Cek Suara
                    </button>
                </form>

                @if ($searchHash !== '')
                <div class="mt-4 p-4 rounded-md text-sm {{ $foundVote && $foundVote['is_valid'] ? 'bg-green-50 border border-green-300 text-green-900' : 'bg-red-50 border border-red-300 text-red-900' }}">
                    @if ($foundVote && $foundVote['is_valid'])
                    <strong>✓ Suara Ditemukan & Valid!</strong> Tercatat pada ID #{{ $foundVote['vote']->id }} (Pemilih: {{ $foundVote['vote']->user->name }}) dengan Tanda Tangan RSA dan Rantai Hash yang utuh.
                    @elseif ($foundVote)
                    <strong>⚠ Suara Ditemukan, tetapi Terindikasi Manipulasi (TAMPERED)!</strong>
                    @else
                    <strong>✗ Hash tidak ditemukan</strong> di dalam rantai suara.
                    @endif
                </div>
                @endif
            </div>

            {{-- Tabel Audit Rantai Hash --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6 overflow-x-auto">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Log Verifikasi Rantai Hash & Tanda Tangan</h3>
                <table class="min-w-full text-sm text-left border-collapse">
                    <thead>
                        <tr class="border-b bg-gray-50 text-gray-700">
                            <th class="py-3 px-4">ID</th>
                            <th class="py-3 px-4">Pemilih</th>
                            <th class="py-3 px-4">Current Hash (SHA-256)</th>
                            <th class="py-3 px-4 text-center">RSA Sign</th>
                            <th class="py-3 px-4 text-center">Prev Hash</th>
                            <th class="py-3 px-4 text-center">Current Hash</th>
                            <th class="py-3 px-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($auditResults as $row)
                        <tr class="border-b {{ $row['is_valid'] ? 'bg-white' : 'bg-red-50' }}">
                            <td class="py-3 px-4 font-mono">#{{ $row['vote']->id }}</td>
                            <td class="py-3 px-4">{{ $row['vote']->user->name }}</td>
                            <td class="py-3 px-4 font-mono text-xs text-gray-600">
                                {{ Str::limit($row['vote']->current_hash, 24) }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                {!! $row['signature_valid'] ? '<span class="text-green-600 font-bold">✓</span>' : '<span class="text-red-600 font-bold">✗</span>' !!}
                            </td>
                            <td class="py-3 px-4 text-center">
                                {!! $row['prev_hash_valid'] ? '<span class="text-green-600 font-bold">✓</span>' : '<span class="text-red-600 font-bold">✗</span>' !!}
                            </td>
                            <td class="py-3 px-4 text-center">
                                {!! $row['current_hash_valid'] ? '<span class="text-green-600 font-bold">✓</span>' : '<span class="text-red-600 font-bold">✗</span>' !!}
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if ($row['is_valid'])
                                <span class="px-2 py-1 text-xs font-bold bg-green-100 text-green-800 rounded">VALID</span>
                                @else
                                <span class="px-2 py-1 text-xs font-bold bg-red-200 text-red-800 rounded">TAMPERED</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>