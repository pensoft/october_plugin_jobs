<?php namespace Pensoft\Jobs\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class CreateWorkPhysicalPresencesTable extends Migration
{
    public function up()
    {
        Schema::create('pensoft_jobs_work_physical_presences', function ($table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->string('title');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pensoft_jobs_work_physical_presences');
    }
}
