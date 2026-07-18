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
        Schema::table('offers', function (Blueprint $table) {
            // Menandai siapa yang mengajukan harga pada baris offer ini,
            // supaya sistem tahu giliran siapa untuk merespons (accept/reject/counter).
            $table->enum('offered_by', ['buyer', 'seller'])->default('buyer')->after('parent_offer_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('offers', function (Blueprint $table) {
            $table->dropColumn('offered_by');
        });
    }
};