<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

/**
 * ContactController
 * Controller for Contact page and form submission
 * وحدة تحكم لصفحة الاتصال وإرسال النموذج
 */
class ContactController extends Controller
{
    /**
     * Show contact page
     * عرض صفحة الاتصال
     */
    public function index()
    {
        return view('contact');
    }

    /**
     * Handle contact form submission
     * معالجة إرسال نموذج الاتصال
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        try {
            // Send email to admin
            // إرسال بريد إلكتروني للمدير
            $adminEmail = config('mail.admin_email', env('ADMIN_EMAIL', 'admin@symarket.com'));

            $messageBody = sprintf(
                "%s: %s\n%s: %s\n%s: %s\n\n%s:\n%s",
                __('messages.contact.mail_name'),
                $validated['name'],
                __('messages.contact.mail_email'),
                $validated['email'],
                __('messages.contact.mail_subject'),
                $validated['subject'],
                __('messages.contact.mail_message'),
                $validated['message']
            );

            Mail::raw(
                $messageBody,
                function ($message) use ($validated, $adminEmail) {
                    $message->to($adminEmail)
                        ->subject(__('messages.contact.subject_prefix') . $validated['subject'])
                        ->replyTo($validated['email'], $validated['name']);
                }
            );

            return back()->with('success', __('messages.notifications.contact_thanks'));
        } catch (\Exception $e) {
            return back()->with('error', __('messages.contact.error'))->withInput();
        }
    }
}
