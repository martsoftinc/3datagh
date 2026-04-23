<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('network'); // mtn, telecel, airtel-bigtime, airtel-ishare
            $table->string('size'); // e.g., "1 GB"
            $table->decimal('price', 10, 2);
            $table->string('recipient_number');
            $table->integer('quantity')->default(1);
            $table->timestamps();
            
            $table->unique(['user_id', 'network', 'size', 'recipient_number']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('carts');
    }
};