<?php

namespace App\Http\Controllers;

use App\Models\CompanyPolicy;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompanyPolicyController extends Controller
{
    public function index()
    {
        $policies = CompanyPolicy::latest()->get();
        return view('policies.index', compact('policies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'summary' => 'required|string',
        ]);

        $policy = CompanyPolicy::create([
            'title' => $request->title,
            'category' => $request->category,
            'version' => $request->version ?? 'v1.0',
            'summary' => $request->summary,
        ]);

        AuditLogService::log(
            'POLICY_PUBLISHED',
            'Corporate Governance',
            "Company policy '{$policy->title}' published."
        );

        return back()->with('success', 'New corporate policy published successfully!');
    }
}
