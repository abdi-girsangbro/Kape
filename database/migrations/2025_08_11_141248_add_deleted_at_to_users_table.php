<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    // di dalam file migrasi add_deleted_at_to_users_table.php

    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->softDeletes(); // Cukup tambahkan baris ini
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
