<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $status = request('status', 'all');

        $notes = Note::query()
            ->when($status === 'done', function ($query) {
                $query->where('is_done', true);
            })
            ->when($status === 'pending', function ($query) {
                $query->where('is_done', false);
            })
            ->latest()
            ->get();

        return view('notes.index', compact('notes', 'status'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('notes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'content' => ['required', 'string'],
            'is_done' => ['nullable', 'boolean'],
        ]);

        $validated['is_done'] = $request->boolean('is_done');

        Note::create($validated);

        return redirect()
            ->route('notes.index')
            ->with('success', 'Task created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Note $note)
    {
        return redirect()->route('notes.edit', $note);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Note $note)
    {
        return view('notes.edit', compact('note'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Note $note)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'content' => ['required', 'string'],
            'is_done' => ['nullable', 'boolean'],
        ]);

        $validated['is_done'] = $request->boolean('is_done');

        $note->update($validated);

        return redirect()
            ->route('notes.index')
            ->with('success', 'Task updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Note $note)
    {
        $note->delete();

        return redirect()
            ->route('notes.index')
            ->with('success', 'Task deleted successfully.');
    }
}
