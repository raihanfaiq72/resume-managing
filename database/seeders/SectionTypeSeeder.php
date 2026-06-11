<?php

namespace Database\Seeders;

use App\Models\SectionTypes;
use Illuminate\Database\Seeder;

class SectionTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'Summary', 'slug' => 'summary', 'sort_order' => 1],
            ['name' => 'Education', 'slug' => 'education', 'sort_order' => 2],
            ['name' => 'Experience', 'slug' => 'experience', 'sort_order' => 3],
            ['name' => 'Organization', 'slug' => 'organization', 'sort_order' => 4],
            ['name' => 'Project', 'slug' => 'project', 'sort_order' => 5],
            ['name' => 'Achievement', 'slug' => 'achievement', 'sort_order' => 6],
            ['name' => 'Certification', 'slug' => 'certification', 'sort_order' => 7],
            ['name' => 'Skill', 'slug' => 'skill', 'sort_order' => 8],
        ];

        foreach ($types as $type) {
            SectionTypes::create($type);
        }
    }
}
