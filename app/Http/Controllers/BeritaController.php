<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str; 


class BeritaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Tampilkan halaman berita
    public function berita()
    {
        $kategori = Kategori::all(); 
        return view('be.berita', compact('kategori'));
    }

    // DataTables ajax
    public function table_berita()
    {
        $query = Berita::with('kategori')->select('berita.*');

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('gambar', function($row){
                return $row->gambar ? '<img src="'.asset($row->gambar).'" width="100">' : '';
            })
            ->addColumn('kategori', function($row){
                return $row->kategori ? $row->kategori->name : '';
            })
            ->addColumn('action', function($row){
                return '
                <div class="d-flex gap-2">
                    <a href="javascript:void(0)" class="btn btn-primary btn-sm btn-edit" data-id="'.$row->id.'">EDIT</a>
                    <a href="javascript:void(0)" class="btn btn-danger btn-sm btn-delete" data-id="'.$row->id.'">HAPUS</a>
                </div>
            ';
            
            })
            ->rawColumns(['gambar','action','kategori'])
            ->make(true);
    }

    // Store berita
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_kat' => 'required',
            'judul' => 'required',
            'deskripsi' => 'required',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'published_at' => 'required|date'
        ]);

        if ($validator->fails()){
            return response()->json(['errors'=>$validator->errors()],422);
        }

        $gambarPath = $request->file('gambar')->store('gambar/berita','public');

        $berita = Berita::create([
            'id_kat' => $request->id_kat,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'gambar' => '/storage/'.$gambarPath,
            'published_at' => $request->published_at,
            'slug' => Str::slug($request->judul)
        ]);

        return response()->json(['success'=>true,'message'=>'Berita berhasil disimpan','data'=>$berita]);
    }

    // Edit
    public function edit($id)
    {
        $berita = Berita::findOrFail($id);
        return response()->json(['success'=>true,'data'=>$berita]);
    }

    // Update
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'id_kat' => 'required',
            'judul' => 'required',
            'deskripsi' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'published_at' => 'required|date'
        ]);

        if ($validator->fails()){
            return response()->json(['errors'=>$validator->errors()],422);
        }

        $berita = Berita::findOrFail($id);

        $berita->id_kat = $request->id_kat;
        $berita->judul = $request->judul;
        $berita->deskripsi = $request->deskripsi;
        $berita->published_at = $request->published_at;
        $berita->slug = Str::slug($request->judul);

        if ($request->hasFile('gambar')){
            $gambarPath = $request->file('gambar')->store('gambar/berita','public');
            $berita->gambar = '/storage/'.$gambarPath;
        }

        $berita->save();

        return response()->json(['success'=>true,'message'=>'Berita berhasil diperbarui','data'=>$berita]);
    }

    // Delete
    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);
        $berita->delete();

        return response()->json(['success'=>true,'message'=>'Berita berhasil dihapus']);
    }
}
