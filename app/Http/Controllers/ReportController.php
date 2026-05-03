<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;

class ReportController extends Controller
{
    public function store(Request $request, $forumId)
{
    $request->validate([
        'alasan' => 'required'
    ]);

    Report::create([
        'user_id' => auth()->id(),
        'forum_id' => $forumId,
        'alasan' => $request->alasan,
        'status' => 'pending'
    ]);

    return back()->with('success', 'Laporan terkirim');
}
}
