<?php namespace Pensoft\Jobs\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class CreateJobFundingPivotTable extends Migration
{
    public function up()
    {
        Schema::create('pensoft_jobs_job_funding', function ($table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->unsignedInteger('job_id');
            $table->unsignedInteger('funding_id');
            $table->timestamps();

            $table->unique(['job_id', 'funding_id'], 'pj_jobfunding_unique');
            $table->index('job_id');
            $table->index('funding_id');

            $table->foreign('job_id')->references('id')->on('pensoft_jobs')->onDelete('cascade');
            $table->foreign('funding_id')->references('id')->on('pensoft_jobs_fundings')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('pensoft_jobs_job_funding');
    }
}
