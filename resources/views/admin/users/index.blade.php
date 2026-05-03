@extends('layouts.admin')

@section('content')

<div class="bg-white p-6 rounded-lg shadow">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">
            Kelola Akun Alumni
        </h2>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full border border-gray-200 rounded-lg overflow-hidden">

            <!-- HEADER -->
            <thead class="bg-gray-100">
                <tr class="text-left text-gray-600 text-sm uppercase">

                    <th class="p-3">Nama</th>
                    <th class="p-3">Email</th>
                    <th class="p-3">Status</th>
                    <th class="p-3 text-center">Aksi</th>

                </tr>
            </thead>

            <!-- BODY -->
            <tbody class="text-gray-700">

                @forelse($users as $user)
                <tr class="border-t hover:bg-gray-50 transition">

                    <!-- NAMA -->
                    <td class="p-3 font-medium">
                        {{ $user->name }}
                    </td>

                    <!-- EMAIL -->
                    <td class="p-3">
                        {{ $user->email }}
                    </td>

                    <!-- STATUS -->
                    <td class="p-3">
                        @if($user->status == 'pending')
                            <span class="px-3 py-1 text-sm bg-yellow-100 text-yellow-700 rounded-full">
                                Pending
                            </span>
                        @elseif($user->status == 'active')
                            <span class="px-3 py-1 text-sm bg-green-100 text-green-700 rounded-full">
                                Active
                            </span>
                        @else
                            <span class="px-3 py-1 text-sm bg-red-100 text-red-700 rounded-full">
                                Rejected
                            </span>
                        @endif
                    </td>

                    <!-- AKSI -->
                    <td class="p-3 text-center space-x-2">

                        <!-- LIHAT DATA (DETAIL FULL) -->
                        <a href="{{ route('admin.users.show', $user->id) }}"
                           class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded shadow">
                            Lihat Data
                        </a>

                        <!-- APPROVE / REJECT -->
                        @if($user->status == 'pending')

                            <form method="POST"
                                  action="{{ route('admin.approve', $user->id) }}"
                                  class="inline">
                                @csrf
                                <button class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded shadow">
                                    Approve
                                </button>
                            </form>

                            <form method="POST"
                                  action="{{ route('admin.reject', $user->id) }}"
                                  class="inline">
                                @csrf
                                <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded shadow">
                                    Reject
                                </button>
                            </form>

                        @endif

                    </td>

                </tr>
                @empty

                <tr>
                    <td colspan="4" class="p-6 text-center text-gray-500">
                        Tidak ada data user
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>
    </div>

</div>

@endsection
