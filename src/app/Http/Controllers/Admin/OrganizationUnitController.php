<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\OrganizationUnit;
use Illuminate\Http\Request;

class OrganizationUnitController extends Controller
{
    /**
     * Display a listing of the organization units.
     */
    public function index()
    {
        $organizations = Organization::with(['organizationUnits' => function ($query) {
            $query->whereNull('parent_id')->with('children');
        }])->get();

        return view('admin.organization-units.index', compact('organizations'));
    }

    /**
     * Show the form for creating a new organization unit.
     */
    public function create()
    {
        $organizations = Organization::all();
        $units = OrganizationUnit::all();

        return view('admin.organization-units.create', compact('organizations', 'units'));
    }

    /**
     * Store a newly created organization unit.
     */
    public function store(Request $request)
    {
        $request->validate([
            'organization_id' => 'required|exists:organizations,id',
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:organization_units,id',
            'level' => 'required|integer|min:1',
        ]);

        OrganizationUnit::create($request->all());

        return redirect()
            ->route('admin.organization-units.index')
            ->with('success', 'Organization unit created successfully.');
    }

    /**
     * Show the form for editing the specified organization unit.
     */
    public function edit(OrganizationUnit $organizationUnit)
    {
        $organizations = Organization::all();
        $units = OrganizationUnit::where('id', '!=', $organizationUnit->id)->get();

        return view('admin.organization-units.edit', compact(
            'organizationUnit',
            'organizations',
            'units'
        ));
    }

    /**
     * Update the specified organization unit.
     */
    public function update(Request $request, OrganizationUnit $organizationUnit)
    {
        $request->validate([
            'organization_id' => 'required|exists:organizations,id',
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:organization_units,id|not_in:' . $organizationUnit->id,
            'level' => 'required|integer|min:1',
        ]);

        $organizationUnit->update($request->all());

        return redirect()
            ->route('admin.organization-units.index')
            ->with('success', 'Organization unit updated successfully.');
    }

    /**
     * Remove the specified organization unit.
     */
    public function destroy(OrganizationUnit $organizationUnit)
    {
        $organizationUnit->delete();

        return redirect()
            ->route('admin.organization-units.index')
            ->with('success', 'Organization unit deleted successfully.');
    }
}
