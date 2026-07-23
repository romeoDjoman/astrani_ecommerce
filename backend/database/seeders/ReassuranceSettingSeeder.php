<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ReassuranceSetting;

class ReassuranceSettingSeeder extends Seeder
{
    public function run(): void
    {
        ReassuranceSetting::firstOrCreate(
            ['id' => 1],
            [
                'features_data' => [
                    [
                        'icon' => 'Truck',
                        'title' => 'Fabrication et livraison',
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
                ]
            ]
        );
    }
}
