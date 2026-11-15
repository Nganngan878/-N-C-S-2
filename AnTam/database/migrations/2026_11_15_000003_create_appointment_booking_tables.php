<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('khung_gio_kham', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ma_bac_si')
                ->constrained('bac_si')
                ->cascadeOnDelete();
            $table->date('ngay_kham');
            $table->time('gio_bat_dau');
            $table->time('gio_ket_thuc');
            $table->boolean('trang_thai')->default(true);
            $table->timestamps();

            $table->unique(['ma_bac_si', 'ngay_kham', 'gio_bat_dau']);
            $table->index(['ngay_kham', 'trang_thai']);
        });

        Schema::create('lich_hen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ma_benh_nhan')
                ->constrained('benh_nhan')
                ->cascadeOnDelete();
            $table->foreignId('ma_bac_si')
                ->constrained('bac_si')
                ->restrictOnDelete();
            $table->foreignId('ma_khung_gio')
                ->unique()
                ->constrained('khung_gio_kham')
                ->restrictOnDelete();
            $table->date('ngay_kham');
            $table->time('gio_kham');
            $table->text('ly_do_kham');
            $table->enum('trang_thai', ['CHO_DUYET', 'DA_DUYET', 'DA_DEN_KHAM', 'HOAN_THANH', 'TU_CHOI', 'DA_HUY'])
                ->default('CHO_DUYET');
            $table->text('ghi_chu_nhan_vien')->nullable();
            $table->timestamps();

            $table->index(['ma_benh_nhan', 'trang_thai']);
            $table->index(['ngay_kham', 'gio_kham']);
        });

        Schema::create('phieu_dat_lich', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ma_lich_hen')
                ->unique()
                ->constrained('lich_hen')
                ->cascadeOnDelete();
            $table->string('ma_phieu', 30)->unique();
            $table->dateTime('ngay_dat');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('phieu_dat_lich');
        Schema::dropIfExists('lich_hen');
        Schema::dropIfExists('khung_gio_kham');
    }
};
