<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Berita extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'berita';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id_kat',
        'judul',
        'slug',
        'deskripsi',
        'gambar',
        'published_at',
    ];

    // Relasi ke kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kat');
    }
    public function views()
    {
        return $this->hasMany(views::class);
    }

}
