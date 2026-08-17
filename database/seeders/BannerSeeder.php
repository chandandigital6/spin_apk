<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        Banner::query()->delete();

        Banner::create([
            'badge' => 'NEW APK',

            'title' =>
                'SPIN CRUSH Latest APK',

            'subtitle' =>
                'Download the latest SPIN CRUSH APK, check referral code and start playing.',

            'image' =>
                'https://picsum.photos/seed/spin-crush-desktop/1600/650',

            'mobile_image' =>
                'https://picsum.photos/seed/spin-crush-mobile/1080/1350',

            'url' =>
                '/games/spin-crush',

            'button_text' =>
                'View Game',

            'sort_order' => 1,

            'is_active' => true,
        ]);


        Banner::create([
            'badge' => 'SPECIAL OFFER',

            'title' =>
                'Get Special Game Offers',

            'subtitle' =>
                'Check latest game promotions, referral benefits and APK updates.',

            'image' =>
                'https://picsum.photos/seed/spin-offer-desktop/1600/650',

            'mobile_image' =>
                'https://picsum.photos/seed/spin-offer-mobile/1080/1350',

            'url' =>
                '/games',

            'button_text' =>
                'Explore Games',

            'sort_order' => 2,

            'is_active' => true,
        ]);


        Banner::create([
            'badge' => 'TRENDING',

            'title' =>
                'Trending Android Games',

            'subtitle' =>
                'Explore popular Android game APKs and latest versions.',

            'image' =>
                'https://picsum.photos/seed/trending-games-desktop/1600/650',

            'mobile_image' =>
                'https://picsum.photos/seed/trending-games-mobile/1080/1350',

            'url' =>
                '/games',

            'button_text' =>
                'View All Games',

            'sort_order' => 3,

            'is_active' => true,
        ]);
    }
}

//  php artisan db:seed --class=BannerSeeder
