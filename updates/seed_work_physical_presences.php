<?php namespace Pensoft\Jobs\Updates;

use October\Rain\Database\Updates\Seeder;
use Pensoft\Jobs\Models\WorkPhysicalPresence;

class SeedWorkPhysicalPresences extends Seeder
{
    public function run()
    {
        $rows = ['Remote', 'On location', 'Hybrid'];
        foreach ($rows as $i => $title) {
            WorkPhysicalPresence::updateOrCreate(
                ['title' => $title],
                ['sort_order' => $i + 1, 'is_active' => 1]
            );
        }
    }
}
