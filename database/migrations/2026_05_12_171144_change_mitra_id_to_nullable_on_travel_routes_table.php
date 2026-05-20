<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    Schema::table('travel_routes', function (Blueprint $table) {
        $table->unsignedBigInteger('mitra_id')->nullable()->change();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('nullable_on_travel_routes', function (Blueprint $table) {
            //
        });
    }
};
