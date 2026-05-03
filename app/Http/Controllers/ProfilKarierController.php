<?php

namespace App\Http\Controllers;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfilKarierController extends Controller
{
    public function edit()
{
    $profile = Auth::user()->profile;
    return view('alumni.profil-karier', compact('profile'));
}

public function update(Request $request)
{
    $request->validate([
        'status_karier' => 'required|string|max:100',
        'instansi' => 'required|string|max:255',
        'bidang_karier' => 'required|string|max:255',
        'tahun_mulai' => 'required|digits:4',
    ]);

    $user = Auth::user();

    Profile::updateOrCreate(
        ['user_id' => $user->id],
        [
            'status_karier' => $request->status_karier,
            'instansi' => $request->instansi,
            'bidang_karier' => $request->bidang_karier,
            'tahun_mulai' => $request->tahun_mulai,
        ]
    );

    return back()->with('success', 'Profil karier berhasil diperbarui');
}
}
