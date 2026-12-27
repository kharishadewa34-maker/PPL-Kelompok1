<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('complaints', function (Blueprint $table): void {
            $table->foreignId('room_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('facility_id')->nullable()->constrained()->restrictOnDelete();
        });
        Schema::create('complaint_followups', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('complaint_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('note');
            $table->timestamp('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaint_followups');
        Schema::table('complaints', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('room_id');
            $table->dropConstrainedForeignId('facility_id');
        });
    }
};
