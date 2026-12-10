<?php

namespace Database\Seeders;

use App\Models\Todo;
use App\Models\User;
use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TodoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function () {
            $admin = User::where('email', 'admin@example.com')->firstOrFail();
            $user = User::where('email', 'jeno@example.com')->firstOrFail();

            Todo::firstOrCreate([
                'user_id' => $user->id,
                'title' => 'Nagy-Magyarország visszaállítása',
                'description' => 'hosszú terv'
            ]);

            Todo::create([
                'user_id' => $admin->id,
                'title' => 'Backend felállítása',
                'completed' => true
            ]);
        });
    }
}
