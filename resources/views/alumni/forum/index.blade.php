@extends('layouts.app')

@section('content')
    <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Forum Alumni</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-3xl mx-auto py-6">

    <h1 class="text-2xl font-bold mb-6 text-center">
        🧑‍💬 Forum Alumni
    </h1>

    {{-- FORM BUAT FORUM --}}
    <div class="bg-white p-4 rounded shadow mb-6">
        <form action="/forum" method="POST">
            @csrf

            <input type="text"
                   name="title"
                   placeholder="Judul (opsional)"
                   class="w-full border p-2 rounded mb-2">

            <textarea name="content"
                      placeholder="Tulis sesuatu..."
                      class="w-full border p-2 rounded mb-2"
                      required></textarea>

            <button class="bg-blue-500 text-white px-4 py-2 rounded">
                Post
            </button>
        </form>
    </div>

    {{-- LIST FORUM --}}
    @foreach($forums as $forum)
        <div class="bg-white p-4 rounded shadow mb-4">

            {{-- USER INFO --}}
            <div class="text-sm text-gray-500 mb-2">
                👤 {{ $forum->user->name ?? 'User' }}
                • {{ $forum->created_at->diffForHumans() }}
            </div>

            {{-- TITLE --}}
            @if($forum->title)
                <h2 class="font-bold text-lg mb-1">
                    {{ $forum->title }}
                </h2>
            @endif

            {{-- CONTENT --}}
            <p class="mb-3">
                {{ $forum->content }}
            </p>

            {{-- LIKE --}}
            @php
                $isLiked = $forum->likes->where('user_id', auth()->id())->first();
            @endphp

            <form action="/forum/{{ $forum->id }}/like" method="POST" class="inline">
                @csrf
                <button class="text-sm px-3 py-1 rounded
                    {{ $isLiked ? 'bg-red-500 text-white' : 'bg-gray-200' }}">
                    👍 {{ $forum->likes->count() }}
                </button>
            </form>

            {{-- REPORT --}}
            <form action="/forum/{{ $forum->id }}/report" method="POST" class="inline ml-2">
                @csrf
                <input type="hidden" name="alasan" value="Tidak sesuai">
                <button class="text-sm text-red-500">
                    🚨 Report
                </button>
            </form>

            {{-- COMMENTS --}}
            <div class="mt-4 border-t pt-3">

                <h3 class="text-sm font-semibold mb-2">Komentar</h3>

                {{-- LIST COMMENT --}}
                @foreach($forum->comments as $comment)
                    <div class="text-sm mb-1">
                        <span class="font-semibold">
                            {{ $comment->user->name ?? 'User' }}
                        </span>
                        : {{ $comment->content }}
                    </div>
                @endforeach

                {{-- FORM COMMENT --}}
                <form action="/forum/{{ $forum->id }}/comment" method="POST" class="mt-2">
                    @csrf
                    <input type="text"
                           name="content"
                           placeholder="Tulis komentar..."
                           class="w-full border p-1 rounded text-sm">

                    <button class="mt-1 bg-green-500 text-white px-2 py-1 rounded text-sm">
                        Kirim
                    </button>
                </form>

            </div>
        </div>
    @endforeach

</div>

</body>
</html>
@endsection
