<?php namespace Pensoft\Jobs\Models;

use Model;

class CareerStage extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable;
    use \October\Rain\Database\Traits\SoftDelete;

    public $table = 'pensoft_jobs_career_stages';

    public $rules = ['title' => 'required|max:255'];

    protected $fillable = ['title', 'sort_order', 'is_active'];

    protected $dates = ['deleted_at', 'created_at', 'updated_at'];

    public $belongsToMany = [
        'jobs' => [
            \Pensoft\Jobs\Models\Job::class,
            'table' => 'pensoft_jobs_job_career_stage',
            'key' => 'career_stage_id',
            'otherKey' => 'job_id',
            'timestamps' => true,
        ],
    ];

    public function scopeActive($q) { return $q->where('is_active', 1); }
}
