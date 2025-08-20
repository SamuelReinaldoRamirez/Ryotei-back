<?php

namespace App\Http\Controllers\Web\Master;


use App\Base\Filters\Master\CommonMasterFilter;
use App\Base\Libraries\QueryFilter\QueryFilterContract;
use App\Http\Controllers\Web\BaseController;
use App\Models\Access\Permission;
use App\Models\Master\MailTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendTestMail;


class MailTemplateController extends BaseController
{
    /**
     * The mailTemplate model instance.
     *
     * @var \App\Models\Access\mailTemplate
     */
    protected $mailTemplate;

    /**
     * MailTemplateController constructor.
     *
     * @param \App\Models\MailTemplae $MailTemplae
     * @param ImageUploaderContract $imageUploader
     */
    public function __construct(MailTemplate $mailTemplate)
    {
        $this->mailTemplate = $mailTemplate;
    }

    public function index()
    {
        $page = trans('pages_names.view_mail_template');

        $main_menu = 'settings';
        $sub_menu = 'mail_templates';

        return view('admin.master.mailTemplate.index', compact('page', 'main_menu', 'sub_menu'));
    }

    public function fetch(QueryFilterContract $queryFilter)
    {
        $query = $this->mailTemplate->query();

        $results = $queryFilter->builder($query)->customFilter(new CommonMasterFilter)->paginate();

        return view('admin.master.mailTemplate._mailTemplate', compact('results'));
    }

    public function create()
    {
        $page = trans('pages_names.add_mail_template');
        $main_menu = 'settings';
        $sub_menu = 'mail_templates';
        return view('admin.master.mailTemplate.create', compact('page', 'main_menu', 'sub_menu'));
    }

    public function store(Request $request)
    {
        if (env('APP_FOR')=='demo') {
            $message = trans('success_messages.you_are_not_authorised');
            return redirect('mail_templates')->with('warning', $message);
        }
        Validator::make($request->all(), [
            'mail_type' => 'required',
            'description' => 'required',
            'mail_header' => 'required',
            'mail_footer' => 'required'
        ])->validate();
        // Convert mail_type to mail_title and transform it for key format
        $mail_title = $request->mail_type; // Keep the original value
        $mail_type_key = strtolower(str_replace(' ', '_', $mail_title)); // Transform into key format
        $check_if_exists = $this->mailTemplate->where('mail_type', $mail_type_key)->whereActive(true)->exists();
        if ($check_if_exists) {
            throw ValidationException::withMessages(['mail_type' => __('Mail Type already exists')]);
        }
        $created_params = $request->only(['description']);
        $created_params['mail_header'] = $request->input('mail_header', '');
        $created_params['mail_footer'] = $request->input('mail_footer', '');
        $created_params['mail_title'] = $mail_title; // Save original value
        $created_params['mail_type'] = $mail_type_key; // Save transformed value
        $created_params['active'] = 1;
        
        $this->mailTemplate->create($created_params);
        $message = trans('success_messages.mail_template_added_succesfully');
        return redirect('mail_templates')->with('success', $message);
    }

    public function getById(MailTemplate $mailTemplate)
    {
        $page = trans('pages_names.edit_mail_template');
        $main_menu = 'settings';
        $sub_menu = 'mail_templates';
        $item = $mailTemplate;
        return view('admin.master.mailTemplate.update', compact('item', 'page', 'main_menu', 'sub_menu'));
    }

