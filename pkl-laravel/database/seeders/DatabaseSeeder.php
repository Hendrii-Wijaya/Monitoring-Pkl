<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat Guru
        User::create([
            'name' => 'Bapak Guru',
            'username' => 'guru',
            'password' => Hash::make('123456'),
            'role' => 'guru',
        ]);

        // 2. Buat Siswa
        $siswaData = [
            ['name' => 'Rianti', 'username' => 'rianti', 'jurusan' => 'TKJ', 'company' => 'Tempat Magang Rianti', 'address' => 'Gg. Sakura No.12, Bancang, Kec. Merakurak, Tuban'],
            ['name' => 'Azuan', 'username' => 'azuan', 'jurusan' => 'TKJ', 'company' => 'Tempat Magang Azuan', 'address' => 'Jl. Raya Tuban-Semarang Km18, Temaji, Kec. Jenu, Tuban'],
            ['name' => 'Wahyu', 'username' => 'wahyu', 'jurusan' => 'TKJ', 'company' => 'Tempat Magang Wahyu', 'address' => 'Jl. Soekarno Hatta No.88, Kec. Jenu, Tuban'],
            ['name' => 'Difki', 'username' => 'difki', 'jurusan' => 'TKJ', 'company' => 'Tempat Magang Difki', 'address' => 'Jl. Raya Tuban-Semarang Km18, Temaji, Kec. Jenu, Tuban'],
            ['name' => 'Firras', 'username' => 'firras', 'jurusan' => 'TKJ', 'company' => 'Tempat Magang Firras', 'address' => 'Jl. Kartini No.2, Kutorejo, Kec. Tuban, Tuban'],
            ['name' => 'Rayhan', 'username' => 'rayhan', 'jurusan' => 'TKJ', 'company' => 'Tempat Magang Rayhan', 'address' => 'Jl. Kartini No.2, Kutorejo, Kec. Tuban, Tuban'],
        ];

        foreach ($siswaData as $s) {
            $user = User::create([
                'name' => $s['name'],
                'username' => $s['username'],
                'password' => Hash::make('123456'),
                'role' => 'siswa',
                'jurusan' => $s['jurusan'],
            ]);

            DB::table('internships')->insert([
                'user_id' => $user->id,
                'company_name' => $s['company'],
                'address' => $s['address'],
                'status' => 'approved',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
