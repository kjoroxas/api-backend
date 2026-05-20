<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {    
                // 1. Primary Key
                $table->uuid('id')->primary();

                // 2. The human-readable ID (Define as unique integer first)
                $table->unsignedBigInteger('user_id')->unique(); // Start from 1000

                // 3. Other columns in desired order (NO ->after() here)
                $table->string('first_name')->nullable();
                $table->string('last_name');
                $table->string('email')->unique();
                $table->string('password');
                $table->timestamp('email_verified_at')->nullable();
                $table->boolean('active')->default(false);
                $table->integer('user_group_id');
                $table->datetime('date_created');
                $table->datetime('date_modified')->nullable();
                
                // Note: accessfailedcount cannot be auto_increment if userId is.
                $table->unsignedInteger('access_failed_count')->default(0); 
                
                $table->boolean('locked')->default(false);
                $table->string('locked_by')->nullable();
                $table->string('locked_modified_by')->nullable();
                $table->rememberToken();
                $table->timestamps();
            //
        });

         // STEP 2: Turn on Auto-Increment for the column
        // We use MODIFY because the column already exists
        DB::statement("ALTER TABLE users MODIFY user_id BIGINT UNSIGNED AUTO_INCREMENT");

        // STEP 3: Set your specific starting number
        DB::statement("ALTER TABLE users AUTO_INCREMENT = 1000");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
