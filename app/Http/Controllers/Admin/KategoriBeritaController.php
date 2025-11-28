<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KategoriBerita;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;

class KategoriBeritaController extends Controller
{
    // Tampilkan page
    public function index()
    {
        return view('backend.kategori_berita.index');
    }

    // DataTables server-side
    public function datatable(Request $request)
    {
        $query = KategoriBerita::select('id','name','slug','description','created_at');

        return DataTables::of($query)
            ->addIndexColumn() // DT_RowIndex
            ->editColumn('created_at', function($r){
                return $r->created_at ? $r->created_at->format('Y-m-d') : '';
            })
            ->addColumn('action', function($r){
                return '
                 <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-warning editBtn" data-id="'.$r->id.'">
                        <i class="mdi mdi-pencil"></i> Ubah
                    </button>
                    <button type="button" class="btn btn-danger deleteBtn" data-id="'.$r->id.'">
                        <i class="mdi mdi-delete"></i> Hapus
                    </button>
                </div>
    ';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    // Store
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:150|unique:kategori_berita,name',
            'description' => 'nullable|string',
        ]);

        $slug = Str::slug($request->name);

        // pastikan slug unik (tambah angka bila perlu)
        $base = $slug;
        $i = 1;
        while (KategoriBerita::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        $kat = KategoriBerita::create([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
        ]);

        return response()->json(['message' => 'Kategori berita berhasil dibuat', 'data' => $kat]);
    }

    // Show (ambil detail)
    public function show($id)
    {
        $kat = KategoriBerita::findOrFail($id);
        return response()->json($kat);
    }

    // Update
    public function update(Request $request, $id)
    {
        $kat = KategoriBerita::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:150|unique:kategori_berita,name,'.$kat->id,
            'description' => 'nullable|string',
        ]);

        $slug = Str::slug($request->name);
        $base = $slug; $i = 1;
        while (KategoriBerita::where('slug', $slug)->where('id','!=',$kat->id)->exists()) {
            $slug = $base . '-' . $i++;
        }

        $kat->update([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
        ]);

        return response()->json(['message' => 'Kategori berita berhasil diperbarui']);
    }

    // Destroy
    public function destroy($id)
    {
        $kat = KategoriBerita::findOrFail($id);
        $kat->delete();

        return response()->json(['message' => 'Kategori berita berhasil dihapus']);
    }
}
