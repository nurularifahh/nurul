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
        Schema::table('produk', function (Blueprint $table){
            $table->text('produk_description_short')->after('quantity')->nullable();
            $table->text('produk_description_long')->after('quantity')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produk', function (Blueprint $table){
            $table->dropColumn('produk_description_short');
            $table->dropColumn('produk_description_long');
        });
    }
};
