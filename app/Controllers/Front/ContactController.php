<?php

declare(strict_types=1);

namespace App\Controllers\Front;

use App\Core\Controller;
use App\Core\Session;
use App\Core\Validator;
use App\Services\ContactService;

class ContactController extends Controller
{
    public function index(): void
    {
        $this->view('front/contact/index', [
            'pageTitle' => t('meta.contact.title'),
        ]);
    }

    public function store(): void
    {
        $input = $this->request->only(['full_name', 'email', 'phone', 'subject', 'message', 'privacy_consent']);

        $validation = Validator::validate($input, [
            'full_name' => 'required|max:150',
            'email' => 'required|email|max:190',
            'phone' => 'max:30',
            'subject' => 'max:190',
            'message' => 'required|min:10|max:3000',
            'privacy_consent' => 'required|in:1',
        ]);

        if (!$validation['valid']) {
            Session::putOldInput($input);
            Session::flash('error', t('contact.flash.invalid'));
            Session::flash('form_errors', $validation['errors']);
            $this->redirect(localized_path('/contact'));
        }

        try {
            (new ContactService())->createMessage($input);
            Session::clearOldInput();
            Session::flash('success', t('contact.flash.success'));
        } catch (\Throwable $e) {
            logger('error', 'Contact store failed', ['error' => $e->getMessage()]);
            Session::putOldInput($input);
            Session::flash('error', t('contact.flash.error'));
        }

        $this->redirect(localized_path('/contact'));
    }
}
