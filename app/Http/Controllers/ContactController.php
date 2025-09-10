<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Mail\ContactMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    /**
     * Display the contact form.
     *
     * @return \Illuminate\View\View
     */
    public function showForm()
    {
        return view('contact');
    }

    /**
     * Handle the contact form submission.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function submitForm(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        try {
            // Save the contact message to the database
            $contact = Contact::create($request->all());

            // Send email to the admin
            // The recipient email is taken from MAIL_USERNAME in .env
            $adminEmail = config('mail.username');

            if ($adminEmail) {
                Mail::to($adminEmail)->send(new ContactMail($contact));
            } else {
                Log::warning('MAIL_USERNAME is not set in .env. Contact form email not sent.');
            }

            return redirect()->back()->with('success', 'Your message has been sent successfully!');
        } catch (\Exception $e) {
            Log::error('Contact form submission failed: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'There was an error sending your message. Please try again later.');
        }
    }
}