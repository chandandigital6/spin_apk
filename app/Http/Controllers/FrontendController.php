<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Game;
use Illuminate\Http\Request;
use App\Models\PlayerActivity;

class FrontendController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Home
    |--------------------------------------------------------------------------
    */

    public function home()
    {
        $featuredGames = Game::query()
            ->active()
            ->featured()
            ->orderBy('sort_order')
            ->latest('id')
            ->take(8)
            ->get();

        /*
         * Agar featured mark nahi kiya
         * ho to latest active games.
         */
        if ($featuredGames->isEmpty()) {
            $featuredGames =
                Game::query()
                    ->active()
                    ->orderBy('sort_order')
                    ->latest('id')
                    ->take(8)
                    ->get();
        }

        $banners = Banner::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();


             /*
    |--------------------------------------------------------------------------
    | Player Activities
    |--------------------------------------------------------------------------
    */

    $playerActivities =
        PlayerActivity::query()
            ->active()
            ->orderBy('sort_order')
            ->latest('occurred_at')
            ->take(20)
            ->get();

        return view(
            'frontend.home',
            compact(
                'featuredGames',
                'banners',
                'playerActivities'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | All Games
    |--------------------------------------------------------------------------
    */

   public function games(Request $request)
{
    /*
    |--------------------------------------------------------------------------
    | Filters
    |--------------------------------------------------------------------------
    */

    $search = trim((string) $request->get('q', ''));
    $category = trim((string) $request->get('category', ''));
    $sort = (string) $request->get('sort', 'default');


    /*
    |--------------------------------------------------------------------------
    | Games Query
    |--------------------------------------------------------------------------
    */

    $query = Game::query()
        ->active();


    /*
    |--------------------------------------------------------------------------
    | Search
    |--------------------------------------------------------------------------
    |
    | Search:
    | - Name
    | - Category
    | - Developer
    | - Referral Code
    | - Description
    | - Short Description
    | - Tag
    |
    */

    if ($search !== '') {

        $query->where(function ($q) use ($search) {

            $q->where('name', 'like', '%' . $search . '%')
                ->orWhere('category', 'like', '%' . $search . '%')
                ->orWhere('developer', 'like', '%' . $search . '%')
                ->orWhere('referral_code', 'like', '%' . $search . '%')
                ->orWhere('tag', 'like', '%' . $search . '%')
                ->orWhere('short_description', 'like', '%' . $search . '%')
                ->orWhere('description', 'like', '%' . $search . '%');

        });
    }


    /*
    |--------------------------------------------------------------------------
    | Category Filter
    |--------------------------------------------------------------------------
    */

    if ($category !== '') {

        $query->where(
            'category',
            $category
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Sorting
    |--------------------------------------------------------------------------
    */

    switch ($sort) {

        case 'rating':

            $query->orderByDesc('rating')
                ->orderBy('sort_order')
                ->latest('id');

            break;


        case 'az':

            $query->orderBy('name', 'asc');

            break;


        case 'za':

            $query->orderBy('name', 'desc');

            break;


        case 'newest':

            $query->latest('id');

            break;


        default:

            $query->orderBy('sort_order', 'asc')
                ->latest('id');

            break;
    }


    /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    */

    $games = $query
        ->paginate(20)
        ->withQueryString();


    /*
    |--------------------------------------------------------------------------
    | All Categories
    |--------------------------------------------------------------------------
    |
    | IMPORTANT:
    | Categories current page se nahi,
    | complete active games table se aayengi.
    |
    */

    $categories = Game::query()
        ->active()
        ->whereNotNull('category')
        ->where('category', '!=', '')
        ->distinct()
        ->orderBy('category')
        ->pluck('category');


    /*
    |--------------------------------------------------------------------------
    | Counts
    |--------------------------------------------------------------------------
    */

    $totalGames = Game::query()
        ->active()
        ->count();


    return view(
        'frontend.games.index',
        compact(
            'games',
            'categories',
            'search',
            'category',
            'sort',
            'totalGames'
        )
    );
}

    /*
    |--------------------------------------------------------------------------
    | Details
    |--------------------------------------------------------------------------
    */

    public function show(Game $game)
    {
        abort_unless(
            $game->is_active,
            404
        );

        $relatedGames =
            Game::query()
                ->active()
                ->where(
                    'category',
                    $game->category
                )
                ->where(
                    'id',
                    '!=',
                    $game->id
                )
                ->orderBy('sort_order')
                ->take(4)
                ->get();

        return view(
            'frontend.games.show',
            compact(
                'game',
                'relatedGames'
            )
        );
    }



    /*
|--------------------------------------------------------------------------
| Terms & Conditions
|--------------------------------------------------------------------------
*/

public function terms()
{
    $page = [
        'title' => 'Terms & Conditions',

        'meta_description' =>
            'Read the Terms and Conditions for using SPINCRASHAPK, including APK downloads, third-party links, referral information and user responsibilities.',

        'updated_at' => '18 August 2026',

        'intro' =>
            'Welcome to SPINCRASHAPK. By accessing or using this website, you agree to the following Terms and Conditions. Please read them carefully before using our services.',

        'sections' => [

            [
                'title' => '1. About SPINCRASHAPK',

                'content' => [
                    'SPINCRASHAPK is an Android game discovery and information platform that may provide game details, referral information, third-party links, Play Store links and direct APK download options.',
                    'We may add, remove, update or modify games, offers, links and other website content at any time without prior notice.',
                ],
            ],

            [
                'title' => '2. Acceptance of Terms',

                'content' => [
                    'By accessing this website, browsing game listings, downloading APK files or using any external links available on SPINCRASHAPK, you agree to these Terms and Conditions.',
                    'If you do not agree with these terms, you should stop using the website.',
                ],
            ],

            [
                'title' => '3. APK Downloads',

                'content' => [
                    'Some games may be provided as direct APK downloads while others may redirect users to the Google Play Store or another official distribution page.',
                    'Users are responsible for reviewing the permissions, source and suitability of any APK before installing it on their device.',
                    'SPINCRASHAPK does not guarantee that every APK will be compatible with every Android device or Android version.',
                ],
            ],

            [
                'title' => '4. Play Store and External Links',

                'content' => [
                    'Some buttons on our website may redirect users to Google Play Store, Telegram or other third-party websites and services.',
                    'These external websites operate independently from SPINCRASHAPK and may have their own terms, privacy policies and rules.',
                    'We are not responsible for the content, availability or practices of third-party websites.',
                ],
            ],

            [
                'title' => '5. Referral Codes and Bonuses',

                'content' => [
                    'Referral codes, signup bonuses, joining rewards and promotional amounts displayed on the website are provided for informational purposes.',
                    'Actual eligibility, amount, validity and payment of any bonus depend on the relevant game or service provider.',
                    'Offers may change, expire or be withdrawn without prior notice.',
                ],
            ],

            [
                'title' => '6. Downloads, Earnings and Ratings',

                'content' => [
                    'Download counts, people earning figures, ratings or similar statistics may be displayed for informational or promotional purposes.',
                    'Where such information is marked as sample, demo or estimated, it should not be treated as independently verified data.',
                    'Users should verify important information directly with the applicable game or service provider.',
                ],
            ],

            [
                'title' => '7. User Responsibilities',

                'content' => [
                    'You agree to use this website only for lawful purposes.',
                    'You must not attempt to damage, interfere with, overload or gain unauthorized access to the website, server or connected systems.',
                    'You are responsible for maintaining the security of your own device and accounts.',
                ],
            ],

            [
                'title' => '8. Intellectual Property',

                'content' => [
                    'The SPINCRASHAPK website design, branding and original website content may not be copied, reproduced or redistributed without permission.',
                    'Game names, logos, trademarks and third-party intellectual property belong to their respective owners.',
                ],
            ],

            [
                'title' => '9. Disclaimer',

                'content' => [
                    'SPINCRASHAPK provides information and download access on an as-available basis.',
                    'We do not guarantee uninterrupted availability, complete accuracy, compatibility or error-free operation of the website or third-party games.',
                    'Users should independently evaluate any game or application before installation or use.',
                ],
            ],

            [
                'title' => '10. Limitation of Liability',

                'content' => [
                    'To the extent permitted by applicable law, SPINCRASHAPK will not be responsible for losses arising from use of third-party games, external services, APK installation, account issues or reliance on promotional information displayed on the website.',
                ],
            ],

            [
                'title' => '11. Changes to These Terms',

                'content' => [
                    'We may update these Terms and Conditions when required. The latest revision date will be displayed on this page.',
                    'Continued use of the website after changes means you accept the updated terms.',
                ],
            ],

            [
                'title' => '12. Contact & Support',

                'content' => [
                    'If you have questions regarding these Terms and Conditions, you can contact our customer support through Telegram.',
                ],

                'support_url' =>
                    'https://t.me/spincrashapksupport',
            ],

        ],
    ];

    return view(
        'frontend.legal.terms',
        compact('page')
    );
}


/*
|--------------------------------------------------------------------------
| Privacy Policy
|--------------------------------------------------------------------------
*/

public function privacy()
{
    $page = [
        'title' => 'Privacy Policy',

        'meta_description' =>
            'Read the SPINCRASHAPK Privacy Policy to understand what information may be collected and how it is used when you browse games, download APKs or access third-party links.',

        'updated_at' => '18 August 2026',

        'intro' =>
            'This Privacy Policy explains how SPINCRASHAPK may collect, use and protect information when you visit our website, browse games, download APK files or use external links.',

        'sections' => [

            [
                'title' => '1. Information We May Collect',

                'content' => [
                    'When you use SPINCRASHAPK, basic technical information may be collected automatically, such as your browser type, device type, operating system, IP address, referring page and website usage information.',
                    'If you contact customer support, we may receive information you voluntarily provide in your message.',
                ],
            ],

            [
                'title' => '2. Information We Do Not Intentionally Request',

                'content' => [
                    'SPINCRASHAPK does not require users to provide banking passwords, card PINs, OTPs or other highly sensitive account credentials through the public website.',
                    'Never send such sensitive information through Telegram support or any public contact channel.',
                ],
            ],

            [
                'title' => '3. How Information May Be Used',

                'content' => [
                    'Information may be used to operate and improve the website, understand website traffic, troubleshoot technical issues, respond to support requests and improve game discovery.',
                    'We may also use aggregated information to understand which pages, games or features are most useful to visitors.',
                ],
            ],

            [
                'title' => '4. APK Downloads',

                'content' => [
                    'When you download an APK directly from SPINCRASHAPK, the server or hosting provider may record technical request information such as time, IP address, browser and requested file.',
                    'The downloaded application may have its own separate privacy policy and data practices. Users should review the application provider’s privacy information before use.',
                ],
            ],

            [
                'title' => '5. Third-Party Links',

                'content' => [
                    'SPINCRASHAPK may contain links to Google Play Store, Telegram and other third-party services.',
                    'Once you leave our website, your activity is governed by the privacy policy of the third-party service.',
                    'SPINCRASHAPK does not control how external services collect or use information.',
                ],
            ],

            [
                'title' => '6. Cookies and Similar Technologies',

                'content' => [
                    'The website may use cookies, local storage or similar technologies for functionality, preferences, security or analytics.',
                    'Your browser may allow you to block or delete cookies, although some website features may work differently after doing so.',
                ],
            ],

            [
                'title' => '7. Analytics',

                'content' => [
                    'We may use website analytics tools to understand general visitor activity, page performance and website usage.',
                    'Where third-party analytics services are used, they may process technical information according to their own privacy policies.',
                ],
            ],

            [
                'title' => '8. Data Security',

                'content' => [
                    'We take reasonable measures to protect information handled through the website.',
                    'However, no website, internet transmission or electronic storage method can be guaranteed to be completely secure.',
                ],
            ],

            [
                'title' => '9. Data Retention',

                'content' => [
                    'Technical logs or support information may be retained only for as long as reasonably needed for security, troubleshooting, legal or operational purposes.',
                ],
            ],

            [
                'title' => '10. Children’s Privacy',

                'content' => [
                    'SPINCRASHAPK is not intended to knowingly collect personal information from children where parental consent is required by applicable law.',
                    'Parents or guardians should supervise minors when downloading or using third-party applications.',
                ],
            ],

            [
                'title' => '11. Changes to This Privacy Policy',

                'content' => [
                    'This Privacy Policy may be updated from time to time to reflect changes in the website, services or applicable requirements.',
                    'The latest update date will be shown at the top of this page.',
                ],
            ],

            [
                'title' => '12. Contact Us',

                'content' => [
                    'For privacy-related questions or support requests, contact SPINCRASHAPK through our Telegram customer support channel.',
                ],

                'support_url' =>
                    'https://t.me/spincrashapksupport',
            ],

        ],
    ];

    return view(
        'frontend.legal.privacy',
        compact('page')
    );
}
}
