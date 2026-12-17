<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TinhTrang;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Tình trạng đơn hàng mặc định (id = 1: Đơn hàng mới) dùng khi đặt hàng (P07)
        foreach (['Đơn hàng mới', 'Đang giao hàng', 'Đã giao hàng', 'Đã hủy'] as $ten) {
            if (!TinhTrang::where('tinhtrang', $ten)->exists()) {
                $orm = new TinhTrang();
                $orm->tinhtrang = $ten;
                $orm->save();
            }
        }

        User::factory()->create([
            'name' => 'Trần Vũ Duy - DTH235633',
            'email' => 'test@example.com',
        ]);
    }
}
