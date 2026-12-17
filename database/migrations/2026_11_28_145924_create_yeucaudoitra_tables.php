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
        Schema::create('yeucaudoitra', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donhang_id')->constrained('donhang')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            // loai: 'tra' = trả hàng hoàn tiền, 'doi' = đổi sản phẩm khác.
            $table->string('loai', 10);
            $table->text('lydo');
            // trangthai: cho_duyet, da_duyet, tu_choi, hoan_tat, da_huy (khách tự hủy).
            $table->string('trangthai', 20)->default('cho_duyet');
            $table->text('ghichu_admin')->nullable();
            $table->boolean('da_hoan_kho')->default(false);
            $table->timestamps();

            $table->index(['donhang_id', 'trangthai']);
            $table->index(['user_id', 'created_at']);
        });

        Schema::create('yeucaudoitra_chitiet', function (Blueprint $table) {
            $table->id();
            $table->foreignId('yeucaudoitra_id')->constrained('yeucaudoitra')->cascadeOnDelete();
            $table->foreignId('sanpham_id')->nullable()->constrained('sanpham')->nullOnDelete();
            $table->string('tensanpham_snapshot')->nullable();
            $table->unsignedInteger('soluong');
            $table->decimal('dongia', 15, 2)->default(0);
            $table->timestamps();

            $table->index('yeucaudoitra_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('yeucaudoitra_chitiet');
        Schema::dropIfExists('yeucaudoitra');
    }
};
