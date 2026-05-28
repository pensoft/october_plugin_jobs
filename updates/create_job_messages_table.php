<?php namespace Pensoft\Jobs\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class CreateJobMessagesTable extends Migration
{
    public function up()
    {
        Schema::create('pensoft_jobs_job_messages', function ($table) {
            $table->engine = 'InnoDB';
            $table->increments('id');

            $table->unsignedInteger('job_id');
            // Nullable so anonymous senders are also storable if that's ever
            // re-enabled — currently the controller only allows logged-in users.
            $table->unsignedInteger('user_id')->nullable();

            $table->string('name');
            $table->string('email');
            $table->string('phone', 64)->nullable();
            $table->text('message');

            // The file attachment lives in system_files via attachOne; nothing
            // to store on this table itself.

            $table->timestamps();

            $table->index('job_id');
            $table->index('user_id');

            $table->foreign('job_id')
                ->references('id')->on('pensoft_jobs')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('pensoft_jobs_job_messages');
    }
}
