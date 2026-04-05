<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('returns', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('loan_detail_id');

            $table->foreign('loan_detail_id')
                  ->references('id')
                  ->on('loansdetail') // ✅ SESUAIKAN DENGAN TABEL KAMU
                  ->cascadeOnDelete();

            $table->boolean('charge')->default(false);
            $table->integer('amount')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('returns');
    }
};