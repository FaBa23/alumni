@extends('layouts.admin')

@section('content')
<h1 class="text-3xl font-bold mb-6">Dashboard</h1>

<div class="grid grid-cols-3 gap-6">
    <div class="bg-white p-5 rounded-xl shadow">
        <h2 class="text-gray-500">Total Alumni</h2>
        <p class="text-2xl font-bold">120</p>
    </div>

    <div class="bg-white p-5 rounded-xl shadow">
        <h2 class="text-gray-500">Alumni Bekerja</h2>
        <p class="text-2xl font-bold">80</p>
    </div>

    <div class="bg-white p-5 rounded-xl shadow">
        <h2 class="text-gray-500">Alumni Kuliah</h2>
        <p class="text-2xl font-bold">40</p>
    </div>
</div>
@endsection