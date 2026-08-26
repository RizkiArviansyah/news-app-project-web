<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kategori extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kategori';
    protected $primaryKey = 'id';

    protected $fillable = [
        'name', 
        'slug',   
    ];

    public function berita()
    {
        return $this->hasMany(Berita::class, 'id_kat');
    }
}
