<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Mengadaptasi tabel posts dari Pertemuan 5 (title, content) menjadi skema
 * Gallery Pertemuan 12 (title, description, picture) sesuai keputusan D-01.
 */
class AlterPostsTableForGallery extends Migration
{
    public function up()
    {
        Schema::table('posts', function (Blueprint $table) {
            if (Schema::hasColumn('posts', 'content')) {
                $table->dropColumn('content');
            }
            $table->text('description')->nullable()->after('title');
            $table->string('picture')->nullable()->after('description');
        });
    }

    public function down()
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn(['description', 'picture']);
            $table->text('content')->nullable();
        });
    }
}
