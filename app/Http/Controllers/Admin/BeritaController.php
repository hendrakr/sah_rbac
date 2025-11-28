<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\KategoriBerita;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage; // Import Storage

class BeritaController extends Controller
{
    public function index()
    {
        // Mengambil semua kategori untuk dropdown di form
        $kategori = KategoriBerita::all(); 
        return view('backend.berita.index', compact('kategori'));
    }

    public function datatable()
    {
        $data = Berita::with('kategori')->latest()->get();

        return datatables()->of($data)
            ->addIndexColumn() // Mengatasi warning DT_RowIndex
            ->addColumn('kategori', fn($row) => $row->kategori->name ?? '-') 
            ->addColumn('status_publish', fn($row) =>
                $row->status_publish == 'publish'
                    ? '<span class="badge bg-success">Publish</span>'
                    : '<span class="badge bg-secondary">Draft</span>'
            )
            ->addColumn('gambar', function($row){
                if (!$row->gambar) return '-';
                // Menggunakan asset() untuk mengakses file dari public/storage
                return '<img src="'.asset('storage/berita/'.$row->gambar).'" width="70">';
            })
            ->addColumn('aksi', function($row){
                return '
                    <button class="btn btn-sm btn-warning edit" data-id="'.$row->id.'">Edit</button>
                    <button class="btn btn-sm btn-danger delete" data-id="'.$row->id.'">Hapus</button>
                ';
            })
            ->rawColumns(['aksi','gambar','status_publish'])
            ->make(true);
    }

    public function store(Request $r)
    {
        $r->validate([
            'judul' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori_berita,id',
            'konten' => 'required',
            'status_publish' => 'required|in:draft,publish',
            'gambar' => 'nullable|image|max:2048',
        ]);

        $slug = Str::slug($r->judul);
        // Pastikan slug unik saat create
        $baseSlug = $slug;
        $i = 1;
        while (Berita::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }

        $fileName = null;
        if ($r->hasFile('gambar')) {
            $fileName = time() . '.' . $r->gambar->extension();
            // Store di direktori storage/app/public/berita
            $r->gambar->storeAs('public/berita', $fileName);
        }

        Berita::create([
            'kategori_id' => $r->kategori_id,
            'judul' => $r->judul,
            'slug' => $slug,
            'gambar' => $fileName,
            'konten' => $r->konten,
            'status_publish' => $r->status_publish,
        ]);

        return response()->json(['success' => true]);
    }

   // BeritaController.php
    public function show($id) // Ganti Implicit Model Binding menjadi Explicit ID
    {
        // Cari data berita berdasarkan ID, dan eager load relasi 'kategori'
        $berita = Berita::with('kategori')->find($id);

        // Jika berita tidak ditemukan
        if (!$berita) {
            return response()->json(['message' => 'Berita tidak ditemukan'], 404);
        }
        
        // Kembalikan model Berita LENGKAP sebagai JSON
        // Ini akan mencakup semua kolom (judul, konten, kategori_id, dll)
        return response()->json($berita);
    }
    public function update(Request $r, Berita $berita)
    {
        $r->validate([
            'judul' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori_berita,id',
            'konten' => 'required',
            'status_publish' => 'required|in:draft,publish',
            'gambar' => 'nullable|image|max:2048',
        ]);

        $fileName = $berita->gambar;
        $slug = $berita->slug;

        // Cek jika judul berubah, generate slug baru yang unik
        if ($r->judul != $berita->judul) {
            $slug = Str::slug($r->judul);
            $baseSlug = $slug;
            $i = 1;
            // Cek keunikan slug, kecuali ID berita yang sedang diupdate
            while (Berita::where('slug', $slug)->where('id','!=',$berita->id)->exists()) {
                $slug = $baseSlug . '-' . $i++;
            }
        }

        if ($r->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($berita->gambar) {
                 Storage::delete('public/berita/' . $berita->gambar);
            }
            
            $fileName = time() . '.' . $r->gambar->extension();
            $r->gambar->storeAs('public/berita', $fileName);
        }

        $berita->update([
            'kategori_id' => $r->kategori_id,
            'judul' => $r->judul,
            'konten' => $r->konten,
            'status_publish' => $r->status_publish,
            'gambar' => $fileName,
            'slug' => $slug, 
        ]);

        return response()->json(['success' => true]);
    }

    public function destroy(Berita $berita)
    {
        // Hapus file dari storage sebelum menghapus record
        if ($berita->gambar) {
            Storage::delete('public/berita/'.$berita->gambar);
        }

        $berita->delete();
        return response()->json(['success' => true]);
    }
}