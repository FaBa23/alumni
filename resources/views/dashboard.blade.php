@extends('layouts.app')

@section('content')

<div class="bg-white p-6 rounded shadow">

    <h2 class="text-xl font-bold">
        Selamat datang, {{ auth()->user()->name }} 👋
    </h2>

    <p class="text-gray-500 mt-2">
        Status akun:
        <span class="font-semibold">
            {{ auth()->user()->status }}
        </span>
    </p>

    <!-- SEARCH ALUMNI -->
    <div class="mt-6 border-t pt-5">

        <h3 class="text-lg font-semibold mb-3">
            🔍 Cari Alumni
        </h3>

        <form method="GET" action="{{ route('alumni.search') }}"
              class="grid grid-cols-1 md:grid-cols-4 gap-3">

            <!-- NAMA -->
            <input type="text"
                   name="name"
                   placeholder="Nama"
                   class="border p-2 rounded w-full">

            <!-- JURUSAN -->
            <input type="text"
                   name="jurusan"
                   placeholder="Jurusan"
                   class="border p-2 rounded w-full">

            <!-- TAHUN LULUS -->
            <input type="text"
                   name="tahun_lulus"
                   placeholder="Tahun Lulus"
                   class="border p-2 rounded w-full">

            <!-- BUTTON -->
            <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                Cari
            </button>

        </form>

    </div>

</div>

@endsection
