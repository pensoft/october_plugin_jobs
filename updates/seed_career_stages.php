<?php namespace Pensoft\Jobs\Updates;

use October\Rain\Database\Updates\Seeder;
use Pensoft\Jobs\Models\CareerStage;

class SeedCareerStages extends Seeder
{
    public function run()
    {
        $rows = [
            'Bachelor’s',
            'Master’s',
            'PhD',
            'Post-Doc',
            'Associate Prof.',
            'Prof.',
            'Expert / specialist',
            'ECR / Early career researcher',
        ];
        foreach ($rows as $i => $title) {
            CareerStage::updateOrCreate(
                ['title' => $title],
                ['sort_order' => $i + 1, 'is_active' => 1]
            );
        }
    }
}
