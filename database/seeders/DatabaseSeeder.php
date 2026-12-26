<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(SiteContentSeeder::class);

        User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@mahoora.ir')],
            [
                'name' => 'مدیر ماهورا',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'mahoora1405')),
            ],
        );
    }
}
