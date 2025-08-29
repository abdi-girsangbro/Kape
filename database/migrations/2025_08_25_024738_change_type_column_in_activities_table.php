<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            // Ubah tipe kolom 'type' menjadi string (VARCHAR)
            $table->string('type')->change();
        });
    }

    public function down(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            // Opsional: Kode untuk mengembalikan jika diperlukan
            // Anda mungkin perlu menyesuaikan ini jika tipe aslinya adalah ENUM
            $table->string('type')->change(); 
        });
    }
};