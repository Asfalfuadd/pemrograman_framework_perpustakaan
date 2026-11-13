<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LibraryDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name'        => 'Petugas Admin',
            'email'       => 'admin@perpus.local',
            'password'    => Hash::make('password123'),
            'role'        => 'admin',
            'member_code' => 'ADM-001',
        ]);

        User::create([
            'name'        => 'Siswa Percobaan',
            'email'       => 'member@perpus.local',
            'password'    => Hash::make('password123'),
            'role'        => 'member',
            'member_code' => 'MBR-2026-001',
        ]);

        $category = Category::create([
            'name' => 'Teknologi Informasi',
            'slug' => 'teknologi-informasi',
        ]);

        Book::create([
            'category_id' => $category->id,
            'title'       => 'Dasar Pemrograman Web Modern',
            'author'      => 'Ahmad Wijaya',
            'publisher'   => 'Informatika Press',
            'year'        => 2024,
            'isbn'        => '978-602-001-1',
            'stock'       => 2,
            'description' => 'Panduan lengkap membuat web dinamis.',
        ]);
    }
}

