<?php namespace Pensoft\Jobs\Controllers;

use BackendMenu;
use Backend\Classes\Controller;

class Jobs extends Controller
{
    public $implement = [
        \Backend\Behaviors\FormController::class,
        \Backend\Behaviors\ListController::class,
        \Backend\Behaviors\ReorderController::class,
    ];

    public $formConfig = 'config_form.yaml';
    public $listConfig = 'config_list.yaml';
    public $reorderConfig = 'config_reorder.yaml';

    public $requiredPermissions = ['pensoft.jobs.manage_jobs'];

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Pensoft.Jobs', 'jobs', 'jobs');
        $this->addCss('/plugins/pensoft/jobs/assets/css/backend-list.css', 'Pensoft.Jobs');
    }

    /**
     * Colour list rows by activation state: active jobs green, inactive
     * (pending review) red. See assets/css/backend-list.css.
     */
    public function listInjectRowClass($record, $definition = null)
    {
        return $record->is_active
            ? 'pensoft-job-row--active'
            : 'pensoft-job-row--inactive';
    }
}
