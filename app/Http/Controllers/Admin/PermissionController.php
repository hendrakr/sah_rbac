<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Validation\Rule;

class PermissionController extends Controller
{
    public function index()
    {
        // group by category (user., role., permission.)
        $permissions = Permission::all()->groupBy(function($p){
            if (str_starts_with($p->name, 'user.')) return 'User Management';
            if (str_starts_with($p->name, 'role.')) return 'Role Management';
            if (str_starts_with($p->name, 'permission.')) return 'Permission Management';
            return 'Others';
        });

        return view('backend.permissions.index', compact('permissions'));
    }

    public function datatable()
    {
        $query = Permission::select('permissions.*');

        return DataTables::of($query)
            ->addIndexColumn() 
            ->addColumn('action', function($r){
                return '

                 <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-warning editPermBtn" data-id="'.$r->id.'">
                        <i class="mdi mdi-pencil"></i> Ubah
                    </button>
                    <button type="button" class="btn btn-danger deletePermBtn" data-id="'.$r->id.'">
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
            'name' => ['required','string','max:100','unique:permissions,name']
        ]);

        Permission::create(['name' => $request->name]);

        return response()->json(['message' => 'Permission berhasil dibuat']);
    }

    public function show($id)
    {
        $p = Permission::findOrFail($id);
        return response()->json($p);
    }

    public function update(Request $request, $id)
    {
        $perm = Permission::findOrFail($id);

        $request->validate([
            'name' => ['required','string','max:100', Rule::unique('permissions','name')->ignore($perm->id)]
        ]);

        $perm->update(['name' => $request->name]);

        return response()->json(['message' => 'Permission berhasil diperbarui']);
    }

    public function destroy($id)
    {
        $perm = Permission::findOrFail($id);
        $perm->delete();
        return response()->json(['message' => 'Permission berhasil dihapus']);
    }
}
