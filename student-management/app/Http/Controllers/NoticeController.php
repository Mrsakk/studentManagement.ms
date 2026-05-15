<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoticeController extends Controller
{
    public function index()
    {
        $notices = Notice::with('poster')
            ->where('is_active', true)
            ->where('publish_date', '<=', now())
            ->where(function($q) {
                $q->whereNull('end_date')
                  ->orWhere('end_date', '>=', now());
            })
            ->latest()
            ->paginate(20);
        
        return view('notices.index', compact('notices'));
    }

    public function create()
    {
        return view('notices.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'publish_to' => 'required|in:all,teachers,students,parents',
            'publish_date' => 'required|date',
            'end_date' => 'nullable|date|after:publish_date',
        ]);

        Notice::create([
            'title' => $request->title,
            'content' => $request->content,
            'posted_by' => Auth::id(),
            'publish_to' => $request->publish_to,
            'publish_date' => $request->publish_date,
            'end_date' => $request->end_date,
            'is_active' => true,
        ]);

        return redirect()->route('notices.index')->with('success', 'Notice posted successfully');
    }

    public function show(Notice $notice)
    {
        return view('notices.show', compact('notice'));
    }

    public function edit(Notice $notice)
    {
        return view('notices.edit', compact('notice'));
    }

    public function update(Request $request, Notice $notice)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'publish_to' => 'required|in:all,teachers,students,parents',
            'publish_date' => 'required|date',
            'end_date' => 'nullable|date|after:publish_date',
        ]);

        $notice->update($request->all());

        return redirect()->route('notices.index')->with('success', 'Notice updated successfully');
    }

    public function destroy(Notice $notice)
    {
        $notice->delete();
        
        return redirect()->route('notices.index')->with('success', 'Notice deleted successfully');
    }

    public function toggleStatus(Notice $notice)
    {
        $notice->is_active = !$notice->is_active;
        $notice->save();
        
        return redirect()->route('notices.index')->with('success', 'Notice status updated');
    }
}