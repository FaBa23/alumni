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
            <li><a href="#" class="block p-2 rounded hover:bg-gray-700">Dashboard</a></li>
            <li><a href="#" class="block p-2 rounded hover:bg-gray-700">Alumni</a></li>
            <li><a href="#" class="block p-2 rounded hover:bg-gray-700">Logout</a></li>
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