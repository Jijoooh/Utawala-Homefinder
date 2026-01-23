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
        Schema::table('properties', function (Blueprint $table) {
            $table->enum('advertising_type', ['none', 'image', 'video'])->default('none')->after('status');
            $table->boolean('advertising_paid')->default(false)->after('advertising_type');
            $table->boolean('transaction_fee_paid')->default(false)->after('advertising_paid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn(['advertising_type', 'advertising_paid', 'transaction_fee_paid']);
        });
    }
};
