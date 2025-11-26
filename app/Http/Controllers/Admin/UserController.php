<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index()
    {
        $roles = Role::all();
        return view('backend.users.index', compact('roles'));
    }

        public function datatable(Request $request)
    {
        $query = User::with('roles')->select('users.*');
        $users = $query->skip($request->start)->take($request->length)->get();

        $data = [];
        $no = $request->start + 1;

        foreach ($users as $u) {
            $roleColors = [
                'admin'  => 'danger',
                'editor' => 'primary',
                'user'   => 'success',
            ];

            $data[] = [
                'no'     => $no++,   // ← ini nomor otomatis
                'name'   => $u->name,
                'email'  => $u->email,
                'role' => $u->roles->map(function ($r) {
                $color = [
                    'admin'  => 'danger',
                    'editor' => 'primary',
                    'user'   => 'success',
                ][$r->name] ?? 'secondary';

                return '<span class="badge bg-'.$color.' me-1">'.$r->name.'</span>';
            })->implode(''),
                'action' => '
                <div class="btn-group btn-group-sm " role="group" aria-label="Basic example">
                                                <button type="button" class="btn btn-warning editBtn" data-id="'.$u->id.'"> <i class="mdi mdi-pencil"></i> Ubah</button>
                                                <button type="button" class="btn btn-danger deleteBtn" data-id="'.$u->id.'"><i class="mdi mdi-delete"></i> Hapus</button>
                                                </div>
                '
            ];
        }

        return response()->json([
            "draw" => intval($request->draw),
            "recordsTotal" => User::count(),
            "recordsFiltered" => User::count(),
            "data" => $data
        ]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required',
            'email'  => 'required|email|unique:users,email',
            'password' => 'required|min:4',
            'roles' => 'required|array',
            'roles.*' => 'exists:roles,name'
        ]);

        $user = User::create([
            'name'  => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        $user->syncRoles($request->roles);

        return response()->json(['message' => 'User berhasil ditambahkan']);
    }

    public function show($id)
    {
        $user = User::with('roles')->findOrFail($id);
        return response()->json($user);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'   => 'required',
            'email'  => 'required|email|unique:users,email,' . $id,
            'roles' => 'required|array',
            'roles.*' => 'exists:roles,name'
        ]);

        $user = User::findOrFail($id);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email
        ]);

        $user->syncRoles($request->roles);

        return response()->json(['message' => 'User berhasil diperbarui']);
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();

        return response()->json(['message' => 'User dihapus']);
    }
}
