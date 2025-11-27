<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function show()
    {
        return view('frontend.contact');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|min:10|max:5000',
        ]);

        // Log the contact message
        \Log::info('Contact form submitted', $data);

        // Optional: send email via Gmail
        // Mail::to(config('mail.from.address'))->send(new \App\Mail\ContactMail($data));

        return redirect()->route('contact')->with('success', 'Thank you! Your message has been sent.');
    }
}