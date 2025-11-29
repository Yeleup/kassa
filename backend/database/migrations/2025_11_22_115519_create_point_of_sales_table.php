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
        Schema::create('point_of_sales', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(\App\Models\Team::class);
            $table->string('name');
            $table->string('address')->nullable();
            $table->timestamps();
        });

        Schema::create('point_of_sale_user', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(\App\Models\User::class);
            $table->foreignIdFor(\App\Models\PointOfSale::class);
            $table->timestamps();
        });

        // current_point_of_sale_id
        Schema::table('users', function (Blueprint $table) {
            $table->foreignIdFor(\App\Models\PointOfSale::class, 'current_point_of_sale_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropColumns('users', 'current_point_of_sale_id');
        Schema::dropIfExists('point_of_sale_user');
        Schema::dropIfExists('point_of_sales');
    }
};
