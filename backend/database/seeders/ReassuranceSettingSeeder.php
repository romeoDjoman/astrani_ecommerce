<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ReassuranceSetting;

class ReassuranceSettingSeeder extends Seeder
{
    public function run(): void
    {
        ReassuranceSetting::truncate();
        ReassuranceSetting::create([
            'features_data' => [
                'fr' => [
                    [
                        'icon' => 'Truck',
                        'title' => 'Fabrication & livraison',
                        'description' => 'Production et livraison en 3 semaines maximum.'
                    ],
                    [
                        'icon' => 'ShieldCheck',
                        'title' => 'Paiement Sécurisé',
                        'description' => 'Transactions protégées à 100 %.'
                    ],
                    [
                        'icon' => 'Headphones',
                        'title' => 'Service Client',
                        'description' => 'Assistance disponible 6j/7.'
                    ]
                ],
                'en' => [
                    [
                        'icon' => 'Truck',
                        'title' => 'Manufacturing & Delivery',
                        'description' => 'Production and delivery within 3 weeks maximum.'
                    ],
                    [
                        'icon' => 'ShieldCheck',
                        'title' => 'Secure Payment',
                        'description' => '100% protected transactions.'
                    ],
                    [
                        'icon' => 'Headphones',
                        'title' => 'Customer Service',
                        'description' => 'Support available 6 days/7.'
                    ]
                ]
            ]
        ]);
    }
}
