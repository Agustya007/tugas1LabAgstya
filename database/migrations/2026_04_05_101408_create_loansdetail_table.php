<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loansdetail', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('loan_id');
            $table->unsignedBigInteger('book_id');

            $table->foreign('loan_id')
                  ->references('id')
                  ->on('loans')
                  ->cascadeOnDelete();

            $table->foreign('book_id')
                  ->references('id')
                  ->on('books')
                  ->cascadeOnDelete();

            $table->boolean('is_return')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loansdetail');
    }
};