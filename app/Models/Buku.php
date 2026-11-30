<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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

    protected static function booted()
    {
        static::creating(function (Buku $buku) {
            if (empty($buku->buku_seo)) {
                $buku->buku_seo = static::makeUniqueSlug($buku->judul);
            }
        });
    }

    public static function makeUniqueSlug($title, $ignoreId = null): string
    {
        $baseSlug = Str::slug((string) $title);
        if (empty($baseSlug)) {
            $baseSlug = 'buku';
        }

        $slug = $baseSlug;
        $counter = 1;

        while (
            static::where('buku_seo', $slug)
                ->when($ignoreId, function ($query, $ignoreId) {
                    return $query->where('id', '!=', $ignoreId);
                })
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /**
     * Mengembalikan URL publik foto sampul apabila berkasnya tersedia di storage.
     */
    public function getSampulUrlAttribute(): ?string
    {
        if (!$this->sampul) {
            return null;
        }

        $exists = Storage::disk('public')->exists($this->sampul)
            || file_exists(public_path('storage/' . $this->sampul));

        return $exists ? asset('storage/' . $this->sampul) : null;
    }

    public function photos()
    {
        return $this->hasMany(Post::class, 'buku_id');
    }
}
