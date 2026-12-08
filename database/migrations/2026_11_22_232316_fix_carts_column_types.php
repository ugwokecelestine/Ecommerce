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
        Schema::table('carts', function (Blueprint $table) {
        $table->unsignedInteger('quantity')->default(1)->change();
        $table->decimal('price', 12, 2)->default(0)->change();
        $table->unsignedBigInteger('user_id')->nullable()->change();
        $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table) {
        $table->dropIndex(['user_id']);
        $table->string('quantity')->nullable()->change();
        $table->string('price')->nullable()->change();
        $table->string('user_id')->nullable()->change();
        });
    }
};
