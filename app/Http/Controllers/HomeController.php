<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Invoice;
use App\Models\Project;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            'headcount' => User::where('status', 'active')->count(),
            'projects' => Project::where('status', 'active')->count(),
            'assets' => Asset::count(),
            'revenue' => Invoice::sum('total_amount') ?: 5200000,
        ];

        return view('home', compact('stats'));
    }
}
