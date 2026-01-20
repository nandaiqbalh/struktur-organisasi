<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $roles = [
            [
                'name' => 'Administrator',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'User',
                'created_at' => $now,
                'updated_at' => $now,
            ]
        ];

        DB::table('roles')->insert($roles);
    }
}
