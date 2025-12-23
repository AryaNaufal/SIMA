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
        Schema::create('loan_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('actor_id')->nullable()->references('id')->on('users')->nullOnDelete();

            $table->string('action'); // REQUESTED/APPROVED/REJECTED/BORROWED/RETURNED/CANCELED
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['loan_id', 'action']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loan_logs');
    }
};
