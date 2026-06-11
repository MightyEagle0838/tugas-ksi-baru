<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NoteController extends Controller
{
    // ASVS V4.1.3: Scoped query — only returns notes belonging to the authenticated user.
    // ASVS V5.3.5: Uses Eloquent ORM; no raw SQL.
    public function index(): View
    {
        $notes = auth()->user()->notes()->latest()->get();

        return view('notes.index', compact('notes'));
    }

    public function create(): View
    {
        return view('notes.create');
    }

    // ASVS V4.1.3: New note is created through the user relationship, auto-assigning user_id.
    // ASVS V5.3.5: Uses Eloquent ORM create() with validated data.
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ]);

        auth()->user()->notes()->create($validated);

        return to_route('notes.index');
    }

    // ASVS V4.1.3: Ownership check — prevents IDOR by verifying user_id matches auth()->id().
    // ASVS V5.3.5: Uses Eloquent ORM; no raw SQL.
    public function show(Note $note): View
    {
        if ($note->user_id !== auth()->id()) {
            abort(403);
        }

        return view('notes.show', compact('note'));
    }

    // ASVS V4.1.3: Ownership check — prevents IDOR by verifying user_id matches auth()->id().
    // ASVS V5.3.5: Uses Eloquent ORM; no raw SQL.
    public function edit(Note $note): View
    {
        if ($note->user_id !== auth()->id()) {
            abort(403);
        }

        return view('notes.edit', compact('note'));
    }

    // ASVS V4.1.3: Ownership check — prevents IDOR by verifying user_id matches auth()->id().
    // ASVS V5.3.5: Uses Eloquent ORM update() with validated data.
    public function update(Request $request, Note $note): RedirectResponse
    {
        if ($note->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ]);

        $note->update($validated);

        return to_route('notes.index');
    }

    // ASVS V4.1.3: Ownership check — prevents IDOR by verifying user_id matches auth()->id().
    // ASVS V5.3.5: Uses Eloquent ORM delete().
    public function destroy(Note $note): RedirectResponse
    {
        if ($note->user_id !== auth()->id()) {
            abort(403);
        }

        $note->delete();

        return to_route('notes.index');
    }
}
