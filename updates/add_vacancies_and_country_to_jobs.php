<?php namespace Pensoft\Jobs\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class AddVacanciesAndCountryToJobs extends Migration
{
    public function up()
    {
        Schema::table('pensoft_jobs', function ($table) {
            if (!Schema::hasColumn('pensoft_jobs', 'vacancies')) {
                $table->unsignedInteger('vacancies')->nullable()->after('salary');
            }
            if (!Schema::hasColumn('pensoft_jobs', 'country_id')) {
                $table->unsignedInteger('country_id')->nullable()->after('location');
                $table->index('country_id');

                if (Schema::hasTable('rainlab_location_countries')) {
                    $table->foreign('country_id')
                        ->references('id')->on('rainlab_location_countries')
                        ->onDelete('set null');
                }
            }
        });
    }

    public function down()
    {
        Schema::table('pensoft_jobs', function ($table) {
            if (Schema::hasColumn('pensoft_jobs', 'country_id')) {
                try { $table->dropForeign(['country_id']); } catch (\Exception $e) {}
                try { $table->dropIndex(['country_id']); } catch (\Exception $e) {}
                $table->dropColumn('country_id');
            }
            if (Schema::hasColumn('pensoft_jobs', 'vacancies')) {
                $table->dropColumn('vacancies');
            }
        });
    }
}
