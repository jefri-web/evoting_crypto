<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Kelola Kandidat') }}
            </h2>
            <a href="{{ route('candidates.create') }}"
                class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700">
                + Tambah Kandidat
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('success'))
            <div class="p-4 bg-green-100 border border-green-400 text-green-800 rounded-lg">
                {{ session('success') }}
            </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6 overflow-x-auto">
                <table class="min-w-full text-sm text-left border-collapse">
                    <thead>
                        <tr class="border-b bg-gray-50 text-gray-700">
                            <th class="py-3 px-4">No. Urut</th>
                            <th class="py-3 px-4">Foto</th>
                            <th class="py-3 px-4">Nama Kandidat</th>
                            <th class="py-3 px-4">Visi & Misi</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($candidates as $candidate)
                        <tr class="border-b">
                            <td class="py-3 px-4 font-bold">{{ $candidate->number }}</td>
                            <td class="py-3 px-4">
                                @if ($candidate->photo)
                                <img src="{{ asset('storage/' . $candidate->photo) }}" alt="{{ $candidate->name }}"
                                    class="w-12 h-12 object-cover rounded-full border">
                                @else
                                <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center text-xs text-gray-500">
                                    No Foto
                                </div>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-semibold">{{ $candidate->name }}</td>
                            <td class="py-3 px-4 text-gray-600">{{ Str::limit($candidate->vision_mission, 70) }}</td>
                            <td class="py-3 px-4 text-right space-x-2">
                                <a href="{{ route('candidates.edit', $candidate) }}"
                                    class="text-indigo-600 hover:underline font-semibold">Edit</a>
                                <form action="{{ route('candidates.destroy', $candidate) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Yakin ingin menghapus kandidat ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline font-semibold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>