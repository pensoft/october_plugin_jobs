<?php namespace Pensoft\Jobs;

use Backend;
use System\Classes\PluginBase;

class Plugin extends PluginBase
{
    public $require = ['RainLab.User', 'RainLab.Location'];

    public function pluginDetails()
    {
        return [
            'name'        => 'Jobs',
            'description' => 'Job positions and secondments with classifications.',
            'author'      => 'Pensoft',
            'icon'        => 'icon-briefcase',
        ];
    }

    public function registerNavigation()
    {
        return [
            'jobs' => [
                'label'       => 'Jobs',
                'url'         => Backend::url('pensoft/jobs/jobs'),
                'icon'        => 'icon-briefcase',
                'permissions' => ['pensoft.jobs.*'],
                'order'       => 520,
                'sideMenu' => [
                    'jobs'         => ['label' => 'Jobs',           'icon' => 'icon-briefcase', 'url' => Backend::url('pensoft/jobs/jobs'),         'permissions' => ['pensoft.jobs.manage_jobs']],
                    'jobmessages'  => ['label' => 'Messages',       'icon' => 'icon-envelope-o','url' => Backend::url('pensoft/jobs/jobmessages'),  'permissions' => ['pensoft.jobs.manage_jobs']],
                    'jobtypes'     => ['label' => 'Job types',      'icon' => 'icon-tags',      'url' => Backend::url('pensoft/jobs/jobtypes'),     'permissions' => ['pensoft.jobs.manage_lookups']],
                    'workmodes'    => ['label' => 'Work modes',     'icon' => 'icon-clock-o',   'url' => Backend::url('pensoft/jobs/workmodes'),    'permissions' => ['pensoft.jobs.manage_lookups']],
                    'workphysicalpresences' => ['label' => 'Work physical presence', 'icon' => 'icon-map-marker', 'url' => Backend::url('pensoft/jobs/workphysicalpresences'), 'permissions' => ['pensoft.jobs.manage_lookups']],
                    'fundings'     => ['label' => 'Funding types',  'icon' => 'icon-money',     'url' => Backend::url('pensoft/jobs/fundings'),     'permissions' => ['pensoft.jobs.manage_lookups']],
                    'jobfunctions' => ['label' => 'Main functions', 'icon' => 'icon-cog',       'url' => Backend::url('pensoft/jobs/jobfunctions'), 'permissions' => ['pensoft.jobs.manage_lookups']],
                    'careerstages' => ['label' => 'Career stages',  'icon' => 'icon-line-chart','url' => Backend::url('pensoft/jobs/careerstages'), 'permissions' => ['pensoft.jobs.manage_lookups']],
                ],
            ],
        ];
    }

    public function registerPermissions()
    {
        return [
            'pensoft.jobs.manage_jobs'    => ['tab' => 'Jobs', 'label' => 'Manage jobs'],
            'pensoft.jobs.manage_lookups' => ['tab' => 'Jobs', 'label' => 'Manage lookups (types, work modes, funding, functions, career stages)'],
        ];
    }

    public function registerComponents()
    {
        return [
            \Pensoft\Jobs\Components\JobsList::class  => 'jobsList',
            \Pensoft\Jobs\Components\JobDetail::class => 'jobDetail',
            \Pensoft\Jobs\Components\PostJob::class   => 'postJob',
        ];
    }
}
