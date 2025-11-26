<?php

namespace App\Http\Controllers;

use App\Mail\ContactFormMail;
use Illuminate\Support\Facades\Mail;

public function send(Request $request)
{
    $request->validate([
        'name'=>'required|string|max:255',
        'email'=>'required|email|max:255',
        'message'=>'required|string',
    ]);

    $data = $request->only('name','email','message');

    Mail::to('gioangelotabo77@gmail.com')->send(new ContactFormMail($data));

    return back()->with('success', 'Your message has been sent successfully!');
}
