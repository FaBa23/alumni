<?php

namespace App\Http\Controllers;
use App\Models\JobVacancy;

class AdminJobController extends Controller
{
    public function index()
    {
        $jobs = JobVacancy::where('status', 'pending')->get();
        return view('admin.lowongan', compact('jobs'));
    }

    public function approve($id)
    {
        JobVacancy::findOrFail($id)->update(['status' => 'published']);
        return back()->with('success', 'Lowongan disetujui');
    }

    public function reject($id)
    {
        JobVacancy::findOrFail($id)->update(['status' => 'rejected']);
        return back()->with('success', 'Lowongan ditolak');
    }
}
