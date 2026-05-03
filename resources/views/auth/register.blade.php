<x-guest-layout>
    <form method="POST" action="{{ route('register.store') }}">
        @csrf

        <!-- NAME -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
                autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- EMAIL -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- PASSWORD -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full"
                type="password"
                name="password"
                required
                autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- CONFIRM PASSWORD -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- NISN -->
        <div class="mt-4">
            <x-input-label for="nisn" value="NISN" />
            <x-text-input id="nisn" class="block mt-1 w-full"
                type="text"
                name="nisn"
                :value="old('nisn')"
                required />
            <x-input-error :messages="$errors->get('nisn')" class="mt-2" />
        </div>

        <!-- TAHUN LULUS -->
        <div class="mt-4">
            <x-input-label for="tahun_lulus" value="Tahun Lulus" />
            <x-text-input id="tahun_lulus" class="block mt-1 w-full"
                type="text"
                name="tahun_lulus"
                :value="old('tahun_lulus')"
                required />
            <x-input-error :messages="$errors->get('tahun_lulus')" class="mt-2" />
        </div>

        <!-- JURUSAN -->
        <div class="mt-4">
            <x-input-label for="jurusan" value="Jurusan" />
            <x-text-input id="jurusan" class="block mt-1 w-full"
                type="text"
                name="jurusan"
                :value="old('jurusan')"
                required />
            <x-input-error :messages="$errors->get('jurusan')" class="mt-2" />
        </div>

        <!-- BUTTON -->
        <div class="flex items-center justify-end mt-6">
            <a class="underline text-sm text-gray-600 hover:text-gray-900"
                href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>

    </form>
</x-guest-layout>
