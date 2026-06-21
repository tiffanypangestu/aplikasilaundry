<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Customer;
use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Admin
        User::create([
            'name' => 'Admin Laundry',
            'email' => 'admin@laundry.com',
            'phone' => '081234567890',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        // 2. Pegawai
        $employeeUser = User::create([
            'name' => 'Andi Pratama',
            'email' => 'employee@laundry.com',
            'phone' => '081234567891',
            'role' => 'employee',
            'password' => Hash::make('password'),
        ]);

        Employee::create([
            'user_id' => $employeeUser->id,
            'position' => 'Staff',
            'salary' => 3500000.00,
        ]);

        // 3. Customer
        $customerUser = User::create([
            'name' => 'Customer Laundry',
            'email' => 'customer@laundry.com',
            'phone' => '081234567892',
            'role' => 'customer',
            'password' => Hash::make('password'),
        ]);

        Customer::create([
            'user_id' => $customerUser->id,
            'address' => 'Jl. Merdeka No. 123, Jakarta',
        ]);

        // 4. Seed Notifications for employee
        $notifications = [
            [
                'title' => 'Pesanan Baru Masuk',
                'message' => 'Order ORD-0026 atas nama Maya Sari dengan layanan Cuci Kering.',
                'is_read' => false,
                'created_at' => now()->subMinutes(90),
            ],
            [
                'title' => 'Pickup Masuk',
                'message' => 'Order ORD-0023 akan dijemput oleh kurir pada hari ini pukul 11:00.',
                'is_read' => false,
                'created_at' => now()->subMinutes(135),
            ],
            [
                'title' => 'Laundry Diproses',
                'message' => 'Order ORD-0021 telah memasuki tahap Washing (Mencuci).',
                'is_read' => false,
                'created_at' => now()->subMinutes(165),
            ],
            [
                'title' => 'Perubahan Status',
                'message' => 'Order ORD-0020 status berubah menjadi Ironing (Disetrika).',
                'is_read' => false,
                'created_at' => now()->subDay()->setHour(16)->setMinute(20),
            ],
            [
                'title' => 'Laundry Selesai',
                'message' => 'Order ORD-0019 telah selesai dan siap diantar/diambil.',
                'is_read' => true,
                'created_at' => now()->subDay()->setHour(14)->setMinute(10),
            ],
            [
                'title' => 'Pembayaran Dikonfirmasi',
                'message' => 'Pembayaran untuk order ORD-0018 telah dikonfirmasi.',
                'is_read' => true,
                'created_at' => \Carbon\Carbon::create(2024, 5, 19, 20, 5),
            ],
            [
                'title' => 'Perubahan Status',
                'message' => 'Order ORD-0017 status berubah menjadi Finished (Selesai).',
                'is_read' => true,
                'created_at' => now()->subDays(2)->setHour(10)->setMinute(5),
            ],
            [
                'title' => 'Laundry Diproses',
                'message' => 'Order ORD-0016 telah memasuki tahap Ironing (Disetrika).',
                'is_read' => true,
                'created_at' => now()->subDays(2)->setHour(9)->setMinute(15),
            ],
            [
                'title' => 'Pesanan Baru Masuk',
                'message' => 'Order ORD-0015 atas nama Budi Luhur dengan layanan Cuci Lipat.',
                'is_read' => true,
                'created_at' => now()->subDays(3)->setHour(11)->setMinute(30),
            ],
            [
                'title' => 'Pickup Masuk',
                'message' => 'Order ORD-0014 akan dijemput oleh kurir pada hari ini pukul 15:00.',
                'is_read' => true,
                'created_at' => now()->subDays(3)->setHour(14)->setMinute(0),
            ],
            [
                'title' => 'Pembayaran Dikonfirmasi',
                'message' => 'Pembayaran untuk order ORD-0013 telah dikonfirmasi.',
                'is_read' => true,
                'created_at' => now()->subDays(4)->setHour(15)->setMinute(45),
            ],
            [
                'title' => 'Laundry Selesai',
                'message' => 'Order ORD-0012 telah selesai dan siap diantar/diambil.',
                'is_read' => true,
                'created_at' => now()->subDays(4)->setHour(16)->setMinute(20),
            ],
        ];

        foreach ($notifications as $notif) {
            \App\Models\Notification::create(array_merge($notif, ['user_id' => $employeeUser->id]));
        }
    }
}
