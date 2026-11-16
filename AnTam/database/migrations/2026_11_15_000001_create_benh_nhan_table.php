<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('benh_nhan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ma_tai_khoan')
                ->unique()
                ->constrained('tai_khoan')
                ->cascadeOnDelete();
            $table->string('ho_ten', 100);
            $table->date('ngay_sinh');
            $table->enum('gioi_tinh', ['Nam', 'Nữ', 'Khác']);
            $table->string('so_dien_thoai', 15);
            $table->string('dia_chi', 255)->nullable();
            $table->timestamps();

            $table->index('so_dien_thoai');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('benh_nhan');
    }
};
