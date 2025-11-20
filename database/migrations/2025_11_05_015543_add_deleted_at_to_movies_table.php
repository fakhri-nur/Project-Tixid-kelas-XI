<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('movies', function (Blueprint $table) {
        // $table->softDeletes(); // kolom deleted_at sudah ada
    });
}

public function down(): void
{
    Schema::table('movies', function (Blueprint $table) {
        // $table->dropSoftDeletes(); // tidak perlu dihapus juga
    });
}

};
