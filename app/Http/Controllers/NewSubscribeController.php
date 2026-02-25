<?php

namespace App\Http\Controllers;

use App\Mail\SettingMail;
use App\Models\NewSubscribe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class NewSubscribeController extends Controller
{
    public function sendmail(Request $request){
        $request->validate([
            'email'=>'email|unique:new_subscribes,email',
        ]);
        $mails=NewSubscribe::create([
            'email'=>$request->email,
        ]);
        Mail::to($request->email)->send(new SettingMail() );
        Session::flash('success','Your message were sent');
        return redirect()->back();
    }
}