    // public function update(Request $request, MailTemplate $mailTemplate)
    // {
    //     if (env('APP_FOR')=='demo') {
    //         $message = trans('success_messages.you_are_not_authorised');
    //         return redirect('mail_templates')->with('warning', $message);
    //     }
    //     Validator::make($request->all(), [
    //         'mail_type' => 'required',
    //         'description' => 'required'
    //     ])->validate();
    //     $updated_params = $request->all();
    //     $mailTemplate->update($updated_params);
    //     $message = trans('success_messages.mail_template_updated_succesfully');
    //     return redirect('mail_templates')->with('success', $message);
    // }
    public function update(Request $request, MailTemplate $mailTemplate)
    {
        if (env('APP_FOR') == 'demo') {
            $message = trans('success_messages.you_are_not_authorised');
            return redirect('mail_templates')->with('warning', $message);
        }
        Validator::make($request->all(), [
            'mail_type' => 'required',
            'description' => 'required',
            'mail_header' => 'required',
            'mail_footer' => 'required'
        ])->validate();
        // Convert mail_type to mail_title and transform it for key format
        $mail_title = $request->mail_type; // Keep the original value
        $mail_type_key = strtolower(str_replace(' ', '_', $mail_title)); // Transform into key format
        // Check if another active template exists with the same mail_type
        $check_if_exists = $this->mailTemplate
            ->where('mail_type', $mail_type_key)
            ->where('id', '!=', $mailTemplate->id) // Exclude the current record
            ->whereActive(true)
            ->exists();
        if ($check_if_exists) {
            throw ValidationException::withMessages(['mail_type' => __('Mail Type already exists')]);
        }
        // Update the template with transformed and original values
        $updated_params = $request->only(['description']);
        $updated_params['mail_header'] = $request->input('mail_header', '');
        $updated_params['mail_footer'] = $request->input('mail_footer', '');
        $updated_params['mail_title'] = $mail_title; // Save original value
        $updated_params['mail_type'] = $mail_type_key; // Save transformed value
        $mailTemplate->update($updated_params);
        $message = trans('success_messages.mail_template_updated_succesfully');
        return redirect('mail_templates')->with('success', $message);
    }
    public function toggleStatus(MailTemplate $mailTemplate)
    {
       if (env('APP_FOR')=='demo') {
            $message = trans('success_messages.you_are_not_authorised');
            return redirect('mail_templates')->with('warning', $message);
        }
        $status = $mailTemplate->isActive() ? false: true;
        $mailTemplate->update(['active' => $status]);
        $message = trans('success_messages.mail_template_status_changed_succesfully');
        return redirect('mail_templates')->with('success', $message);
    }
    public function delete(MailTemplate $mailTemplate)
    {
        if (env('APP_FOR')=='demo') {
            $message = trans('success_messages.you_are_not_authorised');
            return redirect('mail_template')->with('warning', $message);
        }
        $mailTemplate->delete();
        $message = trans('success_messages.mail_template_deleted_succesfully');
        return redirect('mail_templates')->with('success', $message);
    }
    public function testMail()
    {
        $page = trans('pages_names.add_mail_template');
        $main_menu = 'settings';
        $sub_menu = 'mail_templates';
        $mail_templates = MailTemplate::where('active', 1)->select('id','mail_type','mail_title')->get();
        return view('admin.master.mailTemplate.test_mail', compact('page', 'main_menu', 'sub_menu','mail_templates'));
    }
    public function sendTestMailOLD(Request $request)
    {
        $validatedData = $request->validate([
            'to_mail' => 'required|email',
            'mail_type' => 'required|string',
        ]);
        // try {
            Mail::getSwiftMailer()->getTransport()->start();
            $toMail = $request->input('to_mail');
            $mail_type = $request->input('mail_type');      
            $template = MailTemplate::where('mail_type', $mail_type)->first();
            if (!$template) {
                throw ValidationException::withMessages(['mail_type' => 'Invalid mail type']);
            }
            $description = $template->description; // HTML content from the database
            $mail_header = $template->mail_header; // HTML content from the database
            $mail_footer = $template->mail_footer; // HTML content from the database
            return view('email.mails.adminTestMail', compact('description','mail_header','mail_footer'));            
            // Send the email
            // Mail::to($toMail)->send(new SendTestMail($description));
            // $message = "Mail credentials are valid! Test email sent to $toMail";
            // return redirect('mail_templates')->with('success', $message);
        // } catch (\Exception $e) {
        //     throw ValidationException::withMessages(['to_mail' => "Invalid Mail Credentials: " . $e->getMessage()]);
        // }
    }
    
    public function sendTestMail(Request $request)
    {
        $validatedData = $request->validate([
            'to_mail' => 'required|email',
            'mail_type' => 'required|string',
        ]);
        try {
            Mail::getSwiftMailer()->getTransport()->start();
            $toMail = $request->input('to_mail');
            $mail_type = $request->input('mail_type');      
            $template = MailTemplate::where('mail_type', $mail_type)->first();
            if (!$template) {
                throw ValidationException::withMessages(['mail_type' => 'Invalid mail type']);
            }
            $description = $template->description ?? '';
            $mailHeader = $template->mail_header ?? '';
            $mailFooter = $template->mail_footer ?? '';            
            // Send the email
            Mail::to($toMail)->send(new SendTestMail($description, $mailHeader, $mailFooter));

            $message = "Mail credentials are valid! Test email sent to $toMail";
            return redirect('mail_templates')->with('success', $message);
        } catch (\Exception $e) {
            throw ValidationException::withMessages(['to_mail' => "Invalid Mail Credentials: " . $e->getMessage()]);
        }
    }
}