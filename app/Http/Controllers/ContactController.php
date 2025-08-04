<?php

namespace App\Http\Controllers;

use App\Mail\ContactAdminMail;
use App\Models\Contact;
use Illuminate\Http\Request;
use App\Mail\ContactUserMail;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function contact(Request $request)
    {
        $validatedata = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'message' => 'required|string'

        ]);

        $contact = Contact::create($validatedata);

        Mail::to($validatedata['email'])->send(new ContactUserMail($validatedata));

        Mail::to(env('ADMIN_EMAIL'))->send(new ContactAdminMail($validatedata));
        return response()->json([

            'status' => true,
            'message' => 'Thank you for Contacting us!',
            'data' => $contact
        ], 201);
    }
}
