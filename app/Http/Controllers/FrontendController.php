<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Game;
use Illuminate\Http\Request;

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

        return view(
            'frontend.home',
            compact(
                'featuredGames',
                'banners'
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
}
