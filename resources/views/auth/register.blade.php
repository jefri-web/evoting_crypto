<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-xl font-bold text-gray-900">Registrasi Pemilih Baru</h2>
        <p class="text-sm text-gray-500 mt-1">Buat akun untuk mendapatkan hak suara &amp; kunci RSA.</p>
    </div>

    <div class="mb-5 p-3 bg-indigo-50 border border-indigo-100 rounded-lg text-xs text-indigo-800">
        <strong>Info Keamanan:</strong> Sistem akan otomatis membuat pasangan kunci <strong>RSA-2048</strong> setelah Anda mendaftar.
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        {{-- Nama --}}
        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')" />
            <x-text-input id="name" class="block mt-1 w-full rounded-lg" type="text" name="name"
                :value="old('name')" required autofocus autocomplete="name"
                placeholder="Masukkan nama lengkap" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        {{-- Email --}}
        <div>
            <x-input-label for="email" :value="__('Alamat Email')" />
            <x-text-input id="email" class="block mt-1 w-full rounded-lg" type="email" name="email"
                :value="old('email')" required autocomplete="username"
                placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- Password --}}
        <div>
            <x-input-label for="password" :value="__('Kata Sandi')" />
            <x-text-input id="password" class="block mt-1 w-full rounded-lg" type="password" name="password"
                required autocomplete="new-password" placeholder="Minimal 8 karakter" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- Konfirmasi Password --}}
        <div>
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Kata Sandi')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full rounded-lg" type="password"
                name="password_confirmation" required autocomplete="new-password"
                placeholder="Ulangi kata sandi" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit"
            class="w-full py-2.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow-sm transition">
            Daftar &amp; Buat Kunci RSA
        </button>

        <div class="text-center pt-3 border-t border-gray-100">
            <p class="text-sm text-gray-600">
                Sudah terdaftar?
                <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:underline">
                    Masuk di sini
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>