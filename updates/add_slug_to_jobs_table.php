<?php namespace Pensoft\Jobs\Updates;

use DB;
use Str;
use Schema;
use October\Rain\Database\Updates\Migration;

class AddSlugToJobsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('pensoft_jobs', 'slug')) {
            Schema::table('pensoft_jobs', function ($table) {
                $table->string('slug')->nullable()->after('title');
                $table->index('slug');
            });
        }

        // Backfill slugs via raw queries
        $rows = DB::table('pensoft_jobs')
            ->where(function ($q) { $q->whereNull('slug')->orWhere('slug', ''); })
            ->get(['id', 'title']);

        $used = array_flip(DB::table('pensoft_jobs')
            ->whereNotNull('slug')->where('slug', '<>', '')
            ->pluck('slug')->all());

        foreach ($rows as $row) {
            $base = Str::slug((string) $row->title) ?: ('job-' . $row->id);
            $slug = $base; $i = 2;
            while (isset($used[$slug])) { $slug = $base . '-' . $i++; }
            $used[$slug] = true;
            DB::table('pensoft_jobs')->where('id', $row->id)->update(['slug' => $slug]);
        }
    }

    public function down()
    {
        Schema::table('pensoft_jobs', function ($table) {
            if (Schema::hasColumn('pensoft_jobs', 'slug')) {
                try { $table->dropIndex(['slug']); } catch (\Exception $e) {}
                $table->dropColumn('slug');
            }
        });
    }
}
