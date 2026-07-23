<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use App\Mail\ContactMessageMail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Veuillez remplir correctement tous les champs obligatoires.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            Mail::to('contact@group-astrani.com')->send(new ContactMessageMail($request->all()));
            
            return response()->json([
                'message' => 'Votre message a bien été envoyé à notre équipe. Nous vous répondrons dans les plus brefs délais.'
            ], 200);
        } catch (\Exception $e) {
            // Log the error if necessary
            // \Log::error('Erreur envoi email contact: ' . $e->getMessage());
            return response()->json([
                'message' => 'Une erreur est survenue lors de l\'envoi de votre message. Veuillez réessayer plus tard.'
            ], 500);
        }
    }
}
