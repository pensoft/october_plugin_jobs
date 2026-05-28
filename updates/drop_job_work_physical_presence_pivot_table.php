<?php namespace Pensoft\Jobs\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

/**
 * The Job ↔ Work physical presence relation was changed from many-to-many to a
 * single-select belongsTo (work_physical_presence_id on pensoft_jobs). This drops
 * the now-unused pivot table if an earlier build of v1.0.6 created it.
 */
class DropJobWorkPhysicalPresencePivotTable extends Migration
{
    public function up()
    {
        Schema::dropIfExists('pensoft_jobs_job_work_physical_presence');
    }

    public function down()
    {
        // No-op: the pivot is intentionally removed and not recreated.
    }
}
