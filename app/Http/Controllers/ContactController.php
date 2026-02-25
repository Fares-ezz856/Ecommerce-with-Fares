<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function show(){
        return view('contact.contact');
    }
    public function insert(Request $request){
        $request->validate([
            'name'=>'string|required|max:30',
            'email'=>'required|email',
            'message'=>'required',
        ]);
        $contact=Contact::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'message'=>$request->message,
        ]);
        Mail::to($request->email)->send(new ContactMail());
        return redirect()->back()->with('success','Your message was sent');

    }
}
