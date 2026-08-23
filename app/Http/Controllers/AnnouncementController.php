<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Holiday;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::with('author')->orderBy('pinned', 'desc')->latest()->get();
        $holidays = Holiday::orderBy('date', 'asc')->get();

        return view('announcements.index', compact('announcements', 'holidays'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'required|string',
        ]);

        $announcement = Announcement::create([
            'title' => $request->title,
            'content' => $request->content,
            'category' => $request->category,
            'pinned' => $request->has('pinned'),
            'posted_by_user_id' => Auth::id(),
        ]);

        AuditLogService::log(
            'ANNOUNCEMENT_POSTED',
            'Company Broadcast',
            "Announcement '{$announcement->title}' published by " . Auth::user()->name
        );

        return back()->with('success', 'Company broadcast announcement posted successfully!');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();
        return back()->with('success', 'Announcement removed from broadcast board.');
    }
}
