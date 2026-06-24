<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Status;
use App\Models\User;    

class StatusController extends Controller
{
    private function authorizeAdmin()
    {
        
        $user = auth()->user();
        
        if (!$user || !$user->hasRole('admin')) {
            abort(403);
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorizeAdmin();

        $statuses = Status::orderBy('order')->get();

        return view('statuses.index', compact('statuses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorizeAdmin();

        return view('statuses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'name' => 'required|max:255',
            'color' => 'nullable|string',
            'order' => 'nullable|integer'
        ]);

        $status = new Status();
        $status->name = $request->name;
        $status->color = $request->color;
        $status->order = $request->order ?? 0;
        $status->save();

        return redirect()
            ->route('statuses.index')
            ->with('success', 'Status created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Status $status)
    {
        return redirect()->route('statuses.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Status $status)
    {
        $this->authorizeAdmin();

        return view('statuses.edit', compact('status'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Status $status)
    {
        $this->authorizeAdmin();

        $request->validate([
            'name' => 'required|max:255',
            'color' => 'nullable|string',
            'order' => 'nullable|integer'
        ]);

        $status->name = $request->name;
        $status->color = $request->color;
        $status->order = $request->order ?? 0;
        $status->save();

        return redirect()
            ->route('statuses.index')
            ->with('success', 'Status updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Status $status)
    {
        $this->authorizeAdmin();

        $status->delete();

        return redirect()
            ->route('statuses.index')
            ->with('success', 'Status deleted successfully');
    }
}
