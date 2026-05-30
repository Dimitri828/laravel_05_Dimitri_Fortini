<?php

namespace App\Http\Controllers;

use App\Mail\RegisterMail;
use Illuminate\Support\Facades\Mail;


use Illuminate\Http\Request;

class PublicController extends Controller
{
   public function homepage() {
    return view('welcome');
}
    public function register(){
        return view("register");
    }

    public function send(Request $request){
        // dd($request->all());
     $registerMail= [
        "name"=> $request->input("name"),
        "mail"=> $request->input("mail"),
        ] ;
        Mail::to("staff@giocaconnoi.com")->send(new RegisterMail($registerMail));

        return redirect()->back()->with("message","La registrazione è avvenuta correttamente,riceverai una mail al più presto");
    }
}
