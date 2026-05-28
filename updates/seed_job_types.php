<?php namespace Pensoft\Jobs\Updates;

use October\Rain\Database\Updates\Seeder;
use Pensoft\Jobs\Models\JobType;

class SeedJobTypes extends Seeder
{
    public function run()
    {
        $rows = ['Job positions', 'Secondments'];
        foreach ($rows as $i => $title) {
            JobType::updateOrCreate(
                ['title' => $title],
                ['sort_order' => $i + 1, 'is_active' => 1]
            );
        }
    }
}
