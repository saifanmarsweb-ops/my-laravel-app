<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;

class ActivityController extends Controller
{
    public function store(Request $request)
    {
         $request->validate([
            'lead_id' => 'required|exists:leads,id',
            'type' => 'required|string|max:255'
        ]);

        Activity::create([
            'lead_id' => $request->lead_id,
            'type' => $request->type,
            'notes' => $request->notes,
            'created_by' => auth()->id(),
        ]);
        
        return back()->with('success', 'Activity added successfully.');
    }
}
