<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('network'); // mtn, telecel, airtel-bigtime, airtel-ishare
            $table->string('size'); // e.g., "1 GB"
            $table->string('volume'); 
            $table->decimal('price', 10, 2);
            $table->string('recipient_number');
            $table->enum('status', ['pending', 'processing', 'completed', 'failed', 'cancelled'])->default('pending');
            $table->string('transaction_id')->unique()->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            
            $table->index(['user_id', 'status']);
            $table->index('recipient_number');
        });
    }

    public function down()
    {
        Schema::dropIfExists('orders');
    }
};