@extends('layouts.admin')

@section('content')

<div class="max-w-3xl mx-auto">

    <!-- CARD -->
    <div class="bg-white shadow-lg rounded-2xl p-8 border border-gray-100">

        <!-- HEADER -->
        <div class="flex items-center justify-between mb-6">

            <h2 class="text-2xl font-bold text-gray-800">
                Detail Data Alumni
            </h2>

           @php
            $statusClass = match($user->status) {
                'pending' => 'bg-yellow-100 text-yellow-700',
                'active' => 'bg-green-100 text-green-700',
                default => 'bg-red-100 text-red-700',
            };
            @endphp

            <span class="px-3 py-1 text-sm rounded-full {{ $statusClass }}">
                {{ ucfirst($user->status) }}
            </span>

        </div>

        <!-- CONTENT -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <!-- NAMA -->
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-500">Nama</p>
                <p class="font-semibold text-gray-800">{{ $user->name }}</p>
            </div>

            <!-- EMAIL -->
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-500">Email</p>
                <p class="font-semibold text-gray-800">{{ $user->email }}</p>
            </div>

            <!-- NISN -->
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-500">NISN</p>
                <p class="font-semibold text-gray-800">{{ $user->nisn ?? '-' }}</p>
            </div>

            <!-- JURUSAN -->
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-500">Jurusan</p>
                <p class="font-semibold text-gray-800">{{ $user->jurusan ?? '-' }}</p>
            </div>

            <!-- TAHUN LULUS -->
            <div class="p-4 bg-gray-50 rounded-lg md:col-span-2">
                <p class="text-sm text-gray-500">Tahun Lulus</p>
                <p class="font-semibold text-gray-800">{{ $user->tahun_lulus ?? '-' }}</p>
            </div>

        </div>

        <!-- FOOTER BUTTON -->
        <div class="mt-6 flex justify-end">

            <a href="{{ route('admin.users.index') }}"
               class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2 rounded-lg shadow transition">
                ← Kembali
            </a>

        </div>

    </div>

</div>

@endsection
