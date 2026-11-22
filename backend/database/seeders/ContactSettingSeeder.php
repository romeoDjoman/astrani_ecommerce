<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ContactSetting;

class ContactSettingSeeder extends Seeder
{
    public function run(): void
    {
        $setting = ContactSetting::first() ?? new ContactSetting();

        $headerData = [
            'fr' => [
                'subtitle' => "Nous sommes à votre écoute pour toute question ou demande d'information.",
                'title_start' => 'Contactez',
                'title_italic' => '-nous',
            ],
            'en' => [
                'subtitle' => 'We are at your service for any questions or inquiries.',
                'title_start' => 'Contact',
                'title_italic' => 'Us',
            ]
        ];

        $formData = [
            'fr' => [
                'title' => 'Envoyez-nous un message',
                'description' => 'Remplissez le formulaire ci-dessous et nous vous répondrons dans les plus brefs délais.',
                'name_label' => 'Nom complet',
                'email_label' => 'Adresse email',
                'subject_label' => 'Sujet',
                'message_label' => 'Message',
                'button_text' => 'Envoyer le message',
            ],
            'en' => [
                'title' => 'Send us a message',
                'description' => 'Fill out the form below and our team will get back to you shortly.',
                'name_label' => 'Full Name',
                'email_label' => 'Email Address',
                'subject_label' => 'Subject',
                'message_label' => 'Message',
                'button_text' => 'Send Message',
            ]
        ];

        $contactDetails = [
            'fr' => [
                'description' => 'Vous pouvez également nous joindre via nos coordonnées directes.',
                'phone_title' => 'Téléphone & WhatsApp',
                'phone_number' => '+33 6 27 04 99 85',
                'email_title' => 'Email',
                'email_address' => 'contact@group-astrani.com',
                'address_title' => 'Adresse',
                'address_text' => "Abidjan, Côte d'Ivoire",
            ],
            'en' => [
                'description' => 'You can also reach us directly through our atelier contacts.',
                'phone_title' => 'Phone & WhatsApp',
                'phone_number' => '+33 6 27 04 99 85',
                'email_title' => 'Email',
                'email_address' => 'contact@group-astrani.com',
                'address_title' => 'Address',
                'address_text' => "Abidjan, Côte d'Ivoire",
            ]
        ];

        $setting->setTranslations('header_data', $headerData);
        $setting->setTranslations('form_data', $formData);
        $setting->setTranslations('contact_details', $contactDetails);
        $setting->save();
    }
}
