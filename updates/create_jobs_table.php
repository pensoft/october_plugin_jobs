<?php namespace Pensoft\Jobs\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class CreateJobsTable extends Migration
{
    public function up()
    {
        Schema::create('pensoft_jobs', function ($table) {
            $table->engine = 'InnoDB';
            $table->increments('id');

            $table->string('title');
            $table->text('description')->nullable();

            $table->string('organiser')->nullable();
            // organiser_logo handled via attachOne (System.File)

            $table->string('location')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->unsignedInteger('job_type_id')->nullable();

            $table->string('experience')->nullable();
            $table->string('degree')->nullable();
            $table->mediumText('key_responsibilities')->nullable(); // repeater JSON
            $table->string('tags')->nullable();                     // comma-separated taglist
            $table->string('salary')->nullable();

            $table->string('email')->nullable();
            $table->string('contact_person')->nullable();

            $table->boolean('is_active')->default(1);
            $table->unsignedInteger('user_id')->nullable();

            $table->integer('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index('job_type_id');
            $table->index('user_id');
            $table->index('is_active');

            $table->foreign('job_type_id')
                ->references('id')->on('pensoft_jobs_job_types')
                ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('pensoft_jobs');
    }
}
