<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class CreatorSeeder extends Seeder
{
    /**
     * ini Akun creator TIDAK bisa dibuat lewat register (role default = user),
     * jadi dibuat lewat seeder.
     */
    public function run(): void
    {
        $creator = User::firstOrNew(['email' => 'creator@flipplay.test']);
        $creator->name = 'Creator FlipPlay';
        $creator->password = 'creator123'; // di-hash otomatis oleh cast 'hashed'
        $creator->role = User::ROLE_CREATOR; // di-set langsung, bukan lewat mass assignment
        $creator->save();
    }
}
