<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Views extends Model
{
    use HasFactory;

    protected $table = 'berita_views';
    protected $primaryKey = 'id';

    protected $fillable = [
        'berita_id', 
        'ip',   
    ];
}
