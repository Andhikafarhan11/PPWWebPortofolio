<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            ['name' => 'Laravel', 'category' => 'Backend', 'level' => 90],
            ['name' => 'PHP', 'category' => 'Backend', 'level' => 88],
            ['name' => 'MySQL', 'category' => 'Database', 'level' => 85],
            ['name' => 'Bootstrap 5', 'category' => 'Frontend', 'level' => 88],
            ['name' => 'JavaScript', 'category' => 'Frontend', 'level' => 80],
            ['name' => 'Git & GitHub', 'category' => 'Tools', 'level' => 85],
        ];

        foreach ($skills as $skill) {
            Skill::updateOrCreate(
                ['name' => $skill['name']],
                [
                    'category' => $skill['category'],
                    'level'    => $skill['level'],
                ]
            );
        }

        Cache::forget('portfolio.skills');
    }
}
