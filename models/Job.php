<?php namespace Pensoft\Jobs\Models;

use Model;

class Job extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable;
    use \October\Rain\Database\Traits\SoftDelete;
    use \October\Rain\Database\Traits\Sluggable;

    public $table = 'pensoft_jobs';

    protected $slugs = ['slug' => 'title'];

    public $rules = [
        'title'     => 'required|max:255',
        'slug'      => 'nullable|max:255|unique:pensoft_jobs',
        'apply_via' => 'nullable|in:platform,website',
        // website is required only when the user has chosen to redirect
        // applications to an external page.
        'website'   => 'nullable|url|max:255|required_if:apply_via,website',
        'end_date'  => 'nullable|date|after_or_equal:start_date',
    ];

    protected $fillable = [
        'title',
        'slug',
        'description',
        'organiser',
        'location',
        'country_id',
        'latitude',
        'longitude',
        'job_type_id',
        'experience',
        'degree',
        'vacancies',
        'start_date',
        'end_date',
        'key_responsibilities',
        'tags',
        'salary',
        'email',
        'contact_person',
        'apply_via',
        'website',
        'is_active',
        'user_id',
        'sort_order',
    ];

    protected $jsonable = ['key_responsibilities'];

    protected $dates = ['deleted_at', 'created_at', 'updated_at', 'start_date', 'end_date'];

    protected $casts = [
        'is_active' => 'boolean',
        'latitude'  => 'float',
        'longitude' => 'float',
    ];

    /** Dropdown options for apply_via — keep the keys narrow & stable. */
    public function getApplyViaOptions()
    {
        return [
            'platform' => 'Accept messages via the platform',
            'website'  => 'Redirect to external website',
        ];
    }

    public $belongsTo = [
        'job_type'                => [\Pensoft\Jobs\Models\JobType::class,               'key' => 'job_type_id'],
        'work_physical_presence'  => [\Pensoft\Jobs\Models\WorkPhysicalPresence::class, 'key' => 'work_physical_presence_id'],
        'user'                    => [\RainLab\User\Models\User::class,                 'key' => 'user_id'],
        'country'                 => [\RainLab\Location\Models\Country::class,          'key' => 'country_id'],
    ];

    public $belongsToMany = [
        'funding' => [
            \Pensoft\Jobs\Models\Funding::class,
            'table'      => 'pensoft_jobs_job_funding',
            'key'        => 'job_id',
            'otherKey'   => 'funding_id',
            'order'      => 'sort_order',
            'timestamps' => true,
        ],
        'work_modes' => [
            \Pensoft\Jobs\Models\WorkMode::class,
            'table'      => 'pensoft_jobs_job_work_mode',
            'key'        => 'job_id',
            'otherKey'   => 'work_mode_id',
            'order'      => 'sort_order',
            'timestamps' => true,
        ],
        'job_functions' => [
            \Pensoft\Jobs\Models\JobFunction::class,
            'table'      => 'pensoft_jobs_job_function',
            'key'        => 'job_id',
            'otherKey'   => 'job_function_id',
            'order'      => 'sort_order',
            'timestamps' => true,
        ],
        'career_stages' => [
            \Pensoft\Jobs\Models\CareerStage::class,
            'table'      => 'pensoft_jobs_job_career_stage',
            'key'        => 'job_id',
            'otherKey'   => 'career_stage_id',
            'order'      => 'sort_order',
            'timestamps' => true,
        ],
    ];

    public $attachOne = [
        'organiser_logo' => \System\Models\File::class,
    ];

    public function scopeActive($q) { return $q->where('is_active', 1); }

    /**
     * Coerce empty strings to NULL for nullable numeric / FK / date columns
     * before save. The backend form posts empty strings when a dropdown or
     * number input is left blank; Postgres then rejects them with
     * "invalid input syntax for type integer: """ on integer columns.
     */
    public function beforeSave()
    {
        $nullable = [
            'country_id',
            'job_type_id',
            'user_id',
            'vacancies',
            'sort_order',
            'latitude',
            'longitude',
            'start_date',
            'end_date',
        ];

        foreach ($nullable as $col) {
            if (array_key_exists($col, $this->attributes) && $this->attributes[$col] === '') {
                $this->attributes[$col] = null;
            }
        }
    }

    /** Dropdown for the job_type_id field */
    public function getJobTypeIdOptions()
    {
        return JobType::active()->orderBy('sort_order')->pluck('title', 'id')->all();
    }

    /** Dropdown for the country_id field — enabled RainLab countries only */
    public function getCountryIdOptions()
    {
        return \RainLab\Location\Models\Country::isEnabled()
            ->orderBy('name')
            ->pluck('name', 'id')
            ->all();
    }
}
