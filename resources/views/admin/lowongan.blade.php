@extends('layouts.admin')

@section('content')

<div class="max-w-5xl mx-auto">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">

        <h1 class="text-2xl font-bold text-gray-800">
            Moderasi Lowongan Kerja
        </h1>

        <span class="text-sm text-gray-500">
            Menunggu persetujuan admin
        </span>

    </div>

    <!-- LIST LOWONGAN -->
    <div class="space-y-4">

        @forelse($jobs as $job)

        <div class="bg-white border border-gray-100 shadow-sm rounded-xl p-6 hover:shadow-md transition">

            <!-- TITLE -->
            <div class="flex justify-between items-start">

                <h2 class="text-lg font-bold text-gray-800">
                    {{ $job->title }}
                </h2>

                <span class="px-3 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">
                    Pending
                </span>

            </div>

            <!-- COMPANY -->
            <p class="text-gray-600 mt-1 font-medium">
                {{ $job->company }}
            </p>

            <!-- DESCRIPTION -->
            <p class="text-gray-500 text-sm mt-2 line-clamp-2">
                {{ $job->description }}
            </p>

            <!-- ACTION -->
            <div class="mt-4 flex gap-3">

                <!-- APPROVE -->
                <form action="/admin/lowongan/{{ $job->id }}/approve" method="POST">
                    @csrf
                    <button class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg shadow transition">
                        ✔ Approve
                    </button>
                </form>

                <!-- REJECT -->
                <form action="/admin/lowongan/{{ $job->id }}/reject" method="POST">
                    @csrf
                    <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg shadow transition">
                        ✖ Reject
                    </button>
                </form>

            </div>

        </div>

        @empty

        <!-- EMPTY STATE -->
        <div class="bg-white p-8 text-center rounded-xl shadow text-gray-500">
            Tidak ada lowongan yang menunggu moderasi
        </div>

        @endforelse

    </div>

</div>

@endsection
