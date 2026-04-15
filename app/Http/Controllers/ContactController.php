<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string',
            'message' => 'required|string|min:10',
        ]);

        // For now, just return success
        // Later, you can send email:
        // Mail::to('support@look.tech')->send(new ContactFormMail($validated));

        return back()->with('success', 'Thank you! We\'ll get back to you soon.');
    }
}
