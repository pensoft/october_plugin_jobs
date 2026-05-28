<?php namespace Pensoft\Jobs\Controllers;

use BackendMenu;
use Backend\Classes\Controller;

/**
 * Read-only-ish admin for "Send us a message" submissions captured from
 * the public job detail popup (Figma 901:4184). Hosts can open each row
 * to read the message, download the attachment, and follow up by email.
 */
class JobMessages extends Controller
{
    public $implement = [
        \Backend\Behaviors\FormController::class,
        \Backend\Behaviors\ListController::class,
    ];

    public $formConfig = 'config_form.yaml';
    public $listConfig = 'config_list.yaml';

    public $requiredPermissions = ['pensoft.jobs.manage_jobs'];

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Pensoft.Jobs', 'jobs', 'jobmessages');
    }
}
