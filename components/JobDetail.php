<?php namespace Pensoft\Jobs\Components;

use Auth;
use Mail;
use Input;
use Validator;
use ValidationException;
use ApplicationException;
use Cms\Classes\ComponentBase;
use Pensoft\Jobs\Models\Job;
use Pensoft\Jobs\Models\JobMessage;
use System\Models\File as SystemFile;

class JobDetail extends ComponentBase
{
    public $job;
    public $related;

    public function componentDetails()
    {
        return [
            'name'        => 'Job detail',
            'description' => 'Renders a single job by slug, plus related jobs.',
        ];
    }

    public function defineProperties()
    {
        return [
            'slug' => [
                'title'   => 'Slug',
                'default' => '{{ :slug }}',
                'type'    => 'string',
            ],
            'detailPage' => [
                'title'   => 'Detail page (for related)',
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
            'job'        => $this->job,
            'related'    => $this->related,
            'detailPage' => $this->property('detailPage') ?: 'job',
        ]);
    }

    public function onRun()
    {
        $slug = $this->property('slug');
        if (!$slug) {
            return $this->controller->run('404');
        }

        $this->job = Job::active()
            ->with(['job_type', 'work_modes', 'work_physical_presence', 'funding', 'job_functions', 'career_stages', 'organiser_logo'])
            ->where('slug', $slug)
            ->first();

        if (!$this->job) {
            return $this->controller->run('404');
        }

        // 4 related jobs sharing the same type or any of the same functions, excluding this one
        $functionIds = $this->job->job_functions->pluck('id')->all();

        $this->related = Job::active()
            ->where('id', '<>', $this->job->id)
            ->where(function ($q) use ($functionIds) {
                $q->where('job_type_id', $this->job->job_type_id);
                if ($functionIds) {
                    $q->orWhereIn('id', function ($sub) use ($functionIds) {
                        $sub->select('job_id')
                            ->from('pensoft_jobs_job_function')
                            ->whereIn('job_function_id', $functionIds);
                    });
                }
            })
            ->with(['job_type', 'work_modes', 'work_physical_presence', 'funding', 'organiser_logo'])
            ->orderBy('created_at', 'desc')
            ->limit(4)
            ->get();

        $this->page['job']     = $this->job;
        $this->page['related'] = $this->related;
    }

    /**
     * Apply-via-platform message form. Validates the fields shown in the
     * Figma popup (901:4184), saves the submission (with the optional file
     * attachment) into pensoft_jobs_job_messages, then emails the job
     * poster (job.email). The slug ships in the request so we can resolve
     * the job here even when the property defaults haven't been re-evaluated.
     */
    public function onSendMessage()
    {
        $slug = post('slug') ?: $this->property('slug');
        $job  = Job::active()->where('slug', $slug)->first();
        if (!$job) {
            throw new ApplicationException('This opportunity is no longer available.');
        }
        if ($job->apply_via !== 'platform' || !$job->email) {
            throw new ApplicationException('This opportunity does not accept platform messages.');
        }

        $data = [
            'name'    => trim((string) post('name')),
            'email'   => trim((string) post('email')),
            'phone'   => trim((string) post('phone')),
            'message' => trim((string) post('message')),
        ];

        $rules = [
            'name'    => 'required|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'nullable|max:64',
            'message' => 'required|min:10',
        ];

        // Cap uploads at 10MB and only allow common document/image types so
        // we don't accept executables straight into system_files.
        if (Input::hasFile('attachment')) {
            $rules['attachment'] = 'file|max:10240|mimes:pdf,doc,docx,odt,rtf,txt,jpg,jpeg,png';
        }

        $validator = Validator::make(
            array_merge($data, ['attachment' => Input::file('attachment')]),
            $rules
        );
        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        // Persist the submission. We deliberately store the message even if
        // the outgoing mail fails — the host can still see it in the backend.
        $message = JobMessage::create(array_merge($data, [
            'job_id'  => $job->id,
            'user_id' => Auth::check() ? Auth::getUser()->id : null,
        ]));

        if (Input::hasFile('attachment')) {
            $file = new SystemFile;
            $file->fromPost(Input::file('attachment'));
            $message->attachment()->add($file);
        }

        $payload = array_merge($data, [
            'job_title' => $job->title,
            'job_url'   => url('/jobs/' . $job->slug),
        ]);

        $attachmentPath = ($message->attachment) ? $message->attachment->getLocalPath() : null;

        // Plain text mail — no template configured yet; the body is built
        // inline so this works out of the box. Replace with Mail::send
        // ('pensoft.jobs::mail.apply_message', $payload, ...) once a template
        // exists.
        Mail::raw($this->buildPlainMessage($payload), function ($msg) use ($job, $data, $attachmentPath, $message) {
            $msg->to($job->email, $job->organiser ?: $job->title);
            $msg->subject('New application for: ' . $job->title);
            $msg->replyTo($data['email'], $data['name']);
            if ($attachmentPath && is_file($attachmentPath)) {
                $msg->attach($attachmentPath, ['as' => $message->attachment->file_name]);
            }
        });

        return ['success' => true];
    }

    protected function buildPlainMessage(array $p): string
    {
        return "New application via GREEN TALENT for: {$p['job_title']}\n"
             . "Listing: {$p['job_url']}\n\n"
             . "From: {$p['name']} <{$p['email']}>\n"
             . ($p['phone'] !== '' ? "Phone: {$p['phone']}\n" : '')
             . "\nMessage:\n{$p['message']}\n";
    }
}
