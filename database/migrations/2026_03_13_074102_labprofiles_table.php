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
        Schema::create('lab_profiles', function (Blueprint $table) {
            $table->id();            
            $table->string('courseName', 150);
            $table->longText("description");
            $table->string("courseImage", 220)->nullable();
            $table->integer("virtualEnvironmentID");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lab_profiles');
    }
};
