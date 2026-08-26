<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str; 

class KategoriController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Halaman kategori
    public function kategori()
    {
        return view('be.kategori');
    }

    // DataTable ajax
    public function table_kategori()
    {
        $query = Kategori::select('kategori.*');

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                return '<div class="d-flex gap-2">
                    <a href="javascript:void(0)" class="btn btn-primary btn-sm btn-edit" data-id="'.$row->id.'">EDIT</a>
                    <a href="javascript:void(0)" class="btn btn-danger btn-sm btn-delete" data-id="'.$row->id.'">HAPUS</a>
                </div>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    // Store kategori
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255'
        ]);

        if ($validator->fails()){
            return response()->json(['errors'=>$validator->errors()],422);
        }

        $kategori = Kategori::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return response()->json(['success'=>true,'message'=>'Kategori berhasil disimpan','data'=>$kategori]);
    }

    // Edit kategori
    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);
        return response()->json(['success'=>true,'data'=>$kategori]);
    }

    // Update kategori
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255'
        ]);

        if ($validator->fails()){
            return response()->json(['errors'=>$validator->errors()],422);
        }

        $kategori = Kategori::findOrFail($id);
        $kategori->name = $request->name;
        $kategori->slug = Str::slug($request->name);
        $kategori->save();

        return response()->json(['success'=>true,'message'=>'Kategori berhasil diperbarui','data'=>$kategori]);
    }

    // Delete kategori
    public function destroy($id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->delete();

        return response()->json(['success'=>true,'message'=>'Kategori berhasil dihapus']);
    }
}
