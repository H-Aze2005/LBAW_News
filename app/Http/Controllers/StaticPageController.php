<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\ContactFormMail;

class StaticPageController extends Controller
{
    public function mainFeatures()
    {
        return view('pages.static.mainfeatures');
    }

    public function aboutUs()
    {
        return view('pages.static.aboutUs');
    }

    public function contacts()
    {
        return view('pages.static.contacts');
    }

    public function submitContactForm(Request $request)
    {
        Log::info('Contact form submission started', [
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);

        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'subject' => 'required|string|max:255',
                'message' => 'required|string|max:5000',
            ]);

            Log::info('Contact form validation passed', [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'subject' => $validated['subject'],
                'message_length' => strlen($validated['message'])
            ]);

            // Check mail configuration
            Log::info('Mail configuration', [
                'driver' => config('mail.default'),
                'from_address' => config('mail.from.address'),
                'from_name' => config('mail.from.name'),
            ]);

            // Create the mailable instance
            $mailable = new ContactFormMail(
                $validated['name'],
                $validated['email'],
                $validated['subject'],
                $validated['message']
            );

            Log::info('Mailable instance created successfully', [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'email_is_valid' => filter_var($validated['email'], FILTER_VALIDATE_EMAIL) !== false
            ]);

            // Send the email
            Mail::to('real.news.hive@gmail.com')->send($mailable);

            Log::info('Email sent successfully to real.news.hive@gmail.com');

            return redirect()->back()->with('success', 'Your message has been sent successfully! We will get back to you soon.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('Contact form validation failed', [
                'errors' => $e->errors()
            ]);
            throw $e;
        } catch (\Exception $e) {
            Log::error('Contact form email sending failed', [
                'error_message' => $e->getMessage(),
                'error_code' => $e->getCode(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
                'stack_trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->with('error', 'There was an error sending your message. Please try again later.')
                ->withInput();
        }
    }
}
