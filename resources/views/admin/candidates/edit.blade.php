<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Edit Kandidat') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('candidates.update', $candidate) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nomor Urut</label>
                        <input type="number" name="number" value="{{ old('number', $candidate->number) }}" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @error('number') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Paslon / Kandidat</label>
                        <input type="text" name="name" value="{{ old('name', $candidate->name) }}" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Visi & Misi</label>
                        <textarea name="vision_mission" rows="4" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('vision_mission', $candidate->vision_mission) }}</textarea>
                        @error('vision_mission') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Ganti Foto (Kosongkan jika tidak diubah)</label>
                        <input type="file" name="photo" accept="image/*" class="mt-1 block w-full text-sm">
                        @error('photo') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end space-x-3 pt-4">
                        <a href="{{ route('candidates.index') }}" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md text-sm">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>