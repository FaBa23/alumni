@extends('layouts.app')

@section('content')

<h2 class="text-lg font-bold mb-4">Lowongan Kerja</h2>

<a href="{{ route('lowongan.create') }}"
   class="bg-blue-500 text-white px-3 py-1 rounded">
   + Posting Lowongan
</a>

@if(session('success'))
    <p class="text-green-600 mt-2">{{ session('success') }}</p>
@endif

<div class="mt-4 space-y-3">
    @foreach($jobs as $job)
        <div class="bg-white p-4 shadow rounded">
            <h3 class="font-bold">{{ $job->posisi }}</h3>
            <p>{{ $job->perusahaan }}</p>
            <p class="text-sm text-gray-500">{{ $job->deskripsi }}</p>
            <p class="text-sm">Kontak: {{ $job->kontak }}</p>
        </div>
    @endforeach
</div>

@endsection
