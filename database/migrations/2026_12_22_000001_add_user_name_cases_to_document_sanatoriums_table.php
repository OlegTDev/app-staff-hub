<?php

declare(strict_types=1);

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
        Schema::table('document_sanatoriums', function (Blueprint $table) {
            $table->string('user_name_genitive', 100)->nullable()->after('user_name');
            $table->string('user_name_dative', 100)->nullable()->after('user_name_genitive');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('document_sanatoriums', function (Blueprint $table) {
            $table->dropColumn(['user_name_genitive', 'user_name_dative']);
        });
    }
};
