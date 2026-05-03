<?php

namespace App\Http\Controllers;

use App\Models\JobVacancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobVacancyController extends Controller
{
    public function index()
    {
        $jobs = JobVacancy::where('status', 'published')->latest()->get();
        return view('alumni.lowongan.index', compact('jobs'));
    }

    // 🔹 Form tambah lowongan
    public function create()
    {
        return view('alumni.lowongan.create');
    }

    // 🔹 Simpan lowongan
    public function store(Request $request)
    {
        $request->validate([
            'posisi' => 'required',
            'perusahaan' => 'required',
            'deskripsi' => 'required',
            'kontak' => 'required',
        ]);

        JobVacancy::create([
            'user_id' => Auth::id(),
            'posisi' => $request->posisi,
            'perusahaan' => $request->perusahaan,
            'deskripsi' => $request->deskripsi,
            'kontak' => $request->kontak,
            'status' => 'pending'
        ]);

        return redirect()->route('lowongan.index')
            ->with('success', 'Lowongan berhasil dikirim, menunggu approval admin');
    }
}
