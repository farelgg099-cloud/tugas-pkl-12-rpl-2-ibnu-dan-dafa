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
    Schema::table('products', function (Blueprint $table) {
        $table->decimal('purchase_price', 10, 2)->after('unit_price')->nullable();
        $table->decimal('selling_price', 10, 2)->after('purchase_price')->nullable();
    });
}

public function down(): void
{
    Schema::table('products', function (Blueprint $table) {
        $table->dropColumn(['purchase_price', 'selling_price']);
    });
}

};
