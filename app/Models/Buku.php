<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'books';

    protected $fillable = [
        'judul',
        'penulis',
        'kategori',
        'harga',
        'tgl_terbit',
        'sampul',
    ];

    protected $casts = [
        'tgl_terbit' => 'date',
    ];

    public function photos()
    {
        return $this->hasMany(Post::class, 'buku_id');
    }
}
