<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>AlumniTrack1 Admin</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 text-white min-h-screen p-5">
        <h2 class="text-2xl font-bold mb-6">AlumniTrack1</h2>
        <ul class="space-y-3">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="block p-2 rounded hover:bg-gray-700">
                    Dashboard
                </a>
            </li>

            <li>
                <a href="{{ route('admin.users.index') }}" class="block p-2 rounded hover:bg-gray-700">
                    Kelola Akun
                </a>
            </li>

            <li>
                <a href="{{ route('admin.lowongan') }}"
                class="block p-2 rounded hover:bg-gray-700">
                    Moderasi Lowongan
                </a>
            </li>

            <li>
                <a href="{{ route('admin.forum.index') }}"
                class="block p-2 rounded hover:bg-gray-700">
                    Moderasi Forum
                </a>
            </li>

            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full text-left p-2 rounded hover:bg-gray-700">
                        Logout
                    </button>
                </form>
            </li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="flex-1">
        <header class="bg-white shadow p-4 flex justify-between items-center">
            <h1 class="font-semibold">Admin Panel</h1>
            <div>
                <span class="mr-3">{{ auth()->user()->name }}</span>
            </div>
        </header>

        <div class="p-6">
            @yield('content')
        </div>
    </main>

</body>

</html>
