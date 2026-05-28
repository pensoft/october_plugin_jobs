<?php namespace Pensoft\Jobs\Updates;

use October\Rain\Database\Updates\Seeder;
use Pensoft\Jobs\Models\WorkMode;

class SeedWorkModes extends Seeder
{
    public function run()
    {
        $rows = ['Full Time', 'Remote', 'On-location'];
        foreach ($rows as $i => $title) {
            WorkMode::updateOrCreate(
                ['title' => $title],
                ['sort_order' => $i + 1, 'is_active' => 1]
            );
        }
    }
}
