<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lich_hen', function (Blueprint $table) {
            $table->foreignId('ma_khung_gio')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (DB::table('lich_hen')->whereNull('ma_khung_gio')->exists()) {
            throw new RuntimeException('Không thể khôi phục ma_khung_gio bắt buộc khi lịch hẹn đã hủy còn dữ liệu.');
        }

        Schema::table('lich_hen', function (Blueprint $table) {
            $table->foreignId('ma_khung_gio')->nullable(false)->change();
        });
    }
};
