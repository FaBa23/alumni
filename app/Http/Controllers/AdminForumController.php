<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Forum;

class AdminForumController extends Controller
{
    public function index()
{
    $reports = Report::with(['forum.user', 'user'])
        ->where('status', 'pending')
        ->latest()
        ->get();

    return view('admin.forum.index', compact('reports'));
}
    public function delete($id)
{
    $forum = Forum::findOrFail($id);
    $forum->delete();

    return back()->with('success', 'Forum dihapus');
}
    public function resolve($id)
{
    $report = Report::findOrFail($id);

    $report->update([
        'status' => 'reviewed'
    ]);

    return back()->with('success', 'Report diselesaikan');
}
}
