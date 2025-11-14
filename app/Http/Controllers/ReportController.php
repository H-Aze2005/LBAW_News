<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'summary' => 'required|string|min:10',
        ]);

        $report = Report::create([
            'user_id' => Auth::id(),
            'summary' => $validated['summary'],
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Report submitted successfully',
        ]);
    }

    public function index()
    {
        $this->authorize('viewAny', Report::class);
        
        $reports = Report::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('pages.admin.reports', compact('reports'));
    }

    public function update(Request $request, $id)
    {
        $this->authorize('update', Report::class);
        
        $report = Report::findOrFail($id);
        
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $report->update(['status' => $validated['status']]);
        
        return response()->json(['success' => true]);
    }
}
