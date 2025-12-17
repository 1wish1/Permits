<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PermitType;

class PermitTypeController extends Controller
{
    // List all permit types
    public function index()
    {
        $permitTypes = PermitType::withCount('permits')->get();
        return view('permit.types', compact('permitTypes'));
    }

    // SHOW all requests for ONE permit type
    public function show(PermitType $permitType)
    {
        $permits = $permitType->permits()->with('user')->latest()->get();
        return view('permit.type_requests', compact('permitType', 'permits'));
    }

    // Store a new permit type
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        PermitType::create($request->only('name', 'description'));
        return redirect()->back()->with('success', 'Permit Type created successfully.');
    }

    // Show edit form
    public function edit(PermitType $permitType)
    {
        return view('permit.edit_type', compact('permitType'));
    }

    // Update permit type
    public function update(Request $request, PermitType $permitType)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $permitType->update($request->only('name', 'description'));
        return redirect()->route('permit-types.index')->with('success', 'Permit Type updated successfully.');
    }

    // Delete permit type
    public function destroy(PermitType $permitType)
    {
        $permitType->delete();
        return redirect()->back()->with('success', 'Permit Type deleted successfully.');
    }
}
