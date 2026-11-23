<?php

use App\Models\Buku;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AddBukuSeoToBooksTable extends Migration
{
    public function up()
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('buku_seo')->nullable()->after('judul');
        });

        // Pengisian slug unik untuk seluruh data buku lama yang belum memiliki buku_seo (P12 §3.2.1).
        $books = Buku::whereNull('buku_seo')->orWhere('buku_seo', '')->orderBy('id')->get();
        foreach ($books as $buku) {
            $baseSlug = Str::slug($buku->judul);
            if (empty($baseSlug)) {
                $baseSlug = 'buku';
            }

            $slug = $baseSlug;
            $counter = 1;

            while (
                Buku::where('buku_seo', $slug)
                    ->where('id', '!=', $buku->id)
                    ->exists()
            ) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }

            $buku->buku_seo = $slug;
            $buku->save();
        }
    }

    public function down()
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn('buku_seo');
        });
    }
}
