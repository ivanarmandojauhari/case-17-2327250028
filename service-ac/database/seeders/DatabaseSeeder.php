<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@serviceac.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'phone' => '081234567890',
                'address' => 'Kantor Pusat Service AC, Palembang',
                'status' => User::STATUS_APPROVED,
            ]
        );

        User::updateOrCreate(
            ['email' => 'customer@serviceac.test'],
            [
                'name' => 'Budi Pelanggan',
                'password' => Hash::make('password'),
                'role' => User::ROLE_CUSTOMER,
                'phone' => '082111222333',
                'address' => 'Jl. Merdeka No. 10, Palembang',
                'status' => User::STATUS_APPROVED,
            ]
        );

        Announcement::updateOrCreate(
            ['title' => 'Promo Service AC Akhir Tahun'],
            [
                'content' => 'Dapatkan diskon 20% untuk layanan cuci AC selama bulan Desember. Pesan sekarang melalui aplikasi dan nikmati layanan teknisi profesional kami di rumah Anda.',
                'image' => null,
                'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                'is_published' => true,
                'created_by' => $admin->id,
            ]
        );

        Announcement::updateOrCreate(
            ['title' => 'Jam Operasional Layanan'],
            [
                'content' => 'Layanan service AC kami beroperasi setiap hari dari pukul 08.00 - 20.00 WIB. Untuk kondisi darurat silakan hubungi hotline 24 jam di nomor yang tertera di halaman kontak.',
                'image' => null,
                'is_published' => true,
                'created_by' => $admin->id,
            ]
        );
    }
}
