<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use Illuminate\Http\Request;

class OrganizationController extends Controller
{
    /**
     * Menampilkan daftar organisasi
     */
    public function index()
    {
        $organizations = Organization::paginate(10);
        return view('admin.organizations.index', compact('organizations'));
    }

    /**
     * Menampilkan form tambah organisasi
     */
    public function create()
    {
        return view('admin.organizations.create');
    }

    /**
     * Menyimpan data organisasi baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:organizations,code',
        ]);

        Organization::create($request->only('name', 'code'));

        return redirect()
            ->route('admin.organizations.index')
            ->with('success', 'Organization berhasil ditambahkan');
    }

    /**
     * Menampilkan form edit organisasi
     */
    public function edit(Organization $organization)
    {
        return view('admin.organizations.edit', compact('organization'));
    }

    /**
     * Memperbarui data organisasi
     */
    public function update(Request $request, Organization $organization)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:organizations,code,' . $organization->id,
        ]);

        $organization->update($request->only('name', 'code'));

        return redirect()
            ->route('admin.organizations.index')
            ->with('success', 'Organization berhasil diperbarui');
    }

    /**
     * Menghapus organisasi
     */
    public function destroy(Organization $organization)
    {
        $organization->delete();

        return redirect()
            ->route('admin.organizations.index')
            ->with('success', 'Organization berhasil dihapus');
    }
}
