<?php namespace Pensoft\Jobs\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class AddDatesAndApplyToJobs extends Migration
{
    public function up()
    {
        Schema::table('pensoft_jobs', function ($table) {
            if (!Schema::hasColumn('pensoft_jobs', 'start_date')) {
                $table->date('start_date')->nullable()->after('vacancies');
            }
            if (!Schema::hasColumn('pensoft_jobs', 'end_date')) {
                $table->date('end_date')->nullable()->after('start_date');
            }
            // 'platform' | 'website' — controls whether applicants message via
            // the platform or get redirected to an external URL.
            if (!Schema::hasColumn('pensoft_jobs', 'apply_via')) {
                $table->string('apply_via', 20)->default('platform')->after('contact_person');
            }
            // External application website — used when apply_via = 'website'
            // (mainly relevant for the Secondments tab per the design).
            if (!Schema::hasColumn('pensoft_jobs', 'website')) {
                $table->string('website')->nullable()->after('apply_via');
            }
        });
    }

    public function down()
    {
        Schema::table('pensoft_jobs', function ($table) {
            foreach (['website', 'apply_via', 'end_date', 'start_date'] as $col) {
                if (Schema::hasColumn('pensoft_jobs', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
}
