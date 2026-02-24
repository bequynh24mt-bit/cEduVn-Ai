<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UserCreatedAtSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = DB::table('users')->get();
        foreach ($users as $user) {
            // Random date within last 6 months
            $daysAgo = rand(0, 180);
            $createdAt = Carbon::now()->subDays($daysAgo);

            DB::table('users')
                ->where('id', $user->id)
                ->update(['created_at' => $createdAt, 'updated_at' => $createdAt]);
        }
    }
}
