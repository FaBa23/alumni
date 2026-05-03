@extends('layouts.app')

@section('content')

<div class="bg-white p-6 rounded shadow">

    <h2 class="text-xl font-bold mb-4">
        Hasil Pencarian Alumni
    </h2>

    @forelse($users as $user)

        <div class="border p-4 rounded mb-3">

            <h3 class="font-bold">{{ $user->name }}</h3>
            <p>{{ $user->jurusan }} - {{ $user->tahun_lulus }}</p>
            <p class="text-gray-500">{{ $user->email }}</p>

        </div>

    @empty

        <p class="text-gray-500">
            Tidak ada data ditemukan
        </p>

    @endforelse

</div>

@endsection
