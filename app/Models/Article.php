<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $table = 'articles'; // FIX TABEL BENAR

    protected $fillable = [
        'title',
        'slug',
        'image',
        'body',
        'user_id',
    ];
}
