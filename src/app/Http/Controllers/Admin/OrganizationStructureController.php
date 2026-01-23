<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\OrganizationUnit;
use Illuminate\Http\Request;

class OrganizationStructureController extends Controller
{
    /**
     * Display organization structure page
     * User must select organization first
     */
    public function index(Request $request)
    {
        $organizations = Organization::orderBy('name')->get();
        $organizationId = $request->get('organization_id');
        $units = collect();

        if ($organizationId) {
            $units = OrganizationUnit::with([
                'childrenRecursive',
                'memberships' => function ($query) {
                    $query->where('is_active', true)
                          ->with(['student', 'position']);
                }
            ])
            ->where('organization_id', $organizationId)
            ->whereNull('parent_id') // root unit
            ->orderBy('level')
            ->get();
        }

        return view('admin.organization-structure.index', [
            'organizations'   => $organizations,
            'organizationId'  => $organizationId,
            'units'           => $units,
        ]);
    }
}
