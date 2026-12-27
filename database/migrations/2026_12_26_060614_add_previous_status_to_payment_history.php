<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payment_status_histories', function (Blueprint $table): void {
            $table->string('status_before')->nullable();
            $table->string('status_after')->nullable()->change();
        });

        DB::table('payment_status_histories')->where('status_after', 'terverifikasi')
            ->update(['status_before' => 'diajukan']);
        DB::table('payment_status_histories')->where('status_after', 'diajukan')->whereNotNull('review_note')
            ->update(['status_after' => null]);
    }

    public function down(): void
    {
        DB::table('payment_status_histories')->whereNull('status_after')->update(['status_after' => 'diajukan']);

        Schema::table('payment_status_histories', function (Blueprint $table): void {
            $table->dropColumn('status_before');
            $table->string('status_after')->nullable(false)->change();
        });
    }
};
