<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Temporarily disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Drop the table and recreate with correct structure
        Schema::dropIfExists('data_packages');

        Schema::create('data_packages', function (Blueprint $table) {
            // Primary key
            $table->id();
            
            // Package identification (4 networks as specified)
            $table->enum('network', ['mtn', 'telecel', 'airteltigo']);
            
            
            // Package details
            $table->string('size', 50);
            $table->decimal('price', 10, 2);
            $table->string('volume', 50);
            
            // Status and ordering
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            
            // Additional info
            $table->text('description')->nullable();
            
            // Timestamps
            $table->timestamps();
            
            // Soft deletes
            $table->softDeletes();
            
            // Indexes for performance
            $table->index('network');
            $table->index('is_active');
            $table->index('sort_order');
            $table->index(['network', 'is_active']);
            $table->index('deleted_at');
        });

        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    public function down()
    {
        Schema::dropIfExists('data_packages');
    }
};