<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'rina@laporin.id'],
            [
                'name' => 'Rina Putri',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ],
        );

        $budi = User::updateOrCreate(
            ['email' => 'budi@laporin.id'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => 'pelapor',
                'email_verified_at' => now(),
            ],
        );

        $sari = User::updateOrCreate(
            ['email' => 'sari@laporin.id'],
            [
                'name' => 'Sari Dewi',
                'password' => Hash::make('password'),
                'role' => 'pelapor',
                'email_verified_at' => now(),
            ],
        );

        $departments = collect([
            [
                'name' => 'IT Support',
                'description' => 'Penanganan perangkat, jaringan, akun kantor, dan aplikasi internal.',
                'pic_name' => 'Dimas Pratama',
            ],
            [
                'name' => 'Fasilitas Gedung',
                'description' => 'Kebersihan, listrik, ruang kerja, dan perbaikan sarana gedung.',
                'pic_name' => 'Yanti Lestari',
            ],
            [
                'name' => 'SDM',
                'description' => 'Administrasi kepegawaian, cuti, absensi, dan pengembangan karyawan.',
                'pic_name' => 'Bayu Saputra',
            ],
            [
                'name' => 'Keuangan',
                'description' => 'Reimbursement, penggajian, dan pertanyaan seputar anggaran.',
                'pic_name' => 'Sari Wulandari',
            ],
        ])->mapWithKeys(function (array $department) {
            $model = Department::updateOrCreate(
                ['name' => $department['name']],
                $department,
            );

            return [$department['name'] => $model];
        });

        Ticket::query()->delete();

        $tickets = [
            [
                'department' => 'IT Support',
                'user' => $budi,
                'title' => 'Wi-Fi lantai 3 sering putus',
                'detail' => 'Sejak kemarin Wi-Fi di lantai 3 sering terputus saat dipakai meeting. Mohon dicek koneksi dan access point-nya.',
                'priority' => 'tinggi',
                'status' => 'baru',
                'created_at' => now()->subMinutes(35),
            ],
            [
                'department' => 'IT Support',
                'user' => $sari,
                'title' => 'Tidak bisa login email kantor',
                'detail' => 'Saat login email kantor muncul pesan password salah, padahal password tidak diubah. Mohon bantuan reset.',
                'priority' => 'sedang',
                'status' => 'diproses',
                'created_at' => now()->subDay()->setTime(9, 20),
            ],
            [
                'department' => 'IT Support',
                'user' => $budi,
                'title' => 'Printer ruang rapat macet',
                'detail' => 'Printer di ruang rapat lantai 2 macet dan ada kertas tersangkut. Sudah dicoba matikan nyalakan tetapi belum berhasil.',
                'priority' => 'sedang',
                'status' => 'selesai',
                'created_at' => now()->subDays(3)->setTime(14, 5),
            ],
            [
                'department' => 'Fasilitas Gedung',
                'user' => $sari,
                'title' => 'AC ruang meeting tidak dingin',
                'detail' => 'AC ruang meeting utama hanya mengeluarkan angin biasa sejak pagi. Ruangan terasa panas untuk meeting siang ini.',
                'priority' => 'tinggi',
                'status' => 'baru',
                'created_at' => now()->subHours(2),
            ],
            [
                'department' => 'Fasilitas Gedung',
                'user' => $budi,
                'title' => 'Lampu koridor lantai 2 mati',
                'detail' => 'Ada tiga lampu koridor lantai 2 yang mati sehingga area menuju ruang kerja gelap saat sore.',
                'priority' => 'rendah',
                'status' => 'diproses',
                'created_at' => now()->subDays(2)->setTime(16, 40),
            ],
            [
                'department' => 'SDM',
                'user' => $sari,
                'title' => 'Cuti tahunan belum disetujui',
                'detail' => 'Pengajuan cuti tahunan saya untuk pekan depan masih berstatus menunggu. Mohon dibantu dicek ke atasan terkait.',
                'priority' => 'sedang',
                'status' => 'baru',
                'created_at' => now()->subHours(3),
            ],
            [
                'department' => 'SDM',
                'user' => $budi,
                'title' => 'Kartu absen tidak terbaca',
                'detail' => 'Kartu absen tidak terbaca di mesin lantai 1 dan lantai 2 sejak Senin. Saya sudah mencoba membersihkan kartu.',
                'priority' => 'rendah',
                'status' => 'selesai',
                'created_at' => now()->subDays(5)->setTime(8, 10),
            ],
            [
                'department' => 'Keuangan',
                'user' => $sari,
                'title' => 'Reimbursement bulan lalu belum masuk',
                'detail' => 'Pengajuan reimbursement perjalanan dinas bulan lalu sudah disetujui atasan, tetapi dana belum masuk ke rekening.',
                'priority' => 'sedang',
                'status' => 'diproses',
                'created_at' => now()->subDay()->setTime(13, 45),
            ],
            [
                'department' => 'Keuangan',
                'user' => $budi,
                'title' => 'Slip gaji salah potongan',
                'detail' => 'Pada slip gaji bulan ini ada potongan yang tidak saya kenali. Mohon dijelaskan rincian dan dilakukan pengecekan.',
                'priority' => 'tinggi',
                'status' => 'baru',
                'created_at' => now()->subHours(5),
            ],
            [
                'department' => 'IT Support',
                'user' => $sari,
                'title' => 'Laptop lemot setelah update',
                'detail' => 'Laptop kantor terasa sangat lambat setelah update sistem kemarin. Mohon dibantu pengecekan performa dan ruang penyimpanan.',
                'priority' => 'rendah',
                'status' => 'baru',
                'created_at' => now()->subDays(4)->setTime(10, 30),
            ],
        ];

        foreach ($tickets as $data) {
            $ticket = Ticket::create([
                'department_id' => $departments[$data['department']]->id,
                'user_id' => $data['user']->id,
                'title' => $data['title'],
                'detail' => $data['detail'],
                'priority' => $data['priority'],
                'status' => $data['status'],
            ]);

            $ticket->forceFill([
                'created_at' => $data['created_at'],
                'updated_at' => $data['created_at'],
            ])->saveQuietly();
        }
    }
}
