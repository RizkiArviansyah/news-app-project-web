<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use App\Models\Kategori;

class ViewController extends Controller
{
    public function home(){

        $berita = Berita::all();

        $latestBerita = Berita::latest()->take(9)->get();

        $top = $latestBerita->get(0);       
        $bottom = $latestBerita->slice(1,3);  
        $right = $latestBerita->slice(4,5);   
        
        $kategori = Kategori::all();
     
        return view('frontend', compact('berita','top','right','bottom','kategori'));
    } 

    public function kategori($slug)
    {
        $kat_det = Kategori::where('slug', $slug)->firstOrFail();

        $kategori = Kategori::withCount('berita')->get();

        $berita = Berita::where('id_kat', $kat_det->id)
                        ->orderBy('created_at', 'desc')
                        ->paginate(4);
    
        return view('fe.kategori', compact('kat_det', 'berita', 'kategori'));
    }
    
    public function detail($slug)
    {
        $kategori = Kategori::all();
        $berita = Berita::where('slug', $slug)->firstOrFail();
        return view('fe.det_berita', compact('berita','kategori'));
    }
}
