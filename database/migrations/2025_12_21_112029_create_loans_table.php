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
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // peminjam (users)
            $table->foreignId('approved_by')->nullable()->references('id')->on('users')->nullOnDelete();

            $table->dateTime('start_at');
            $table->dateTime('end_at');
            $table->dateTime('borrowed_at')->nullable();  // waktu serah terima
            $table->dateTime('returned_at')->nullable();

            $table->enum('status', ['REQUESTED','APPROVED','REJECTED','BORROWED','RETURNED','CANCELED'])->default('REQUESTED');
            $table->text('purpose')->nullable();
            $table->text('reject_reason')->nullable();
            $table->timestamps();

            $table->index(['asset_id', 'status']);
            $table->index(['user_id', 'status']);
            $table->index(['end_at', 'status']); // monitoring overdue
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
