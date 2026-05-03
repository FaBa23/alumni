<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AlumniTrack</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100">

    <!-- Navbar -->
    <nav class="bg-white shadow px-6 py-4 flex justify-between items-center">

        <!-- Logo -->
        <h1 class="text-xl font-bold text-gray-800">
            AlumniTrack
        </h1>

        <!-- Menu -->
        <div class="hidden md:flex items-center space-x-6 text-gray-600">

            <a href="{{ route('dashboard') }}"
               class="hover:text-blue-600 font-medium">
               Dashboard
            </a>

            <a href="{{ route('profil.karier')}}" class="hover:text-blue-600">
                Profil
            </a>

            <a href="{{ route('lowongan.index') }}" class="hover:text-blue-600">
                Lowongan
            </a>

            <a href="{{ route('forum.index') }}" class="hover:text-blue-600">
                Forum
            </a>

        </div>

        <!-- User -->
        <div class="flex items-center space-x-4">

            <span class="text-gray-700 font-medium">
                {{ auth()->user()->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
                    Logout
                </button>
            </form>

        </div>
    </nav>

    <main class="p-6">
        @yield('content')
    </main>

</body>
</html>
