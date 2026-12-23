<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $fillable = ['settings'];

    protected $casts = ['settings' => 'array'];

    public static function defaults(): array
    {
        return [
            'product' => [
                'show_free_delivery' => true,
                'free_delivery_text' => 'Livraison offerte',
                'show_size_guide' => false,
                'whatsapp_enabled' => true,
                'whatsapp_number' => '+33627048985',
                'whatsapp_message' => 'Bonjour ASTRANI, je souhaite commander le produit suivant : {product}, référence {reference}, taille {size}, couleur {color}, au prix de {price}. Pourriez-vous me renseigner sur sa disponibilité ? {url}',
            ],
            'checkout' => [
                'privacy_notice' => 'Vos données sont utilisées uniquement pour traiter votre commande et assurer son suivi.',
                'privacy_url' => '/politique-confidentialite',
            ],
            'contact' => [
                'subjects' => [
                    'Informations sur un produit', 'Disponibilité d’un produit', 'Suivi de commande',
                    'Livraison', 'Retour ou échange', 'Remboursement', 'Réclamation', 'Autre demande',
                ],
                'privacy_notice' => 'Vos données sont traitées uniquement pour répondre à votre demande.',
                'privacy_url' => '/politique-confidentialite',
            ],
        ];
    }

    public static function current(): array
    {
        $setting = static::first();
        return array_replace_recursive(static::defaults(), $setting?->settings ?? []);
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('site_settings'));
        static::deleted(fn () => Cache::forget('site_settings'));
    }
}
