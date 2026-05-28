<?php namespace Pensoft\Jobs\Components;

use DB;
use Request;
use Cms\Classes\ComponentBase;
use Pensoft\Jobs\Models\Job;
use Pensoft\Jobs\Models\JobType;
use Pensoft\Jobs\Models\WorkMode;
use Pensoft\Jobs\Models\WorkPhysicalPresence;
use Pensoft\Jobs\Models\Funding;
use Pensoft\Jobs\Models\CareerStage;
use RainLab\Location\Models\Country;

class JobsList extends ComponentBase
{
    public $jobs;
    public $jobTypes;
    public $workModes;
    public $workPhysicalPresences;
    public $fundings;
    public $careerStages;
    public $countries;
    public $activeType;
    public $detailPage;

    /** Current filter selections taken straight from the request query string. */
    public $selected = [];

    /** Active-filter chips for the bar under the search field — each item has
     *  `label` and `url` (the same page minus that section's query params). */
    public $chips = [];

    /** URL pointing to the same page with every filter dropped — used by
     *  both the "Clear all" link in the chip bar and the drawer's Reset link. */
    public $clearAllUrl;

    public function componentDetails()
    {
        return [
            'name'        => 'Jobs list',
            'description' => 'Renders the jobs listing with shareable GET-based filters.',
        ];
    }

    public function defineProperties()
    {
        return [
            'perPage' => [
                'title'      => 'Items per page',
                'type'       => 'string',
                'default'    => '12',
                'validation' => ['regex' => ['pattern' => '^[0-9]+$']],
            ],
            'detailPage' => [
                'title'   => 'Detail page',
                'type'    => 'dropdown',
                'default' => 'job',
            ],
        ];
    }

    public function getDetailPageOptions()
    {
        return \Cms\Classes\Page::sortBy('baseFileName')->lists('baseFileName', 'baseFileName');
    }

    public function onRender()
    {
        return $this->renderPartial('@default', [
            'jobs'         => $this->jobs,
            'jobTypes'     => $this->jobTypes,
            'workModes'    => $this->workModes,
            'workPhysicalPresences' => $this->workPhysicalPresences,
            'fundings'     => $this->fundings,
            'careerStages' => $this->careerStages,
            'countries'    => $this->countries,
            'activeType'   => $this->activeType,
            'detailPage'   => $this->detailPage,
            'selected'     => $this->selected,
            'chips'        => $this->chips,
            'clearAllUrl'  => $this->clearAllUrl,
        ]);
    }

    public function onRun()
    {
        $this->detailPage = $this->property('detailPage') ?: 'job';

        $this->jobTypes   = JobType::active()->orderBy('sort_order')->withCount('jobs')->get();
        $this->activeType = $this->resolveActiveType();

        $this->selected = $this->collectSelected();

        $this->loadFilterOptions($this->activeType);
        $this->jobs = $this->loadJobs($this->activeType);

        $this->chips       = $this->buildChips();
        $this->clearAllUrl = $this->tabOnlyUrl();
    }

    // -------------------------------------------------------------------------
    //  Filter state from the request query string
    // -------------------------------------------------------------------------

    /**
     * Pull the current filter values out of the URL query so the partial can
     * pre-check / pre-fill matching inputs.
     */
    protected function collectSelected()
    {
        $intArray = function ($key) {
            return array_values(array_filter(array_map('intval', (array) Request::query($key, []))));
        };

        return [
            'q'             => trim((string) Request::query('q', '')),
            'work_modes'    => $intArray('work_modes'),
            'work_physical_presence' => $intArray('work_physical_presence'),
            'funding'       => $intArray('funding'),
            'career_stages' => $intArray('career_stages'),
            'country_id'    => $intArray('country_id'),
            'date_from'     => trim((string) Request::query('date_from', '')),
            'date_to'       => trim((string) Request::query('date_to', '')),
        ];
    }

    /**
     * Build the chip list shown under the search bar (Figma 171:8572).
     */
    protected function buildChips()
    {
        $chips = [];

        if (!empty($this->selected['work_modes'])) {
            $chips[] = ['id' => 'work_modes',    'label' => 'Work mode',    'url' => $this->urlWithout(['work_modes'])];
        }
        if (!empty($this->selected['work_physical_presence'])) {
            $chips[] = ['id' => 'work_physical_presence', 'label' => 'Physical presence', 'url' => $this->urlWithout(['work_physical_presence'])];
        }
        if (!empty($this->selected['funding'])) {
            $chips[] = ['id' => 'funding',       'label' => 'Funding',      'url' => $this->urlWithout(['funding'])];
        }
        if ($this->selected['date_from'] !== '' || $this->selected['date_to'] !== '') {
            $chips[] = ['id' => 'dates',         'label' => 'Time period',  'url' => $this->urlWithout(['date_from', 'date_to'])];
        }
        if (!empty($this->selected['country_id'])) {
            $chips[] = ['id' => 'country_id',    'label' => 'Location',     'url' => $this->urlWithout(['country_id'])];
        }
        if (!empty($this->selected['career_stages'])) {
            $chips[] = ['id' => 'career_stages', 'label' => 'Career stage', 'url' => $this->urlWithout(['career_stages'])];
        }

        return $chips;
    }

