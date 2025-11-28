<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\KategoriBerita;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    // Page index
    public function index()
    {
        $kategori = KategoriBerita::orderBy('name')->get();
        return view('backend.berita.index', compact('kategori'));
    }

    // Datatables
    public function datatable(Request $request)
    {
        $query = Berita::with('kategori')->select('berita.*');

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('created_at', fn($r) => $r->created_at->format('Y-m-d'))
            ->addColumn('kategori', fn($r) => $r->kategori->name)
            ->addColumn('gambar', function($r){
                return $r->gambar
                    ? '<img src="'.asset('uploads/berita/'.$r->gambar).'" width="60">'
                    : '-';
            })
            ->addColumn('action', function($r){
                return '
                <div class="btn-group btn-group-sm" role="group">
                    <button class="btn btn-warning editBtn" data-id="'.$r->id.'">
                        <i class="mdi mdi-pencil"></i> Ubah
                    </button>
                    <button class="btn btn-danger deleteBtn" data-id="'.$r->id.'">
                        <i class="mdi mdi-delete"></i> Hapus
                    </button>
                </div>
                ';
            })
            ->rawColumns(['action','gambar'])
            ->make(true);
    }

    // Store
    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategori_berita,id',
            'judul'       => 'required|string|max:255|unique:berita,judul',
            'konten'      => 'required|string',
            'gambar'      => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'status_publish' => 'required|in:draft,publish',
            'status_headline' => 'required|in:ya,tidak'
        ]);

        $slug = Str::slug($request->judul);
        $base = $slug; $i=1;
        while (Berita::where('slug',$slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        // Upload gambar
        $fileName = null;
        if ($request->hasFile('gambar')) {
            $fileName = time().'-'.uniqid().'.'.$request->gambar->extension();
            $request->gambar->move(public_path('uploads/berita'), $fileName);
        }

        $berita = Berita::create([
            'kategori_id' => $request->kategori_id,
            'judul' => $request->judul,
            'slug' => $slug,
            'gambar' => $fileName,
            'konten' => $request->konten,
            'status_publish' => $request->status_publish,
            'status_headline' => $request->status_headline
        ]);

        return response()->json(['message' => 'Berita berhasil dibuat', 'data' => $berita]);
    }

    // Show
    public function show($id)
    {
        $berita = Berita::findOrFail($id);
        return response()->json($berita);
    }

    // Update
    public function update(Request $request, $id)
    {
        $berita = Berita::findOrFail($id);

        $request->validate([
            'kategori_id' => 'required|exists:kategori_berita,id',
            'judul'       => 'required|string|max:255|unique:berita,judul,'.$berita->id,
            'konten'      => 'required|string',
            'gambar'      => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'status_publish' => 'required|in:draft,publish',
            'status_headline' => 'required|in:ya,tidak'
        ]);

        $slug = Str::slug($request->judul);
        $base = $slug; $i=1;
        while (Berita::where('slug',$slug)->where('id','!=',$berita->id)->exists()) {
            $slug = $base.'-'.$i++;
        }

        // Upload gambar baru
        $fileName = $berita->gambar;
        if ($request->hasFile('gambar')) {

            // hapus file lama
            if ($berita->gambar && file_exists(public_path('uploads/berita/'.$berita->gambar))) {
                unlink(public_path('uploads/berita/'.$berita->gambar));
            }

            $fileName = time().'-'.uniqid().'.'.$request->gambar->extension();
            $request->gambar->move(public_path('uploads/berita'), $fileName);
        }

        $berita->update([
            'kategori_id' => $request->kategori_id,
            'judul' => $request->judul,
            'slug' => $slug,
            'gambar' => $fileName,
            'konten' => $request->konten,
            'status_publish' => $request->status_publish,
            'status_headline' => $request->status_headline
        ]);

        return response()->json(['message' => 'Berita berhasil diperbarui']);
    }

    // Destroy
    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);

        // hapus file
        if ($berita->gambar && file_exists(public_path('uploads/berita/'.$berita->gambar))) {
            unlink(public_path('uploads/berita/'.$berita->gambar));
        }

        $berita->delete();

        return response()->json(['message' => 'Berita berhasil dihapus']);
    }
}
