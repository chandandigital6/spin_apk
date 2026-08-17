<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function home()
    {
        $games = collect($this->gamesData());
        $featuredGames = $games->take(8);

        return view('frontend.home', [
            'games' => $games,
            'featuredGames' => $featuredGames,
            'banners' => $this->bannerData(),
        ]);
    }

    public function games(Request $request)
    {
        $games = collect($this->gamesData());

        return view('frontend.games.index', [
            'games' => $games,
        ]);
    }

    public function show(string $slug)
    {
        $game = collect($this->gamesData())->firstWhere('slug', $slug);

        abort_unless($game, 404);

        $relatedGames = collect($this->gamesData())
            ->where('category', $game['category'])
            ->where('slug', '!=', $slug)
            ->take(4);

        return view('frontend.games.show', [
            'game' => $game,
            'relatedGames' => $relatedGames,
        ]);
    }

    private function gamesData(): array
    {
        return [
            [
                'slug' => 'spin-crush',
                'name' => 'SPIN CRUSH',
                'category' => 'Arcade',
                'version' => '1.0.0',
                'size' => '38 MB',
                'downloads' => '25K+',
                'earning' => '8.4K+',
                'rating' => '4.8',
                'updated' => '16 Aug 2026',
                'apk' => 'apk/spin-crush.apk',
                'icon' => 'assets/logo.jpeg',
                'emoji' => '🎮',
                'tag' => 'Featured',
                'description' => 'Fast-paced mobile entertainment with a smooth Android experience and community updates.',
                'referral_code' => 'SPIN100',
                'referral_bonus' => '₹100 Welcome Bonus*',
                'min_android' => 'Android 7.0+',
                'developer' => 'SpinCrash Games',
            ],
            [
                'slug' => 'royal-wheel',
                'name' => 'Royal Wheel',
                'category' => 'Casual',
                'version' => '2.2.1',
                'size' => '42 MB',
                'downloads' => '18K+',
                'earning' => '5.2K+',
                'rating' => '4.7',
                'updated' => '15 Aug 2026',
                'apk' => 'apk/royal-wheel.apk',
                'icon' => null,
                'emoji' => '👑',
                'tag' => 'Popular',
                'description' => 'A premium casual game experience with quick rounds and a clean mobile interface.',
                'referral_code' => 'ROYAL50',
                'referral_bonus' => '₹50 Joining Bonus*',
                'min_android' => 'Android 7.0+',
                'developer' => 'Royal Play Studio',
            ],
            [
                'slug' => 'lucky-card',
                'name' => 'Lucky Card',
                'category' => 'Cards',
                'version' => '1.8.3',
                'size' => '31 MB',
                'downloads' => '14K+',
                'earning' => '3.9K+',
                'rating' => '4.6',
                'updated' => '14 Aug 2026',
                'apk' => 'apk/lucky-card.apk',
                'icon' => null,
                'emoji' => '🃏',
                'tag' => 'Trending',
                'description' => 'Card-based mobile entertainment built for simple navigation and fast access.',
                'referral_code' => 'LUCKY88',
                'referral_bonus' => '₹88 Starter Reward*',
                'min_android' => 'Android 6.0+',
                'developer' => 'Lucky Card Labs',
            ],
            [
                'slug' => 'speed-ludo',
                'name' => 'Speed Ludo',
                'category' => 'Board',
                'version' => '3.0.2',
                'size' => '46 MB',
                'downloads' => '32K+',
                'earning' => '7.1K+',
                'rating' => '4.9',
                'updated' => '13 Aug 2026',
                'apk' => 'apk/speed-ludo.apk',
                'icon' => null,
                'emoji' => '🎲',
                'tag' => 'Top',
                'description' => 'A fast board-game style experience designed for Android phones and tablets.',
                'referral_code' => 'LUDO200',
                'referral_bonus' => '₹200 Referral Reward*',
                'min_android' => 'Android 7.0+',
                'developer' => 'Speed Board Games',
            ],
            [
                'slug' => 'cricket-master',
                'name' => 'Cricket Master',
                'category' => 'Sports',
                'version' => '1.4.0',
                'size' => '58 MB',
                'downloads' => '21K+',
                'earning' => '6.0K+',
                'rating' => '4.7',
                'updated' => '12 Aug 2026',
                'apk' => 'apk/cricket-master.apk',
                'icon' => null,
                'emoji' => '🏏',
                'tag' => 'New',
                'description' => 'Cricket-themed mobile fun with quick matches and a responsive Android layout.',
                'referral_code' => 'CRICKET11',
                'referral_bonus' => '₹111 Game Bonus*',
                'min_android' => 'Android 8.0+',
                'developer' => 'Master Sports Apps',
            ],
            [
                'slug' => 'teen-patti-max',
                'name' => 'Teen Patti Max',
                'category' => 'Cards',
                'version' => '4.1.2',
                'size' => '49 MB',
                'downloads' => '29K+',
                'earning' => '6.8K+',
                'rating' => '4.8',
                'updated' => '11 Aug 2026',
                'apk' => 'apk/teen-patti-max.apk',
                'icon' => null,
                'emoji' => '🂡',
                'tag' => 'Hot',
                'description' => 'A polished card-game listing ready for your real APK, screenshots and verified app details.',
                'referral_code' => 'PATTI500',
                'referral_bonus' => '₹500 Referral Offer*',
                'min_android' => 'Android 7.0+',
                'developer' => 'Max Card Studio',
            ],
            [
                'slug' => 'color-rush',
                'name' => 'Color Rush',
                'category' => 'Arcade',
                'version' => '1.2.5',
                'size' => '27 MB',
                'downloads' => '11K+',
                'earning' => '2.7K+',
                'rating' => '4.5',
                'updated' => '10 Aug 2026',
                'apk' => 'apk/color-rush.apk',
                'icon' => null,
                'emoji' => '🌈',
                'tag' => 'Fresh',
                'description' => 'Lightweight arcade-style mobile entertainment with colorful quick-play sessions.',
                'referral_code' => 'COLOR25',
                'referral_bonus' => '₹25 Starter Bonus*',
                'min_android' => 'Android 6.0+',
                'developer' => 'Rush Arcade',
            ],
            [
                'slug' => 'goal-champion',
                'name' => 'Goal Champion',
                'category' => 'Sports',
                'version' => '2.0.6',
                'size' => '54 MB',
                'downloads' => '17K+',
                'earning' => '4.4K+',
                'rating' => '4.6',
                'updated' => '9 Aug 2026',
                'apk' => 'apk/goal-champion.apk',
                'icon' => null,
                'emoji' => '⚽',
                'tag' => 'Popular',
                'description' => 'Football-inspired Android entertainment presented in a clean modern experience.',
                'referral_code' => 'GOAL99',
                'referral_bonus' => '₹99 Welcome Reward*',
                'min_android' => 'Android 7.0+',
                'developer' => 'Goal Sports Studio',
            ],
            [
                'slug' => 'puzzle-zone',
                'name' => 'Puzzle Zone',
                'category' => 'Puzzle',
                'version' => '1.6.9',
                'size' => '24 MB',
                'downloads' => '9K+',
                'earning' => '2.2K+',
                'rating' => '4.4',
                'updated' => '8 Aug 2026',
                'apk' => 'apk/puzzle-zone.apk',
                'icon' => null,
                'emoji' => '🧩',
                'tag' => 'Lite',
                'description' => 'A compact puzzle listing with fast loading, simple controls and a small APK footprint.',
                'referral_code' => 'PUZZLE20',
                'referral_bonus' => '₹20 New User Bonus*',
                'min_android' => 'Android 6.0+',
                'developer' => 'Puzzle Zone Studio',
            ],
            [
                'slug' => 'jackpot-arena',
                'name' => 'Jackpot Arena',
                'category' => 'Casual',
                'version' => '2.7.4',
                'size' => '44 MB',
                'downloads' => '23K+',
                'earning' => '5.7K+',
                'rating' => '4.7',
                'updated' => '7 Aug 2026',
                'apk' => 'apk/jackpot-arena.apk',
                'icon' => null,
                'emoji' => '🏆',
                'tag' => 'Featured',
                'description' => 'A premium casual-game listing designed to showcase downloads, stats and community links.',
                'referral_code' => 'ARENA150',
                'referral_bonus' => '₹150 Joining Reward*',
                'min_android' => 'Android 7.0+',
                'developer' => 'Arena Mobile',
            ],
        ];
    }

    private function bannerData(): array
    {
        return [
            [
                'image' => 'https://picsum.photos/seed/spincrashapk-new/1600/600',
                'url' => route('games.show', 'spin-crush'),
                'badge' => 'NEW APK',
                'title' => 'SPIN CRUSH Latest APK',
                'subtitle' => 'New version, referral code and direct APK download.',
                'button' => 'View Game',
            ],
            [
                'image' => 'https://picsum.photos/seed/spincrashapk-offer/1600/600',
                'url' => route('games.show', 'speed-ludo'),
                'badge' => 'SPECIAL OFFER',
                'title' => 'Speed Ludo Referral Offer',
                'subtitle' => 'Limited-time dummy promotion banner for your homepage.',
                'button' => 'Check Offer',
            ],
            [
                'image' => 'https://picsum.photos/seed/spincrashapk-trending/1600/600',
                'url' => route('games.show', 'cricket-master'),
                'badge' => 'TRENDING',
                'title' => 'Cricket Master New Update',
                'subtitle' => 'Promote any new APK or update from this banner slider.',
                'button' => 'Open Details',
            ],
        ];
    }
}
