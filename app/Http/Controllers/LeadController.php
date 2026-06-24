<?php

namespace App\Http\Controllers;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Source;
use App\Models\Status;
use App\Models\User;
use App\Http\Requests\StoreLeadRequest;
use App\Http\Requests\UpdateLeadRequest;

class LeadController extends Controller
{
    // public function index()
    // {
    //     // $leads = Lead::latest()->get();
    //     $leads = Lead::with(['source', 'status', 'assignedUser'])->latest()->get();
    //     return view('leads.index', compact('leads'));
    // }

    public function index(Request $request)
    {

        $query = Lead::with(['source', 'status', 'assignedUser']);

        //Role Based Access Control
        if (auth()->user()->hasRole('executive')) {
            $query->where('assigned_to', auth()->id());
        }

        if ($request->has('search')) {
            $search = $request->input('search');    
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('phone', 'like', "%$search%");
            });
        }

        $leads = $query->latest()->get();
        return view('leads.index', compact('leads'));
    }

    public function create()
    {

        if (auth()->user()->hasRole('executive')) {
            abort(403);
        }

        $sources = Source::all();
        $statuses = Status::all();
        $users = User::all();
        return view('leads.create', compact('sources', 'statuses', 'users'));
    }

    public function store(StoreLeadRequest $request)
    {
        Lead::create($request->validated());

        return redirect()->route('leads.index')->with('success', 'Lead created successfully.');
    }

    public function show(Lead $lead)
    {
        $lead->load(['source', 'status', 'assignedUser', 'activities.user']);
        return view('leads.show', compact('lead'));
    }

    public function edit(Lead $lead){
        $sources = Source::all();
        $statuses = Status::all();
        $users = User::all();
        return view('leads.edit', compact('lead', 'sources', 'statuses', 'users'));
    }

    public function update(UpdateLeadRequest $request, Lead $lead)
    {
        

        $lead->update($request->validated());
        
        return redirect()->route('leads.index')->with('success', 'Lead updated successfully.');
    }

    public function destroy(Lead $lead)
    {
        $lead->delete();
        return redirect()->route('leads.index')->with('success', 'Lead deleted successfully.');
    }


}