    /**
     * Same page URL, current query string but with the named keys removed.
     */
    protected function urlWithout(array $keys)
    {
        $query = Request::query();
        foreach ($keys as $k) {
            unset($query[$k]);
        }
        return $this->buildUrl($query);
    }

    /**
     * Same page URL with only the active job-type kept — used by "Clear all"
     * and the drawer's Reset link.
     */
    protected function tabOnlyUrl()
    {
        return $this->buildUrl($this->activeType > 0 ? ['job_type' => $this->activeType] : []);
    }

    protected function buildUrl(array $query)
    {
        $base = Request::url();
        return $query ? $base . '?' . http_build_query($query) : $base;
    }

    // -------------------------------------------------------------------------
    //  Listing query + filter-drawer data
    // -------------------------------------------------------------------------

    protected function loadFilterOptions($activeType = 0)
    {
        $typeId = (int) $activeType;

        $scope = function ($q) use ($typeId) {
            if ($typeId > 0) {
                $q->where('job_type_id', $typeId);
            }
        };

        $this->workModes    = WorkMode::active()->orderBy('sort_order')
            ->withCount(['jobs' => $scope])->get();

        $this->workPhysicalPresences = WorkPhysicalPresence::active()->orderBy('sort_order')
            ->withCount(['jobs' => $scope])->get();

        $this->fundings     = Funding::active()->orderBy('sort_order')
            ->withCount(['jobs' => $scope])->get();

        $this->careerStages = CareerStage::active()->orderBy('sort_order')
            ->withCount(['jobs' => $scope])->get();

        $this->countries    = $this->loadCountries($typeId);
    }

    protected function loadCountries($typeId = 0)
    {
        $query = DB::table('pensoft_jobs')
            ->where('is_active', 1)
            ->whereNull('deleted_at')
            ->whereNotNull('country_id')
            ->select('country_id', DB::raw('COUNT(*) as cnt'))
            ->groupBy('country_id');

        if ((int) $typeId > 0) {
            $query->where('job_type_id', (int) $typeId);
        }

        $counts = $query->pluck('cnt', 'country_id');

        return Country::isEnabled()
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(function ($c) use ($counts) {
                $c->jobs_count = (int) ($counts[$c->id] ?? 0);
                return $c;
            });
    }

    protected function resolveActiveType()
    {
        $param = Request::query('job_type', null);
        if ($param === null || $param === '') {
            $first = $this->jobTypes->first();
            return $first ? (int) $first->id : 0;
        }
        return (int) $param;
    }

    protected function loadJobs($typeId = 0)
    {
        $perPage = (int) $this->property('perPage') ?: 12;
        $query   = Job::active()
            ->with(['job_type', 'work_modes', 'work_physical_presence', 'funding', 'career_stages', 'country', 'organiser_logo']);

        $s = $this->selected;

        if ($s['q'] !== '') {
            $query->where(function ($w) use ($s) {
                $w->where('title',     'like', '%' . $s['q'] . '%')
                  ->orWhere('organiser', 'like', '%' . $s['q'] . '%')
                  ->orWhere('location',  'like', '%' . $s['q'] . '%');
            });
        }

        if ((int) $typeId > 0) {
            $query->where('job_type_id', (int) $typeId);
        }

        if (!empty($s['country_id'])) {
            $query->whereIn('country_id', $s['country_id']);
        }

        if (!empty($s['work_physical_presence'])) {
            $query->whereIn('work_physical_presence_id', $s['work_physical_presence']);
        }

        if ($s['date_from'] !== '') {
            $query->whereDate('start_date', '>=', $s['date_from']);
        }
        if ($s['date_to'] !== '') {
            $query->whereDate('start_date', '<=', $s['date_to']);
        }

        $this->applyManyToManyFromSelected($query, 'work_modes',    'work_mode_id',    'pensoft_jobs_job_work_mode');
        $this->applyManyToManyFromSelected($query, 'funding',       'funding_id',      'pensoft_jobs_job_funding');
        $this->applyManyToManyFromSelected($query, 'career_stages', 'career_stage_id', 'pensoft_jobs_job_career_stage');

        return $query->orderBy('created_at', 'desc')
            ->paginate($perPage)
            ->appends(Request::query());
    }

    protected function applyManyToManyFromSelected($query, string $selectedKey, string $pivotFk, string $pivotTable)
    {
        $ids = $this->selected[$selectedKey] ?? [];
        if (!$ids) return;

        $query->whereIn('id', function ($sub) use ($ids, $pivotFk, $pivotTable) {
            $sub->select('job_id')->from($pivotTable)->whereIn($pivotFk, $ids);
        });
    }
}
