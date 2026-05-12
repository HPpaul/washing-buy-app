<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['UserName' => 'admin'],
            ['Password' => Hash::make('password123')]
        );

        foreach ([
            ['Package_name' => 'Basic', 'fee_charged' => 2000],
            ['Package_name' => 'Special', 'fee_charged' => 3500],
            ['Package_name' => 'VIP', 'fee_charged' => 9000],
        ] as $package) {
            Package::query()->updateOrCreate(
                ['Package_name' => $package['Package_name']],
                ['fee_charged' => $package['fee_charged']]
            );
        }
    }
}
