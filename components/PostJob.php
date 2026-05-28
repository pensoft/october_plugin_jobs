<?php namespace Pensoft\Jobs\Components;

use Auth;
use Flash;
use Input;
use Redirect;
use Validator;
use ValidationException;
use ApplicationException;
use Cms\Classes\ComponentBase;
use Pensoft\Jobs\Models\Job;
use Pensoft\Jobs\Models\JobType;
use Pensoft\Jobs\Models\JobFunction;
use Pensoft\Jobs\Models\CareerStage;
use Pensoft\Jobs\Models\WorkMode;
use Pensoft\Jobs\Models\WorkPhysicalPresence;
use Pensoft\Jobs\Models\Funding;
use RainLab\Location\Models\Country;

class PostJob extends ComponentBase
{
    public $user;
    public $jobTypes;
    public $jobRoles;
    public $jobLevels;
    public $workModes;
    public $workPhysicalPresences;
    public $fundings;
    public $countries;

    public function componentDetails()
    {
        return [
            'name'        => 'Post a job',
            'description' => 'Front-end form for logged-in users to publish a job offer.',
        ];
    }

    public function defineProperties()
    {
        return [
            'redirect' => [
                'title'   => 'Redirect on success',
                'type'    => 'string',
                'default' => '/job-opportunities',
            ],
        ];
    }

    public function onRender()
    {
        return $this->renderPartial('@default', [
            'user'      => $this->user,
            'jobTypes'  => $this->jobTypes,
            'jobRoles'  => $this->jobRoles,
            'jobLevels' => $this->jobLevels,
            'workModes' => $this->workModes,
            'workPhysicalPresences' => $this->workPhysicalPresences,
            'fundings'  => $this->fundings,
            'countries' => $this->countries,
        ]);
    }

    public function onRun()
    {
        $this->user = Auth::check() ? Auth::getUser() : null;

        if (!$this->user) {
            return;
        }

        $this->jobTypes  = JobType::active()->orderBy('sort_order')->get(['id', 'title']);
        $this->jobRoles  = JobFunction::active()->orderBy('sort_order')->get(['id', 'title']);
        $this->jobLevels = CareerStage::active()->orderBy('sort_order')->get(['id', 'title']);
        $this->workModes = WorkMode::active()->orderBy('sort_order')->get(['id', 'title']);
        $this->workPhysicalPresences = WorkPhysicalPresence::active()->orderBy('sort_order')->get(['id', 'title']);
        $this->fundings  = Funding::active()->orderBy('sort_order')->get(['id', 'title']);
        $this->countries = Country::isEnabled()->orderBy('name')->get(['id', 'name']);
    }

