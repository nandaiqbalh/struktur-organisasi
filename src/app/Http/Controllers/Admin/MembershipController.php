<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use App\Models\Student;
use App\Models\Organization;
use App\Models\OrganizationUnit;
use App\Models\Position;
use Illuminate\Http\Request;

class MembershipController extends Controller
{
    /**
     * Display a listing of the memberships.
     */
    public function index()
    {
        $memberships = Membership::with([
            'student',
            'organizationUnit.organization',
            'position'
        ])->get();

        return view('admin.memberships.index', compact('memberships'));
    }

    /**
     * Show the form for creating a new membership.
     */
    public function create(Request $request)
    {
        // 🔥 ORGANIZATION
        $organizations = Organization::all();
        $selectedOrganizationId = $request->organization_id;

        // 🔥 STUDENT (ANTI DOBEL)
        $students = Student::whereDoesntHave('membership')->get();

        // 🔥 UNIT TERGANTUNG ORGANIZATION
        $organizationUnits = collect();
        if ($selectedOrganizationId) {
            $organizationUnits = OrganizationUnit::where(
                'organization_id',
                $selectedOrganizationId
            )->get();
        }

        $positions = Position::all();

        return view('admin.memberships.create', compact(
            'organizations',
            'selectedOrganizationId',
            'students',
            'organizationUnits',
            'positions'
        ));
    }

    /**
     * Store a newly created membership.
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id|unique:memberships,student_id',
            'organization_unit_id' => 'required|exists:organization_units,id',
            'position_id' => 'required|exists:positions,id',
            'is_active' => 'boolean',
            'notes' => 'nullable|string'
        ]);

        Membership::create([
            'student_id' => $request->student_id,
            'organization_unit_id' => $request->organization_unit_id,
            'position_id' => $request->position_id,
            'is_active' => $request->is_active ?? true,
            'notes' => $request->notes,
        ]);

        return redirect()
            ->route('admin.memberships.index')
            ->with('success', 'Membership created successfully.');
    }

    /**
     * Show the form for editing the specified membership.
     */
    public function edit(Request $request, Membership $membership)
    {
        $organizations = Organization::all();
        $selectedOrganizationId =
            $request->organization_id ??
            $membership->organizationUnit->organization_id;

        // 🔥 STUDENT: yg dipakai + yg belum punya membership
        $students = Student::whereDoesntHave('membership')
            ->orWhere('id', $membership->student_id)
            ->get();

        $organizationUnits = OrganizationUnit::where(
            'organization_id',
            $selectedOrganizationId
        )->get();

        $positions = Position::all();

        return view('admin.memberships.edit', compact(
            'membership',
            'organizations',
            'selectedOrganizationId',
            'students',
            'organizationUnits',
            'positions'
        ));
    }

    /**
     * Update the specified membership.
     */
    public function update(Request $request, Membership $membership)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id|unique:memberships,student_id,' . $membership->id,
            'organization_unit_id' => 'required|exists:organization_units,id',
            'position_id' => 'required|exists:positions,id',
            'is_active' => 'boolean',
            'notes' => 'nullable|string'
        ]);

        $membership->update([
            'student_id' => $request->student_id,
            'organization_unit_id' => $request->organization_unit_id,
            'position_id' => $request->position_id,
            'is_active' => $request->is_active ?? true,
            'notes' => $request->notes,
        ]);

        return redirect()
            ->route('admin.memberships.index')
            ->with('success', 'Membership updated successfully.');
    }

    /**
     * Remove the specified membership.
     */
    public function destroy(Membership $membership)
    {
        $membership->delete();

        return redirect()
            ->route('admin.memberships.index')
            ->with('success', 'Membership deleted successfully.');
    }
}
