<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;
use App\Mail\JobMail;

class ContactControllers extends Controller
{
    
    public function send(Request $request){
         
        Mail::to('devfuca@hotmail.com')->send(new ContactMail($request->all()));

        return response()->json([
            'status' =>true,
            'message'=>'Mensagem enviada com sucesso'
        ]);

    }

    public function apply(Request $request){
        Mail::to('devfuca@hotmail.com')->send(new JobMail($request->all()));

        return response()->json([
            'sucess' =>true,
            'message' => 'Candidatura feita'
        ]);

    }
}
