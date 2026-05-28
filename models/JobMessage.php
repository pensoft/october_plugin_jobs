<?php namespace Pensoft\Jobs\Models;

use Model;

/**
 * One row per "Send us a message" submission from a job detail page
 * (Figma popup 901:4184). The optional file attachment is stored via
 * System.File using the attachOne relation below.
 */
class JobMessage extends Model
{
    use \October\Rain\Database\Traits\Validation;

    public $table = 'pensoft_jobs_job_messages';

    public $rules = [
        'job_id'  => 'required|integer|exists:pensoft_jobs,id',
        'name'    => 'required|max:255',
        'email'   => 'required|email|max:255',
        'phone'   => 'nullable|max:64',
        'message' => 'required|min:10',
    ];

    protected $fillable = [
        'job_id',
        'user_id',
        'name',
        'email',
        'phone',
        'message',
    ];

    protected $dates = ['created_at', 'updated_at'];

    public $belongsTo = [
        'job'  => [\Pensoft\Jobs\Models\Job::class,        'key' => 'job_id'],
        'user' => [\RainLab\User\Models\User::class,       'key' => 'user_id'],
    ];

    public $attachOne = [
        'attachment' => \System\Models\File::class,
    ];
}
