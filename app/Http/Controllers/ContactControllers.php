<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;

class ContactControllers extends Controller
{
    // 
    // public function send(Request $request){
         
    //     Mail::to('gildofuca@gmail.com')->send(new ContactMail($request->all()));

    //     return response()->json([
    //         'success' =>true,
    //         'message'=>'Mensagem enviada com sucesso'
    //     ]);

    // }
}
