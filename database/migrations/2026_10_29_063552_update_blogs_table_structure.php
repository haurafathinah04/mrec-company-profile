<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            if (Schema::hasColumn('blogs', 'deskripsi')) {
                $table->text('deskripsi')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        // The nullability change is intentionally preserved to avoid failing
        // rollback when existing descriptions contain null values.
    }
};