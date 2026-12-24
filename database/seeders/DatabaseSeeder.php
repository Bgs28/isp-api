<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Package;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@isp.local'],
            [
                'name' => 'Admin Utama',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'phone' => '081200000001',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'kasir@isp.local'],
            [
                'name' => 'Kasir Tagihan',
                'password' => Hash::make('password123'),
                'role' => 'kasir',
                'phone' => '081200000002',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'teknisi@isp.local'],
            [
                'name' => 'Teknisi Lapangan',
                'password' => Hash::make('password123'),
                'role' => 'teknisi',
                'phone' => '081200000003',
                'is_active' => true,
            ]
        );

        $packages = [
            ['code' => 'PKG-20', 'name' => 'Paket Home 20 Mbps', 'speed_mbps' => 20, 'price' => 150000, 'description' => 'Cocok untuk 1-3 perangkat'],
            ['code' => 'PKG-30', 'name' => 'Paket Home 30 Mbps', 'speed_mbps' => 30, 'price' => 200000, 'description' => 'Cocok untuk keluarga & WFH'],
            ['code' => 'PKG-50', 'name' => 'Paket Pro 50 Mbps', 'speed_mbps' => 50, 'price' => 300000, 'description' => 'Cocok untuk streaming 4K & gaming'],
        ];

        foreach ($packages as $pkg) {
            Package::firstOrCreate(['code' => $pkg['code']], $pkg + ['is_active' => true]);
        }

        $areas = [
            ['code' => 'WIL-01', 'name' => 'Wilayah Utara', 'description' => 'Cakupan sektor utara'],
            ['code' => 'WIL-02', 'name' => 'Wilayah Tengah', 'description' => 'Cakupan pusat kota'],
            ['code' => 'WIL-03', 'name' => 'Wilayah Selatan', 'description' => 'Cakupan sektor selatan'],
        ];

        foreach ($areas as $area) {
            Area::firstOrCreate(['code' => $area['code']], $area + ['is_active' => true]);
        }
    }
}
