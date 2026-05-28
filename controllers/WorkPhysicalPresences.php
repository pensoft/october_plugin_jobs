<?php namespace Pensoft\Jobs\Controllers;

use BackendMenu;
use Backend\Classes\Controller;

class WorkPhysicalPresences extends Controller
{
    public $implement = [
        \Backend\Behaviors\FormController::class,
        \Backend\Behaviors\ListController::class,
        \Backend\Behaviors\ReorderController::class,
    ];

    public $formConfig = 'config_form.yaml';
    public $listConfig = 'config_list.yaml';
    public $reorderConfig = 'config_reorder.yaml';

    public $requiredPermissions = ['pensoft.jobs.manage_lookups'];

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Pensoft.Jobs', 'jobs', 'workphysicalpresences');
    }
}
