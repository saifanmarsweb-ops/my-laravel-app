<?php

namespace App\Http\Controllers;

use App\Models\Source;
use Illuminate\Http\Request;

class SourceController extends Controller
{
    public function index()
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $sources = Source::latest()->get();

        return view('sources.index', compact('sources'));
    }

    public function create()
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403);
        }

        return view('sources.create');
    }

    public function store(Request $request)
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|max:255'
        ]);

        Source::create([
            'name' => $request->name
        ]);

        return redirect()
            ->route('sources.index')
            ->with('success', 'Source created successfully');
    }

    public function edit(Source $source)
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403);
        }

        return view('sources.edit', compact('source'));
    }

    public function update(Request $request, Source $source)
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|max:255'
        ]);

        $source->update([
            'name' => $request->name
        ]);

        return redirect()
            ->route('sources.index')
            ->with('success', 'Source updated successfully');
    }

    public function destroy(Source $source)
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $source->delete();

        return redirect()
            ->route('sources.index')
            ->with('success', 'Source deleted successfully');
    }
}