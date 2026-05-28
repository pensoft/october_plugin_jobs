<?php namespace Pensoft\Jobs\Updates;

use October\Rain\Database\Updates\Seeder;
use Pensoft\Jobs\Models\Funding;

class SeedFundings extends Seeder
{
    public function run()
    {
        $rows = ['Fully-funded', 'Self-funded', 'Partially-funded', 'Grant-based'];
        foreach ($rows as $i => $title) {
            Funding::updateOrCreate(
                ['title' => $title],
                ['sort_order' => $i + 1, 'is_active' => 1]
            );
        }
    }
}
