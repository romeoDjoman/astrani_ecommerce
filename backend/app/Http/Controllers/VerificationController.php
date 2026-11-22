<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\WelcomeEmail;

class VerificationController extends Controller
{
    public function verify(Request $request, $id, $hash)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'Utilisateur introuvable.'], 404);
        }

        if (!hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            return response()->json(['message' => 'Lien de vérification invalide.'], 403);
        }

        // Check if link expired or signature is invalid
        if (!$request->hasValidSignature()) {
            return response()->json([
                'message' => 'Ce lien de vérification a expiré ou est invalide. Veuillez demander un nouvel email d\'activation.',
                'expired' => true,
                'email' => $user->email,
            ], 403);
        }

        if ($user->hasVerifiedEmail()) {
            return response()->json([
                'message' => 'Votre adresse email est déjà vérifiée. Vous pouvez vous connecter à votre compte.',
                'already_verified' => true,
            ], 200);
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));

            // Send official welcome email upon account activation
            try {
                Mail::to($user)->send(new WelcomeEmail($user));
            } catch (\Throwable $e) {
                Log::error('Error sending welcome email after verification: ' . $e->getMessage());
            }
        }

        return response()->json([
            'message' => 'Votre adresse email a été vérifiée avec succès. Bienvenue chez Astrani !',
            'verified' => true,
        ], 200);
    }

    public function resend(Request $request)
    {
        $user = $request->user();

        if (!$user && $request->filled('email')) {
            $user = User::where('email', strtolower(trim($request->email)))->first();
        }

        if (!$user) {
            return response()->json([
                'message' => 'Si un compte correspond à cette adresse, un email de vérification a été envoyé.'
            ], 200);
        }

        if ($user->hasVerifiedEmail()) {
            return response()->json([
                'message' => 'Votre adresse email est déjà vérifiée. Vous pouvez vous connecter directement.',
                'already_verified' => true,
            ], 200);
        }

        try {
            $user->sendEmailVerificationNotification();
        } catch (\Throwable $e) {
            Log::error('Error resending verification email: ' . $e->getMessage());
            return response()->json([
                'message' => 'Erreur lors de l\'envoi de l\'email. Veuillez réessayer dans un instant.'
            ], 500);
        }

        return response()->json([
            'message' => 'Un nouvel email de vérification vient de vous être envoyé. Consultez votre boîte de réception.',
            'sent' => true,
        ], 200);
    }
}
