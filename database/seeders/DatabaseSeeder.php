<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kegiatan;
use App\Models\Pendaftaran;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions
        $permissions = [
            'manage users',
            'approve events',
            'create events',
            'manage attendance',
            'register events',
            'download certificate',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create Roles and Assign Permissions
        $adminRole = Role::create(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());

        $panitiaRole = Role::create(['name' => 'panitia']);
        $panitiaRole->givePermissionTo([
            'create events',
            'manage attendance',
        ]);

        $mahasiswaRole = Role::create(['name' => 'mahasiswa']);
        $mahasiswaRole->givePermissionTo([
            'register events',
            'download certificate',
        ]);

        // Create Users
        $admin = User::create([
            'name' => 'Administrator SIKampus',
            'email' => 'admin@sikampus.com',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole($adminRole);

        $panitia = User::create([
            'name' => 'Panitia Kegiatan HMTI',
            'email' => 'panitia@sikampus.com',
            'password' => bcrypt('password'),
        ]);
        $panitia->assignRole($panitiaRole);

        $mahasiswa = User::create([
            'name' => 'Budi Santoso',
            'email' => 'mahasiswa@sikampus.com',
            'password' => bcrypt('password'),
        ]);
        $mahasiswa->assignRole($mahasiswaRole);

        // Additional dummy mahasiswa for testing CRUD / stats
        $m2 = User::create([
            'name' => 'Siti Aminah',
            'email' => 'siti@sikampus.com',
            'password' => bcrypt('password'),
        ]);
        $m2->assignRole($mahasiswaRole);

        $m3 = User::create([
            'name' => 'Rian Hidayat',
            'email' => 'rian@sikampus.com',
            'password' => bcrypt('password'),
        ]);
        $m3->assignRole($mahasiswaRole);

        // Create dummy events
        $event1 = Kegiatan::create([
            'nama_kegiatan' => 'Seminar Nasional: Masa Depan AI di Indonesia',
            'deskripsi' => 'Seminar nasional yang membahas perkembangan Artificial Intelligence (AI) terkini dan bagaimana dampaknya terhadap industri teknologi serta dunia pendidikan di Indonesia.',
            'tanggal' => Carbon::tomorrow()->toDateString(),
            'waktu' => '09:00:00',
            'tempat' => 'Aula Utama Gedung C, Kampus A',
            'kuota' => 100,
            'status' => 'approved',
            'panitia_id' => $panitia->id,
        ]);

        $event2 = Kegiatan::create([
            'nama_kegiatan' => 'Workshop: UI/UX Modern dengan Figma & Bootstrap 5',
            'deskripsi' => 'Pelatihan intensif selama 3 jam merancang antarmuka pengguna yang bersih, responsif, dan ramah pengguna menggunakan kombinasi Figma dan styling Bootstrap 5.',
            'tanggal' => Carbon::now()->addDays(5)->toDateString(),
            'waktu' => '13:00:00',
            'tempat' => 'Laboratorium Rekayasa Perangkat Lunak',
            'kuota' => 30,
            'status' => 'approved',
            'panitia_id' => $panitia->id,
        ]);

        $event3 = Kegiatan::create([
            'nama_kegiatan' => 'Hackathon SIKampus 2026',
            'deskripsi' => 'Kompetisi coding 24 jam untuk menciptakan solusi teknologi inovatif dalam mengatasi permasalahan administrasi dan akademik di lingkungan kampus.',
            'tanggal' => Carbon::now()->addDays(14)->toDateString(),
            'waktu' => '08:00:00',
            'tempat' => 'Gedung Inkubator Bisnis Lt. 3',
            'kuota' => 50,
            'status' => 'pending', // Pending approval by Admin
            'panitia_id' => $panitia->id,
        ]);

        $event4 = Kegiatan::create([
            'nama_kegiatan' => 'Talkshow: Membangun Karir Developer dari Bangku Kuliah',
            'deskripsi' => 'Bincang santai bersama alumni yang kini berkarir sebagai Software Engineer di berbagai tech startup terkemuka, berbagi tips, trik, dan persiapan portofolio sejak mahasiswa.',
            'tanggal' => Carbon::yesterday()->toDateString(),
            'waktu' => '10:00:00',
            'tempat' => 'Ruang Teater Lt. 4, Perpustakaan Pusat',
            'kuota' => 120,
            'status' => 'approved',
            'panitia_id' => $panitia->id,
        ]);

        // Create registrations
        // 1. Mahasiswa registers for upcoming Seminar
        Pendaftaran::create([
            'kegiatan_id' => $event1->id,
            'mahasiswa_id' => $mahasiswa->id,
            'status_kehadiran' => 'absent',
            'ticket_code' => 'TKT-' . Str::upper(Str::random(8)),
        ]);
        
        // 2. Mahasiswa registers for past event (already attended, present, can download cert)
        Pendaftaran::create([
            'kegiatan_id' => $event4->id,
            'mahasiswa_id' => $mahasiswa->id,
            'status_kehadiran' => 'present',
            'waktu_presensi' => Carbon::yesterday()->addMinutes(15),
            'ticket_code' => 'TKT-' . Str::upper(Str::random(8)),
        ]);

        // 3. Siti registers for past event (absent, did not attend)
        Pendaftaran::create([
            'kegiatan_id' => $event4->id,
            'mahasiswa_id' => $m2->id,
            'status_kehadiran' => 'absent',
            'ticket_code' => 'TKT-' . Str::upper(Str::random(8)),
        ]);

        // 4. Rian registers for past event (present)
        Pendaftaran::create([
            'kegiatan_id' => $event4->id,
            'mahasiswa_id' => $m3->id,
            'status_kehadiran' => 'present',
            'waktu_presensi' => Carbon::yesterday()->addMinutes(20),
            'ticket_code' => 'TKT-' . Str::upper(Str::random(8)),
        ]);
    }
}
