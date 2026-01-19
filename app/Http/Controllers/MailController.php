<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;

class MailController extends Controller{
    //
    function sendEmail(){
       $to="prakash.kexlin@gmail.com";
       $msg = "Dummy Email";
       $subject= "Code Step by Step";
        Mail::to($to)->send(new WelcomeEmail($msg,$subject));
    }



}
