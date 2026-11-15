<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tai_khoan', function (Blueprint $table) {
            $table->id();
            $table->string('ten_dang_nhap', 50)->unique();
            $table->string('mat_khau');
            $table->string('email')->nullable()->unique();
            $table->enum('vai_tro', ['BENH_NHAN', 'NHAN_VIEN'])->default('BENH_NHAN');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tai_khoan');
    }
};
