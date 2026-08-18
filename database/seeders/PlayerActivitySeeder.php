<?php

namespace Database\Seeders;

use App\Models\PlayerActivity;
use Illuminate\Database\Seeder;

class PlayerActivitySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'player_name' => 'Aman',
                'city' => 'Kanpur',
                'amount' => 420,
            ],
            [
                'player_name' => 'Rohit',
                'city' => 'Lucknow',
                'amount' => 680,
            ],
            [
                'player_name' => 'Sahil',
                'city' => 'Delhi',
                'amount' => 950,
            ],
            [
                'player_name' => 'Vikas',
                'city' => 'Noida',
                'amount' => 510,
            ],
            [
                'player_name' => 'Ankit',
                'city' => 'Jaipur',
                'amount' => 760,
            ],
            [
                'player_name' => 'Rahul',
                'city' => 'Bhopal',
                'amount' => 1120,
            ],
            [
                'player_name' => 'Arjun',
                'city' => 'Indore',
                'amount' => 390,
            ],
            [
                'player_name' => 'Mohit',
                'city' => 'Prayagraj',
                'amount' => 840,
            ],
        ];

        foreach (
            $items as $index => $item
        ) {
            PlayerActivity::updateOrCreate(
                [
                    'player_name' =>
                        $item['player_name'],

                    'city' =>
                        $item['city'],
                ],
                [
                    'amount' =>
                        $item['amount'],

                    'label' =>
                        'Demo activity',

                    'status_text' =>
                        'Online',

                    'is_online' =>
                        true,

                    'is_active' =>
                        true,

                    'sort_order' =>
                        $index + 1,

                    'occurred_at' =>
                        now()->subMinutes(
                            ($index + 1) * 5
                        ),
                ]
            );
        }
    }
}
