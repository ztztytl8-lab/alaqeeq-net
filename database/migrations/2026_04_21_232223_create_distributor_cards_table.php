<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('distributor_cards', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('distributor_id');
            $table->unsignedBigInteger('card_type_id');
            $table->integer('stock')->default(0);
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('distributor_id')->references('id')->on('distributors')->onDelete('cascade');
            $table->foreign('card_type_id')->references('id')->on('card_types')->onDelete('cascade');
            
            // Unique constraint
            $table->unique(['distributor_id', 'card_type_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('distributor_cards');
    }
};