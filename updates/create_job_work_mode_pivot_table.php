<?php namespace Pensoft\Jobs\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class CreateJobWorkModePivotTable extends Migration
{
    public function up()
    {
        Schema::create('pensoft_jobs_job_work_mode', function ($table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->unsignedInteger('job_id');
            $table->unsignedInteger('work_mode_id');
            $table->timestamps();

            $table->unique(['job_id', 'work_mode_id'], 'pj_jobworkmode_unique');
            $table->index('job_id');
            $table->index('work_mode_id');

            $table->foreign('job_id')->references('id')->on('pensoft_jobs')->onDelete('cascade');
            $table->foreign('work_mode_id')->references('id')->on('pensoft_jobs_work_modes')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('pensoft_jobs_job_work_mode');
    }
}
