<?php namespace Pensoft\Jobs\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class AddWorkPhysicalPresenceToJobs extends Migration
{
    public function up()
    {
        Schema::table('pensoft_jobs', function ($table) {
            if (!Schema::hasColumn('pensoft_jobs', 'work_physical_presence_id')) {
                $table->unsignedInteger('work_physical_presence_id')->nullable()->after('job_type_id');
                $table->index('work_physical_presence_id');

                if (Schema::hasTable('pensoft_jobs_work_physical_presences')) {
                    $table->foreign('work_physical_presence_id')
                        ->references('id')->on('pensoft_jobs_work_physical_presences')
                        ->onDelete('set null');
                }
            }
        });
    }

    public function down()
    {
        Schema::table('pensoft_jobs', function ($table) {
            if (Schema::hasColumn('pensoft_jobs', 'work_physical_presence_id')) {
                try { $table->dropForeign(['work_physical_presence_id']); } catch (\Exception $e) {}
                try { $table->dropIndex(['work_physical_presence_id']); } catch (\Exception $e) {}
                $table->dropColumn('work_physical_presence_id');
            }
        });
    }
}
