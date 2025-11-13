<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function showForm()
    {
        return view('contact.form');
    }

    public function submitForm(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:contacts',
            'message' => 'required|string',
        ]);

        $contact = Contact::create($validatedData);
        return redirect()->back()->with('success', 'Your message has been sent successfully!');
    }
}
