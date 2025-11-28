<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jdih;
use Illuminate\Http\Request;
use DataTables;
use Illuminate\Support\Str;

class JdihController extends Controller
{
    public function index()
    {
        return view('backend.jdih.index');
    }

    public function datatable()
    {
        $query = Jdih::select('jdih.*');

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('file', function($r){
                if (!$r->file) return '-';
                return '<a href="'.asset('uploads/jdih/'.$r->file).'" target="_blank" class="btn btn-info btn-sm">
                        <i class="mdi mdi-file-pdf"></i> Lihat
                        </a>';
            })
            ->addColumn('action', function($r){
                return '
                <div class="btn-group btn-group-sm">
                    <button class="btn btn-warning editBtn" data-id="'.$r->id.'">
                        <i class="mdi mdi-pencil"></i>
                    </button>
                    <button class="btn btn-danger deleteBtn" data-id="'.$r->id.'">
                        <i class="mdi mdi-delete"></i>
                    </button>
                </div>';
            })
            ->rawColumns(['file','action'])
            ->make(true);
    }

    public function store(Request $request)
{
    $request->validate([
        'jenis_produk_hukum' => 'required|max:150',
        'nomor_peraturan' => 'required|max:150',
        'tahun' => 'required|digits:4',
        'tentang' => 'required|max:150',
        'file' => 'required|mimes:pdf|max:2048', // wajib upload
    ]);

    $fileName = time().'_'.$request->file('file')->getClientOriginalName();
    $request->file('file')->move(public_path('uploads/jdih'), $fileName);

    Jdih::create([
        'jenis_produk_hukum' => $request->jenis_produk_hukum,
        'nomor_peraturan' => $request->nomor_peraturan,
        'tahun' => $request->tahun,
        'tentang' => $request->tentang,
        'file' => $fileName,
    ]);

    return response()->json(['success' => true]);
}


    public function show($id)
    {
        return Jdih::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $item = Jdih::findOrFail($id);

        $request->validate([
            'jenis_produk_hukum' => 'required',
            'nomor_peraturan' => 'required',
            'tahun' => 'required',
            'tentang' => 'required',
            'file' => 'nullable|mimes:pdf|max:5000'
        ]);

        $fileName = $item->file;
        if ($request->hasFile('file')) {
            // Hapus file lama
            if ($item->file && file_exists(public_path('uploads/jdih/'.$item->file))) {
                unlink(public_path('uploads/jdih/'.$item->file));
            }

            $fileName = time().'-'.$request->file->getClientOriginalName();
            $request->file->move(public_path('uploads/jdih'), $fileName);
        }

        $item->update([
            'jenis_produk_hukum' => $request->jenis_produk_hukum,
            'nomor_peraturan' => $request->nomor_peraturan,
            'tahun' => $request->tahun,
            'tentang' => $request->tentang,
            'file' => $fileName
        ]);

        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        $item = Jdih::findOrFail($id);

        if ($item->file && file_exists(public_path('uploads/jdih/'.$item->file))) {
            unlink(public_path('uploads/jdih/'.$item->file));
        }

        $item->delete();
        return response()->json(['success' => true]);
    }
}
