<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chuyen_khoa', function (Blueprint $table) {
            $table->id();
            $table->string('ten_chuyen_khoa', 100)->unique();
            $table->text('mo_ta')->nullable();
            $table->string('icon', 50)->nullable();
            $table->timestamps();
        });

        Schema::create('bac_si', function (Blueprint $table) {
            $table->id();
            $table->string('ho_ten', 100);
            $table->foreignId('ma_chuyen_khoa')
                ->constrained('chuyen_khoa')
                ->restrictOnDelete();
            $table->string('hoc_vi', 50);
            $table->unsignedSmallInteger('kinh_nghiem_nam')->default(0);
            $table->text('gioi_thieu')->nullable();
            $table->string('anh_dai_dien', 255)->nullable();
            $table->timestamps();

            $table->index('ho_ten');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bac_si');
        Schema::dropIfExists('chuyen_khoa');
    }
};
