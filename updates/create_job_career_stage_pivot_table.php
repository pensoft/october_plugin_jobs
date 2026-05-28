<?php namespace Pensoft\Jobs\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class CreateJobCareerStagePivotTable extends Migration
{
    public function up()
    {
        Schema::create('pensoft_jobs_job_career_stage', function ($table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->unsignedInteger('job_id');
            $table->unsignedInteger('career_stage_id');
            $table->timestamps();

            $table->unique(['job_id', 'career_stage_id'], 'pj_jobcareer_unique');
            $table->index('job_id');
            $table->index('career_stage_id');

            $table->foreign('job_id')->references('id')->on('pensoft_jobs')->onDelete('cascade');
            $table->foreign('career_stage_id')->references('id')->on('pensoft_jobs_career_stages')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('pensoft_jobs_job_career_stage');
    }
}
