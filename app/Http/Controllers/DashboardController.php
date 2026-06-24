<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lead;
use Carbon\Carbon;
use App\Models\Source;

class DashboardController extends Controller
{
    //
    public function index()
    {
        $totalLeads = Lead::count();

        $convertedLeads = Lead::whereHas('status', function ($q) {
            $q->where('name', 'Converted');
        })->count();

        $todayLeads = Lead::whereDate(
            'created_at', 
            Carbon::today()
        )->count();

        $pendingFollowups = Lead::whereDate(
            'follow_up_date', 
            '<=',
            Carbon::today()
        )->count();

        $recentLeads = Lead::latest()->take(5)->get();

        return view('dashboard', compact('totalLeads', 'convertedLeads', 'todayLeads', 'pendingFollowups', 'recentLeads'));

    }

}
