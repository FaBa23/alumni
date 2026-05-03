@extends('layouts.app')

@section('content')

<h2 class="text-lg font-bold mb-4">Posting Lowongan</h2>

<form method="POST" action="{{ route('lowongan.store') }}">
    @csrf

    <input type="text" name="posisi" placeholder="Posisi"
        class="border p-2 w-full mb-2">

    <input type="text" name="perusahaan" placeholder="Perusahaan"
        class="border p-2 w-full mb-2">

    <textarea name="deskripsi" placeholder="Deskripsi"
        class="border p-2 w-full mb-2"></textarea>

    <input type="text" name="kontak" placeholder="Kontak"
        class="border p-2 w-full mb-2">

    <button class="bg-blue-500 text-white px-4 py-2 rounded">
        Simpan
    </button>

</form>

@endsection
