@extends('layouts.admin')

@section('content')

<h1 class="text-2xl font-bold mb-4">
    🛡 Moderasi Forum
</h1>

@foreach($reports as $report)
    <div class="bg-white p-4 rounded shadow mb-4">

        {{-- USER REPORT --}}
        <p class="text-sm text-gray-600">
            🚨 Dilaporkan oleh: {{ $report->user->name }}
        </p>

        {{-- ALASAN --}}
        <p class="mt-2">
            <b>Alasan:</b> {{ $report->alasan }}
        </p>

        {{-- FORUM --}}
        <div class="mt-2 p-3 bg-gray-100 rounded">
            <h3 class="font-bold">
                {{ $report->forum->title }}
            </h3>

            <p>{{ $report->forum->content }}</p>

            <p class="text-sm text-gray-500 mt-1">
                oleh {{ $report->forum->user->name }}
            </p>
        </div>

        {{-- ACTION --}}
        <div class="mt-3 flex gap-2">

            {{-- RESOLVE --}}
            <form action="{{ route('admin.report.resolve', $report->id) }}" method="POST">
                @csrf
                <button class="bg-blue-500 text-white px-3 py-1 rounded">
                    Tandai Selesai
                </button>
            </form>

            {{-- DELETE FORUM --}}
            <form action="{{ route('admin.forum.delete', $report->forum->id) }}" method="POST">
                @csrf
                <button class="bg-red-500 text-white px-3 py-1 rounded">
                    Hapus Forum
                </button>
            </form>

        </div>

    </div>
@endforeach

@endsection