    /**
     * Front-end form submission handler.
     */
    public function onPost()
    {
        if (!Auth::check()) {
            throw new ApplicationException('You must be logged in to post a job.');
        }
        $user = Auth::getUser();

        $data = post();

        $rules = [
            'title'                => 'required|max:255',
            'description'          => 'nullable|string',
            'tags'                 => 'nullable|max:500',
            'organiser'            => 'nullable|max:255',
            'organiser_logo'       => 'nullable|image|max:5120', // 5 MB
            'job_type_id'          => 'nullable|integer',
            'job_role'             => 'nullable|integer',
            'job_level'            => 'nullable|integer',
            'work_mode'            => 'nullable|integer',
            'work_physical_presence_id' => 'nullable|integer',
            'funding'              => 'nullable|integer',
            'vacancies'            => 'nullable|integer|min:1|max:9999',
            'experience'           => 'nullable|max:255',
            'degree'               => 'nullable|max:255',
            'salary'               => 'nullable|max:255',
            'key_responsibilities' => 'nullable|string',
            'country_id'           => 'nullable|integer',
            'city'                 => 'nullable|max:255',
            'latitude'             => 'nullable|numeric|between:-90,90',
            'longitude'            => 'nullable|numeric|between:-180,180',
            'contact_person'       => 'nullable|max:255',
            'email'                => 'nullable|email|max:255',
        ];

        $messages = [
            'title.required' => 'Job title is required.',
        ];

        $validation = Validator::make($data, $rules, $messages);
        if ($validation->fails()) {
            throw new ValidationException($validation);
        }

        // Build key responsibilities as a list of { text: "…" } objects so the
        // shape matches the backend repeater field (Models\Job\fields.yaml →
        // key_responsibilities: type: repeater, form.fields.text: textarea).
        // Storing plain strings here would render as empty rows in the admin UI.
        $responsibilities = null;
        if (!empty($data['key_responsibilities'])) {
            $lines = preg_split('/\r\n|\r|\n/', (string) $data['key_responsibilities']);
            $responsibilities = [];
            foreach ($lines as $line) {
                $line = trim($line);
                if ($line !== '') {
                    $responsibilities[] = ['text' => $line];
                }
            }
            if (empty($responsibilities)) {
                $responsibilities = null;
            }
        }

        // Helpers — treat empty strings as null but accept any non-empty value
        // (including "0") so numeric / file fields aren't silently dropped.
        $intOrNull = function ($v) {
            return (is_string($v) && $v === '') || $v === null ? null : (int) $v;
        };
        $floatOrNull = function ($v) {
            return (is_string($v) && $v === '') || $v === null ? null : (float) $v;
        };
        $strOrNull = function ($v) {
            return (is_string($v) && trim($v) !== '') ? $v : null;
        };

        $job = new Job;
        $job->title                = $data['title'];
        $job->description          = $strOrNull($data['description']   ?? null);
        $job->tags                 = $strOrNull($data['tags']          ?? null);
        $job->organiser            = $strOrNull($data['organiser']     ?? null);
        $job->job_type_id          = $intOrNull($data['job_type_id']   ?? null);
        $job->work_physical_presence_id = $intOrNull($data['work_physical_presence_id'] ?? null);
        $job->vacancies            = $intOrNull($data['vacancies']     ?? null);
        $job->experience           = $strOrNull($data['experience']    ?? null);
        $job->degree               = $strOrNull($data['degree']        ?? null);
        $job->salary               = $strOrNull($data['salary']        ?? null);
        $job->key_responsibilities = $responsibilities;
        $job->location             = $strOrNull($data['city']          ?? null);
        $job->country_id           = $intOrNull($data['country_id']    ?? null);
        $job->latitude             = $floatOrNull($data['latitude']    ?? null);
        $job->longitude            = $floatOrNull($data['longitude']   ?? null);
        $job->contact_person       = !empty($data['contact_person']) ? $data['contact_person'] : trim($user->name . ' ' . ($user->surname ?? ''));
        $job->email                = !empty($data['email'])          ? $data['email']          : $user->email;
        $job->user_id              = $user->id;
        // Front-end submissions start inactive: the job stays hidden from the
        // public list (JobsList filters is_active = 1) until an administrator
        // reviews and activates it in the backend.
        $job->is_active            = 0;

        // The Sluggable trait generates a unique slug from the title on save
        // (it appends a numeric suffix when a collision exists), so no manual work needed.
        $job->save();

        // Attach organiser logo via attachOne → System\Models\File.
        // The explicit fromPost() + add() pattern is the reliable form upload
        // recipe; the shorthand `$job->organiser_logo = $upload` after save
        // doesn't always trigger persistence because deferred-binding is no
        // longer active once the parent has been saved.
        if (Input::hasFile('organiser_logo')) {
            $file = new \System\Models\File();
            $file->fromPost(Input::file('organiser_logo'));
            $file->is_public = true;
            $file->save();
            $job->organiser_logo()->add($file);
        }

        // M2M sync (single-pick UI → array of one)
        $sync = function (array $ids, string $relation) use ($job) {
            $ids = array_filter(array_map('intval', $ids));
            $job->{$relation}()->sync($ids);
        };
        if (!empty($data['job_role']))  { $sync([$data['job_role']],  'job_functions'); }
        if (!empty($data['job_level'])) { $sync([$data['job_level']], 'career_stages'); }
        if (!empty($data['work_mode'])) { $sync([$data['work_mode']], 'work_modes'); }
        if (!empty($data['funding']))   { $sync([$data['funding']],   'funding'); }

        // Front-end shows a success popup (Figma 440:8627) on AJAX success.
        // We return a small payload instead of redirecting so the page can
        // either navigate to /job-opportunities or reset the form to post
        // another position based on the user's choice in the popup.
        return [
            'posted'  => true,
            'job_id'  => $job->id,
            'job_url' => $this->controller->pageUrl('job', ['slug' => $job->slug]),
        ];
    }
}
