<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table): void {
            $table->text('review_note')->nullable();
        });

        Schema::table('payment_status_histories', function (Blueprint $table): void {
            $table->text('review_note')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('payment_status_histories', function (Blueprint $table): void {
            $table->dropColumn('review_note');
        });

        Schema::table('payments', function (Blueprint $table): void {
            $table->dropColumn('review_note');
        });
    }
};
