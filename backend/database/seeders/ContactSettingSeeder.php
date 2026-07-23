<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ContactSetting;

class ContactSettingSeeder extends Seeder
{
    public function run(): void
    {
        ContactSetting::create([
            'header_data' => [
                'subtitle' => 'Service Client',
                'title_start' => 'Contactez-',
                'title_italic' => 'Nous',
            ],
            'form_data' => [
                'title' => 'Envoyez-nous un message',
                'name_label' => 'Votre Nom',
                'email_label' => 'Votre Email',
                'subject_label' => 'Sujet',
                'message_label' => 'Votre Message',
                'button_text' => 'Envoyer le message',
            ],
            'contact_details' => [
                'description' => "La Maison ASTRANI est à votre entière disposition pour répondre à vos questions, vous accompagner dans le choix de vos créations, ou pour toute demande d'assistance.",
                'phone_title' => 'Téléphone / WhatsApp',
                'phone_number' => '+225 01 03 06 86 05',
                'email_title' => 'Email',
                'email_address' => 'contact@group-astrani.com',
                'address_title' => 'Atelier & Siège',
                'address_text' => "Yopougon Lokoa\nAbidjan, Côte d'Ivoire",
            ]
        ]);
    }
}
