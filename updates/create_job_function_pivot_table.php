<?php namespace Pensoft\Jobs\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class CreateJobFunctionPivotTable extends Migration
{
    public function up()
    {
        Schema::create('pensoft_jobs_job_function', function ($table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->unsignedInteger('job_id');
            $table->unsignedInteger('job_function_id');
            $table->timestamps();

            $table->unique(['job_id', 'job_function_id'], 'pj_jobfunction_unique');
            $table->index('job_id');
            $table->index('job_function_id');

            $table->foreign('job_id')->references('id')->on('pensoft_jobs')->onDelete('cascade');
            $table->foreign('job_function_id')->references('id')->on('pensoft_jobs_job_functions')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('pensoft_jobs_job_function');
    }
}
