@extends('layouts.app')

@section('content')

<div class="max-w-xl mx-auto bg-white p-6 rounded shadow">

    <h2 class="text-lg font-bold mb-4">Profil Karier</h2>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="mb-4 text-green-600">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error --}}
    @if($errors->any())
        <div class="mb-4 text-red-600">
            <ul>
                @foreach($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('profil.karier.update') }}">
        @csrf

        {{-- Status --}}
        <div class="mb-4">
            <label class="block mb-1">Status Karier</label>
            <select name="status_karier" class="w-full border p-2 rounded">
                <option value="">-- Pilih --</option>
                <option value="Bekerja" {{ old('status_karier', $profile->status_karier ?? '') == 'Bekerja' ? 'selected' : '' }}>Bekerja</option>
                <option value="Kuliah" {{ old('status_karier', $profile->status_karier ?? '') == 'Kuliah' ? 'selected' : '' }}>Kuliah</option>
                <option value="Wirausaha" {{ old('status_karier', $profile->status_karier ?? '') == 'Wirausaha' ? 'selected' : '' }}>Wirausaha</option>
            </select>
        </div>

        {{-- Instansi --}}
        <div class="mb-4">
            <label class="block mb-1">Instansi</label>
            <input type="text" name="instansi"
                value="{{ old('instansi', $profile->instansi ?? '') }}"
                class="w-full border p-2 rounded">
        </div>

        {{-- Bidang --}}
        <div class="mb-4">
            <label class="block mb-1">Bidang Karier</label>
            <input type="text" name="bidang_karier"
                value="{{ old('bidang_karier', $profile->bidang_karier ?? '') }}"
                class="w-full border p-2 rounded">
        </div>

        {{-- Tahun --}}
        <div class="mb-4">
            <label class="block mb-1">Tahun Mulai</label>
            <input type="text" name="tahun_mulai"
                value="{{ old('tahun_mulai', $profile->tahun_mulai ?? '') }}"
                class="w-full border p-2 rounded">
        </div>

        {{-- Button --}}
        <button class="bg-blue-500 text-white px-4 py-2 rounded">
            Simpan
        </button>

    </form>

</div>

@endsection
