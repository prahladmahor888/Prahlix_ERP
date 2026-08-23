<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetHistory;
use App\Models\RecurringExpense;
use App\Models\User;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function index()
    {
        $assets = Asset::with(['currentAssignee', 'histories.user'])->orderBy('id', 'desc')->get();
        $recurringExpenses = RecurringExpense::orderBy('next_due_date', 'asc')->get();
        $employees = User::where('status', 'active')->get();

        return view('assets.index', compact('assets', 'recurringExpenses', 'employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
        ]);

        $tagCount = Asset::count() + 1;
        $assetTag = 'PRX-AST-' . str_pad($tagCount, 4, '0', STR_PAD_LEFT);

        $asset = Asset::create([
            'name' => $request->name,
            'asset_tag' => $assetTag,
            'serial_number' => $request->serial_number,
            'mac_address' => $request->mac_address,
            'category' => $request->category,
            'condition' => $request->condition ?? 'good',
            'current_assignee_id' => $request->current_assignee_id,
            'purchase_date' => $request->purchase_date,
            'purchase_cost' => $request->purchase_cost ?? 0,
        ]);

        if ($request->current_assignee_id) {
            AssetHistory::create([
                'asset_id' => $asset->id,
                'user_id' => $request->current_assignee_id,
                'action' => 'assigned',
                'notes' => 'Initial asset registration and assignment.',
            ]);
        }

        return back()->with('success', 'Asset registered successfully.');
    }

    public function assign(Request $request, Asset $asset)
    {
        $request->validate([
            'user_id' => 'nullable|exists:users,id',
        ]);

        $oldUser = $asset->current_assignee_id;
        $newUser = $request->user_id;

        $asset->update(['current_assignee_id' => $newUser]);

        if ($newUser) {
            AssetHistory::create([
                'asset_id' => $asset->id,
                'user_id' => $newUser,
                'action' => 'assigned',
                'notes' => $request->notes ?? 'Reassigned to employee.',
            ]);
        } else {
            AssetHistory::create([
                'asset_id' => $asset->id,
                'user_id' => $oldUser,
                'action' => 'returned',
                'notes' => $request->notes ?? 'Returned to inventory pool.',
            ]);
        }

        return back()->with('success', 'Asset assignment updated successfully.');
    }

    public function storeExpense(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:server,domain,saas,office',
            'amount' => 'required|numeric|min:0',
            'next_due_date' => 'required|date',
        ]);

        RecurringExpense::create([
            'title' => $request->title,
            'category' => $request->category,
            'amount' => $request->amount,
            'billing_cycle' => $request->billing_cycle ?? 'monthly',
            'next_due_date' => $request->next_due_date,
            'vendor' => $request->vendor,
            'status' => 'active',
        ]);

        return back()->with('success', 'Recurring infrastructure expense recorded.');
    }
}
