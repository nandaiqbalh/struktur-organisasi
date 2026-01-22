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
            $query->whereNull('parent_id')
                ->with(['children' => function ($query) {
                    // Recursively load all children
                    $query->with('children');
                }]);
        }])->get();

        return view('admin.organization-units.index', compact('organizations'));
    }

    public function create(Request $request)
    {
        $organizations = Organization::all();
        $selectedOrganizationId = $request->organization_id;
        $availableParents = collect();
        $rootUnits = collect();
        $units = collect();
        
        // Jika organisasi sudah dipilih
        if ($selectedOrganizationId) {
            // Ambil semua unit dari organisasi yang dipilih
            $allUnits = OrganizationUnit::where('organization_id', $selectedOrganizationId)->get();
            
            // Filter untuk mendapatkan unit yang bisa menjadi parent:
            // Unit yang belum digunakan sebagai parent di organisasi lain
            $availableParents = $allUnits->filter(function ($unit) use ($selectedOrganizationId) {
                // Cek apakah unit ini sudah digunakan sebagai parent di organisasi lain
                $isUsedInOtherOrg = OrganizationUnit::where('parent_id', $unit->id)
                    ->where('organization_id', '!=', $selectedOrganizationId)
                    ->exists();
                    
                return !$isUsedInOtherOrg;
            });
            
            // Untuk kompatibilitas dengan view
            $rootUnits = $availableParents->whereNull('parent_id');
            $units = $availableParents->whereNotNull('parent_id');
        }

        return view('admin.organization-units.create', compact(
            'organizations', 
            'selectedOrganizationId',
            'availableParents', 
            'rootUnits', 
            'units'
        ));
    }
    /**
     * Store a newly created organization unit.
     */
    public function store(Request $request)
    {
        $request->validate([
            'organization_id' => 'required|exists:organizations,id',
            'name' => 'required|string|max:255',
            'parent_id' => [
                'nullable',
                'exists:organization_units,id',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value) {
                        $parent = OrganizationUnit::find($value);
                        
                        // Validasi 1: Parent harus berasal dari organisasi yang sama
                        if ($parent && $parent->organization_id != $request->organization_id) {
                            $fail('Parent unit must belong to the same organization.');
                            return;
                        }
                        
                        // Validasi 2: Parent tidak boleh sudah digunakan di organisasi lain
                        $isUsedInOtherOrg = OrganizationUnit::where('parent_id', $value)
                            ->where('organization_id', '!=', $request->organization_id)
                            ->exists();
                            
                        if ($isUsedInOtherOrg) {
                            $fail('This unit is already used as a parent in another organization.');
                        }
                    }
                }
            ]
        ]);

        // Level akan dihitung otomatis di model boot()
        OrganizationUnit::create([
            'organization_id' => $request->organization_id,
            'name' => $request->name,
            'parent_id' => $request->parent_id,
            // Level tidak perlu di-set di sini, akan dihitung otomatis
        ]);

        return redirect()->route('admin.organization-units.index')
            ->with('success', 'Organization unit created successfully.');
    }

    /**
     * Show the form for editing the specified organization unit.
     */
    public function edit(OrganizationUnit $organizationUnit)
    {
        $organizations = Organization::all();
        
        // Untuk edit, kita perlu memfilter parent yang tersedia
        // Parent tidak boleh unit yang sedang diedit dan tidak boleh sudah digunakan di organisasi lain
        $availableParents = OrganizationUnit::where('organization_id', $organizationUnit->organization_id)
            ->where('id', '!=', $organizationUnit->id)
            ->get()
            ->filter(function ($unit) use ($organizationUnit) {
                // Cek apakah unit ini sudah digunakan sebagai parent di organisasi lain
                $isUsedInOtherOrg = OrganizationUnit::where('parent_id', $unit->id)
                    ->where('organization_id', '!=', $organizationUnit->organization_id)
                    ->exists();
                    
                return !$isUsedInOtherOrg;
            });

        return view('admin.organization-units.edit', compact('organizationUnit', 'organizations', 'availableParents'));
    }

    /**
     * Update the specified organization unit.
     */
    public function update(Request $request, OrganizationUnit $organizationUnit)
    {
        $request->validate([
            'organization_id' => 'required|exists:organizations,id',
            'name' => 'required|string|max:255',
            'parent_id' => [
                'nullable',
                'exists:organization_units,id',
                'not_in:' . $organizationUnit->id,
                function ($attribute, $value, $fail) use ($request, $organizationUnit) {
                    if ($value) {
                        $parent = OrganizationUnit::find($value);
                        
                        // Validasi 1: Parent harus berasal dari organisasi yang sama
                        if ($parent && $parent->organization_id != $request->organization_id) {
                            $fail('Parent unit must belong to the same organization.');
                            return;
                        }
                        
                        // Validasi 2: Parent tidak boleh sudah digunakan di organisasi lain
                        $isUsedInOtherOrg = OrganizationUnit::where('parent_id', $value)
                            ->where('organization_id', '!=', $request->organization_id)
                            ->exists();
                            
                        if ($isUsedInOtherOrg) {
                            $fail('This unit is already used as a parent in another organization.');
                        }
                    }
                }
            ]
        ]);

        $organizationUnit->update([
            'organization_id' => $request->organization_id,
            'name' => $request->name,
            'parent_id' => $request->parent_id,
            // Level akan di-update otomatis di model boot()
        ]);

        return redirect()->route('admin.organization-units.index')
            ->with('success', 'Organization unit updated successfully.');
    }

    /**
     * Remove the specified organization unit.
     */
    public function destroy(OrganizationUnit $organizationUnit)
    {
        // Sebelum menghapus, cek apakah unit ini punya children
        if ($organizationUnit->children()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Cannot delete organization unit that has child units.');
        }

        $organizationUnit->delete();

        return redirect()->route('admin.organization-units.index')
            ->with('success', 'Organization unit deleted successfully.');
    }
}