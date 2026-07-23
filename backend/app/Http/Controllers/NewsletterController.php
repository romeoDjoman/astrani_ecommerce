<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NewsletterSubscriber;
use Illuminate\Support\Facades\Validator;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'L\'adresse e-mail est invalide.'
            ], 400);
        }

        $email = strtolower(trim($request->email));

        $exists = NewsletterSubscriber::where('email', $email)->exists();
        if ($exists) {
            return response()->json([
                'message' => 'Cette adresse e-mail est déjà inscrite à notre newsletter.'
            ], 409);
        }

        NewsletterSubscriber::create([
            'email' => $email,
        ]);

        return response()->json([
            'message' => 'Merci ! Votre inscription à la newsletter a bien été enregistrée.'
        ], 201);
    }
}
