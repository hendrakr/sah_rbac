<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class RoleController extends Controller
{
    public function index()
    {
        // permission categories for checkbox grouping (template A grouped)
        $permissions = Permission::all()->groupBy(function($p){
            if (str_starts_with($p->name, 'user.')) return 'User Management';
            if (str_starts_with($p->name, 'role.')) return 'Role Management';
            if (str_starts_with($p->name, 'permission.')) return 'Permission Management';
            if (str_starts_with($p->name, 'metadata.')) {
            return 'Metadata Management'; // Ganti 'Metadata Management' dengan nama grup baru Anda
            }
            if (str_starts_with($p->name, 'data.')) {
            return 'Data Spasial Management'; // Ganti 'Data Spasial Management' dengan nama grup baru Anda
            }
            return 'Yang lain';
        });

        return view('backend.roles.index', compact('permissions'));
    }

   public function datatable()
{
         $query = Role::select('roles.*')
    ->withCount(['permissions as permissions_count']);


    return DataTables::of($query)
        ->addIndexColumn() // <--- Tambahkan ini untuk nomor urut
          ->filterColumn('permissions_count', function($query, $keyword) {
            // contoh: cari role yang punya permission dengan nama mengandung keyword
            $query->whereHas('permissions', function($q) use ($keyword) {
                $q->whereRaw('LOWER(name) LIKE ?', ['%'.Str::lower($keyword).'%']);
            });
        })
        ->editColumn('permissions_count', function ($r) {
            return $r->permissions_count ?? 0;
        })
        ->addColumn('action', function ($r) {
            return '
                <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-warning editRoleBtn" data-id="'.$r->id.'">
                        <i class="mdi mdi-pencil"></i> Ubah
                    </button>
                    <button type="button" class="btn btn-danger deleteRoleBtn" data-id="'.$r->id.'">
                        <i class="mdi mdi-delete"></i> Hapus
                    </button>
                </div>
            ';
        })
        ->rawColumns(['action'])
        ->make(true);
}


    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required','string','max:50','unique:roles,name'],
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name'
        ]);

        $role = Role::create(['name' => $request->name]);

            if ($request->has('permissions')) {
            $role->syncPermissions(Permission::whereIn('name', $request->permissions)->get());

        }

        return response()->json(['message' => 'Role berhasil dibuat']);
    }

    public function show($id)
    {
        $role = Role::with('permissions')->findOrFail($id);
        return response()->json($role);
    }

    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $request->validate([
            'name' => ['required','string','max:50', Rule::unique('roles','name')->ignore($role->id)],
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name'
        ]);

        $role->update(['name' => $request->name]);
        $role->syncPermissions(
        Permission::whereIn('name', $request->permissions ?? [])->get()
    );

        return response()->json(['message' => 'Role berhasil diperbarui']);
    }

    public function destroy($id)
    {
        $role = Role::findOrFail($id);

        // optional: prevent deleting system roles
        if (in_array($role->name, ['admin'])) {
            return response()->json(['message' => 'Role ini tidak dapat dihapus.'], 403);
        }

        $role->delete();

        return response()->json(['message' => 'Role berhasil dihapus']);
    }
}
