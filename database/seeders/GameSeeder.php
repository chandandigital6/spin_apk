<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $games = [

            /*
            |--------------------------------------------------------------------------
            | 1. SPIN CRUSH
            |--------------------------------------------------------------------------
            */
            [
                'slug' => 'spin-crush',
                'name' => 'SPIN CRUSH',
                'category' => 'Arcade',
                'tag' => 'Featured',
                'version' => '1.0.0',
                'developer' => 'SpinCrash Games',
                'min_android' => 'Android 7.0+',

                'short_description' =>
                    'Fast-paced Android game with referral rewards and daily updates.',

                'description' =>
                    'Explore SPIN CRUSH game details, signup bonus, referral information and installation options.',

                'distribution_type' => 'play_store',

                'play_store_url' =>
                    'https://play.google.com/store/apps',

                'downloads' => '25K+',
                'people_earning' => '8.4K+',
                'rating' => 4.8,

                'referral_code' => 'SPIN100',
                'referral_bonus' => '₹100 Referral Reward',

                'signup_bonus_amount' => 500,
                'signup_bonus_label' => 'New User Signup Bonus',

                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
                'published_at' => now(),
            ],


            /*
            |--------------------------------------------------------------------------
            | 2. Speed Ludo
            |--------------------------------------------------------------------------
            */
            [
                'slug' => 'speed-ludo',
                'name' => 'Speed Ludo',
                'category' => 'Board',
                'tag' => 'Popular',
                'version' => '2.5.0',
                'developer' => 'Speed Games',
                'min_android' => 'Android 7.0+',

                'short_description' =>
                    'Fast Ludo matches with exciting multiplayer gameplay.',

                'description' =>
                    'Play quick Ludo matches with friends and enjoy smooth Android gameplay.',

                'distribution_type' => 'play_store',

                'play_store_url' =>
                    'https://play.google.com/store/apps',

                'downloads' => '18K+',
                'people_earning' => '5K+',
                'rating' => 4.7,

                'referral_code' => 'LUDO200',
                'referral_bonus' => '₹200 Referral Bonus',

                'signup_bonus_amount' => 300,
                'signup_bonus_label' => 'Welcome Signup Bonus',

                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
                'published_at' => now(),
            ],


            /*
            |--------------------------------------------------------------------------
            | 3. Royal Rummy
            |--------------------------------------------------------------------------
            */
            [
                'slug' => 'royal-rummy',
                'name' => 'Royal Rummy',
                'category' => 'Card',
                'tag' => 'Trending',
                'version' => '3.2.1',
                'developer' => 'Royal Play Studio',
                'min_android' => 'Android 8.0+',

                'short_description' =>
                    'Classic card gameplay with tournaments and rewards.',

                'description' =>
                    'Royal Rummy offers smooth card gameplay, tournaments and daily player rewards.',

                'distribution_type' => 'play_store',

                'play_store_url' =>
                    'https://play.google.com/store/apps',

                'downloads' => '52K+',
                'people_earning' => '14K+',
                'rating' => 4.9,

                'referral_code' => 'ROYAL500',
                'referral_bonus' => '₹500 Referral Reward',

                'signup_bonus_amount' => 750,
                'signup_bonus_label' => 'Royal Welcome Bonus',

                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 3,
                'published_at' => now(),
            ],


            /*
            |--------------------------------------------------------------------------
            | 4. Cricket King
            |--------------------------------------------------------------------------
            */
            [
                'slug' => 'cricket-king',
                'name' => 'Cricket King',
                'category' => 'Sports',
                'tag' => 'Hot',
                'version' => '4.1.0',
                'developer' => 'King Sports Studio',
                'min_android' => 'Android 7.0+',

                'short_description' =>
                    'Exciting mobile cricket gameplay with quick matches.',

                'description' =>
                    'Build your cricket team, play quick matches and enjoy exciting tournaments.',

                'distribution_type' => 'play_store',

                'play_store_url' =>
                    'https://play.google.com/store/apps',

                'downloads' => '80K+',
                'people_earning' => '21K+',
                'rating' => 4.8,

                'referral_code' => 'KING250',
                'referral_bonus' => '₹250 Referral Bonus',

                'signup_bonus_amount' => 400,
                'signup_bonus_label' => 'Cricket Starter Bonus',

                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 4,
                'published_at' => now(),
            ],


            /*
            |--------------------------------------------------------------------------
            | 5. Teen Patti Star
            |--------------------------------------------------------------------------
            */
            [
                'slug' => 'teen-patti-star',
                'name' => 'Teen Patti Star',
                'category' => 'Card',
                'tag' => 'Popular',
                'version' => '2.8.4',
                'developer' => 'Star Card Games',
                'min_android' => 'Android 7.0+',

                'short_description' =>
                    'Traditional Teen Patti gameplay with multiplayer tables.',

                'description' =>
                    'Enjoy Teen Patti tables, multiplayer rooms and regular in-game events.',

                'distribution_type' => 'play_store',

                'play_store_url' =>
                    'https://play.google.com/store/apps',

                'downloads' => '120K+',
                'people_earning' => '34K+',
                'rating' => 4.6,

                'referral_code' => 'STAR300',
                'referral_bonus' => '₹300 Referral Reward',

                'signup_bonus_amount' => 600,
                'signup_bonus_label' => 'New Player Bonus',

                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 5,
                'published_at' => now(),
            ],


            /*
            |--------------------------------------------------------------------------
            | 6. Car Racing Pro
            |--------------------------------------------------------------------------
            */
            [
                'slug' => 'car-racing-pro',
                'name' => 'Car Racing Pro',
                'category' => 'Racing',
                'tag' => 'New',
                'version' => '1.9.2',
                'developer' => 'Nitro Games',
                'min_android' => 'Android 8.0+',

                'short_description' =>
                    'High-speed racing game with multiple cars and tracks.',

                'description' =>
                    'Race through challenging tracks, unlock cars and improve your racing skills.',

                'distribution_type' => 'play_store',

                'play_store_url' =>
                    'https://play.google.com/store/apps',

                'downloads' => '42K+',
                'people_earning' => '7.8K+',
                'rating' => 4.5,

                'referral_code' => 'RACE150',
                'referral_bonus' => '₹150 Referral Reward',

                'signup_bonus_amount' => 250,
                'signup_bonus_label' => 'Racing Welcome Bonus',

                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 6,
                'published_at' => now(),
            ],


            /*
            |--------------------------------------------------------------------------
            | 7. Lucky Spin
            |--------------------------------------------------------------------------
            */
            [
                'slug' => 'lucky-spin',
                'name' => 'Lucky Spin',
                'category' => 'Casual',
                'tag' => 'Trending',
                'version' => '3.0.5',
                'developer' => 'Lucky Mobile Games',
                'min_android' => 'Android 7.0+',

                'short_description' =>
                    'Simple spin-based casual game with daily rewards.',

                'description' =>
                    'Play Lucky Spin, unlock daily rewards and explore different game challenges.',

                'distribution_type' => 'play_store',

                'play_store_url' =>
                    'https://play.google.com/store/apps',

                'downloads' => '95K+',
                'people_earning' => '25K+',
                'rating' => 4.7,

                'referral_code' => 'LUCKY100',
                'referral_bonus' => '₹100 Referral Reward',

                'signup_bonus_amount' => 350,
                'signup_bonus_label' => 'Lucky Signup Bonus',

                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 7,
                'published_at' => now(),
            ],


            /*
            |--------------------------------------------------------------------------
            | 8. Battle Warrior
            |--------------------------------------------------------------------------
            */
            [
                'slug' => 'battle-warrior',
                'name' => 'Battle Warrior',
                'category' => 'Action',
                'tag' => 'Action',
                'version' => '5.3.0',
                'developer' => 'Warrior Studios',
                'min_android' => 'Android 9.0+',

                'short_description' =>
                    'Action battle game with missions, weapons and multiplayer mode.',

                'description' =>
                    'Complete missions, unlock weapons and challenge other players in Battle Warrior.',

                'distribution_type' => 'play_store',

                'play_store_url' =>
                    'https://play.google.com/store/apps',

                'downloads' => '150K+',
                'people_earning' => '38K+',
                'rating' => 4.8,

                'referral_code' => 'BATTLE400',
                'referral_bonus' => '₹400 Referral Bonus',

                'signup_bonus_amount' => 800,
                'signup_bonus_label' => 'Warrior Starter Bonus',

                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 8,
                'published_at' => now(),
            ],


            /*
            |--------------------------------------------------------------------------
            | 9. Fantasy Cricket
            |--------------------------------------------------------------------------
            */
            [
                'slug' => 'fantasy-cricket',
                'name' => 'Fantasy Cricket',
                'category' => 'Sports',
                'tag' => 'Top Rated',
                'version' => '2.2.0',
                'developer' => 'Fantasy Sports India',
                'min_android' => 'Android 8.0+',

                'short_description' =>
                    'Create fantasy cricket teams and join exciting contests.',

                'description' =>
                    'Select players, create your fantasy team and participate in cricket contests.',

                'distribution_type' => 'play_store',

                'play_store_url' =>
                    'https://play.google.com/store/apps',

                'downloads' => '210K+',
                'people_earning' => '56K+',
                'rating' => 4.9,

                'referral_code' => 'FANTASY500',
                'referral_bonus' => '₹500 Referral Bonus',

                'signup_bonus_amount' => 1000,
                'signup_bonus_label' => 'Fantasy Signup Bonus',

                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 9,
                'published_at' => now(),
            ],


            /*
            |--------------------------------------------------------------------------
            | 10. Chess Master
            |--------------------------------------------------------------------------
            */
            [
                'slug' => 'chess-master',
                'name' => 'Chess Master',
                'category' => 'Board',
                'tag' => 'Classic',
                'version' => '4.0.1',
                'developer' => 'Master Board Games',
                'min_android' => 'Android 6.0+',

                'short_description' =>
                    'Classic chess game with online and offline modes.',

                'description' =>
                    'Improve your chess skills with different difficulty levels and multiplayer matches.',

                'distribution_type' => 'play_store',

                'play_store_url' =>
                    'https://play.google.com/store/apps',

                'downloads' => '65K+',
                'people_earning' => '9.5K+',
                'rating' => 4.6,

                'referral_code' => 'CHESS150',
                'referral_bonus' => '₹150 Referral Bonus',

                'signup_bonus_amount' => 200,
                'signup_bonus_label' => 'Chess Welcome Bonus',

                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 10,
                'published_at' => now(),
            ],


            /*
            |--------------------------------------------------------------------------
            | 11. Fruit Blast
            |--------------------------------------------------------------------------
            */
            [
                'slug' => 'fruit-blast',
                'name' => 'Fruit Blast',
                'category' => 'Puzzle',
                'tag' => 'Casual',
                'version' => '1.5.7',
                'developer' => 'Fruit Fun Studio',
                'min_android' => 'Android 6.0+',

                'short_description' =>
                    'Colorful puzzle game with hundreds of fun levels.',

                'description' =>
                    'Match fruits, complete puzzle levels and unlock new challenges.',

                'distribution_type' => 'play_store',

                'play_store_url' =>
                    'https://play.google.com/store/apps',

                'downloads' => '35K+',
                'people_earning' => '4.7K+',
                'rating' => 4.4,

                'referral_code' => 'FRUIT100',
                'referral_bonus' => '₹100 Referral Reward',

                'signup_bonus_amount' => 150,
                'signup_bonus_label' => 'Fruit Blast Welcome Bonus',

                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 11,
                'published_at' => now(),
            ],


            /*
            |--------------------------------------------------------------------------
            | 12. Bike Rider 3D
            |--------------------------------------------------------------------------
            */
            [
                'slug' => 'bike-rider-3d',
                'name' => 'Bike Rider 3D',
                'category' => 'Racing',
                'tag' => '3D',
                'version' => '2.1.4',
                'developer' => 'Road King Games',
                'min_android' => 'Android 8.0+',

                'short_description' =>
                    '3D bike racing with challenging tracks and multiple bikes.',

                'description' =>
                    'Ride fast bikes, complete racing missions and unlock powerful motorcycles.',

                'distribution_type' => 'play_store',

                'play_store_url' =>
                    'https://play.google.com/store/apps',

                'downloads' => '72K+',
                'people_earning' => '11K+',
                'rating' => 4.5,

                'referral_code' => 'BIKE250',
                'referral_bonus' => '₹250 Referral Reward',

                'signup_bonus_amount' => 450,
                'signup_bonus_label' => 'Bike Rider Signup Bonus',

                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 12,
                'published_at' => now(),
            ],


            /*
            |--------------------------------------------------------------------------
            | 13. Jungle Adventure
            |--------------------------------------------------------------------------
            */
            [
                'slug' => 'jungle-adventure',
                'name' => 'Jungle Adventure',
                'category' => 'Adventure',
                'tag' => 'Adventure',
                'version' => '3.7.1',
                'developer' => 'Adventure World',
                'min_android' => 'Android 7.0+',

                'short_description' =>
                    'Explore forests, complete missions and discover hidden treasures.',

                'description' =>
                    'Start a jungle adventure with missions, obstacles, rewards and hidden treasures.',

                'distribution_type' => 'play_store',

                'play_store_url' =>
                    'https://play.google.com/store/apps',

                'downloads' => '48K+',
                'people_earning' => '6.9K+',
                'rating' => 4.6,

                'referral_code' => 'JUNGLE300',
                'referral_bonus' => '₹300 Referral Reward',

                'signup_bonus_amount' => 500,
                'signup_bonus_label' => 'Adventure Welcome Bonus',

                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 13,
                'published_at' => now(),
            ],


            /*
            |--------------------------------------------------------------------------
            | 14. Puzzle Mania
            |--------------------------------------------------------------------------
            */
            [
                'slug' => 'puzzle-mania',
                'name' => 'Puzzle Mania',
                'category' => 'Puzzle',
                'tag' => 'Brain Game',
                'version' => '1.8.6',
                'developer' => 'Brain Box Studio',
                'min_android' => 'Android 6.0+',

                'short_description' =>
                    'Brain-training puzzle game with unique daily challenges.',

                'description' =>
                    'Solve puzzles, unlock challenging stages and improve your problem-solving skills.',

                'distribution_type' => 'play_store',

                'play_store_url' =>
                    'https://play.google.com/store/apps',

                'downloads' => '29K+',
                'people_earning' => '3.6K+',
                'rating' => 4.3,

                'referral_code' => 'PUZZLE100',
                'referral_bonus' => '₹100 Referral Reward',

                'signup_bonus_amount' => 200,
                'signup_bonus_label' => 'Puzzle Signup Bonus',

                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 14,
                'published_at' => now(),
            ],


            /*
            |--------------------------------------------------------------------------
            | 15. Super Runner
            |--------------------------------------------------------------------------
            */
            [
                'slug' => 'super-runner',
                'name' => 'Super Runner',
                'category' => 'Arcade',
                'tag' => 'New',
                'version' => '1.2.3',
                'developer' => 'Fast Play Studio',
                'min_android' => 'Android 7.0+',

                'short_description' =>
                    'Fast endless runner with obstacles, missions and rewards.',

                'description' =>
                    'Run through exciting tracks, avoid obstacles and complete daily missions.',

                /*
                 * Fake direct APK example.
                 *
                 * Admin se APK upload hone ke baad
                 * is_active = true kar dena.
                 */
                'distribution_type' => 'apk',

                'downloads' => '15K+',
                'people_earning' => '2.8K+',
                'rating' => 4.4,

                'referral_code' => 'RUNNER150',
                'referral_bonus' => '₹150 Referral Reward',

                'signup_bonus_amount' => 300,
                'signup_bonus_label' => 'Runner Welcome Bonus',

                'is_featured' => false,

                /*
                 * APK upload nahi hai,
                 * isliye inactive.
                 */
                'is_active' => false,

                'sort_order' => 15,
                'published_at' => now(),
            ],

        ];


        /*
        |--------------------------------------------------------------------------
        | Insert / Update Games
        |--------------------------------------------------------------------------
        */

        foreach ($games as $game) {

            Game::updateOrCreate(
                [
                    'slug' => $game['slug'],
                ],
                $game
            );
        }
    }
}
