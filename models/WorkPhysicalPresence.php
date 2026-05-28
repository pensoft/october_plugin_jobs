<?php namespace Pensoft\Jobs\Models;

use Model;

class WorkPhysicalPresence extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable;
    use \October\Rain\Database\Traits\SoftDelete;

    public $table = 'pensoft_jobs_work_physical_presences';

    public $rules = ['title' => 'required|max:255'];

    protected $fillable = ['title', 'sort_order', 'is_active'];

    protected $dates = ['deleted_at', 'created_at', 'updated_at'];

    public $hasMany = [
        'jobs' => [
            \Pensoft\Jobs\Models\Job::class,
            'key' => 'work_physical_presence_id',
        ],
    ];

    public function scopeActive($q) { return $q->where('is_active', 1); }
}
