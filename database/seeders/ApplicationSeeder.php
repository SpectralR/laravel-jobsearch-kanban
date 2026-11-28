<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use App\Models\Application;
use App\Models\Enums\StatusEnum;
use App\Models\Tag;
use App\Models\User;

class ApplicationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        for ($i = 0; $i < 50; $i++){
            Application::create([
                'enterprise' => 'Enterprise ' . $i,
                'post' => 'dev',
                'status' => StatusEnum::APPLY,
                'salary' => $i,
                'date' => date('Y-m-d H:i:s', time()),
                'user_id' => User::firstWhere('email', 'test1@example.com')->value('id')
            ])->tags()->attach(Tag::all());
        }
    }
}
