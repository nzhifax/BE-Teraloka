<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;

class RoleController extends Controller
{
    /**
     * LIST SEMUA ROLE
     */
    public function index()
    {
        return response()->json([
            'status' => true,
            'data' => Role::all()
        ]);
    }

    /**
     * DETAIL ROLE
     */
    public function show($id)
    {
        return response()->json([
            'status' => true,
            'data' => Role::findOrFail($id)
        ]);
    }

    /**
     * TAMBAH ROLE
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:roles,name'
        ]);

        $role = Role::create([
            'name' => $request->name
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Role berhasil ditambahkan',
            'data' => $role
        ], 201);
    }

    /**
     * UPDATE ROLE
     */
    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $request->validate([
            'name' => 'required|string|unique:roles,name,' . $id
        ]);

        $role->update([
            'name' => $request->name
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Role berhasil diperbarui',
            'data' => $role
        ]);
    }

    /**
     * HAPUS ROLE
     */
    public function destroy($id)
    {
        Role::findOrFail($id)->delete();

        return response()->json([
            'status' => true,
            'message' => 'Role berhasil dihapus'
        ]);
    }
}
