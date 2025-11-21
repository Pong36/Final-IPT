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
    Schema::create('instructors', function (Blueprint $table) {
        $table->id();
        $table->string('name');                // 1
        $table->string('email')->unique();     // 2
        $table->string('phone')->nullable();   // 3
        $table->text('bio')->nullable();       // 4
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('instructors');
    }
};
