<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'alumni')->get();
        return view('admin.users.index', compact('users'));
    }

    public function approve($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'active';
        $user->save();

        return back()->with('success', 'User berhasil di-approve');
    }

    public function show($id)
    {
        $user = User::findOrFail($id);

        return view('admin.users.show', compact('user'));
    }

    public function reject($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'rejected';
        $user->save();

        return back()->with('success', 'User ditolak');
    }

    public function search(Request $request)
{
    $users = User::query();

    if ($request->name) {
        $users->where('name', 'like', '%' . $request->name . '%');
    }

    if ($request->jurusan) {
        $users->where('jurusan', 'like', '%' . $request->jurusan . '%');
    }

    if ($request->tahun_lulus) {
        $users->where('tahun_lulus', $request->tahun_lulus);
    }

    $users = $users->where('status', 'active')->get();

    return view('alumni.search', compact('users'));
}
}
