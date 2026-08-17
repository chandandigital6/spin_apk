@extends('layouts2.app')

@section('title', 'All Games | SPINCRASHAPK')

@section('content')

{{-- =========================================================
    PAGE HERO
========================================================= --}}
<section class="relative overflow-hidden pb-8 pt-10 sm:pt-14 lg:pb-10 lg:pt-16">

    {{-- Background --}}
    <div class="pointer-events-none absolute inset-0 overflow-hidden">

        <div
            class="absolute -left-40 top-0 h-[420px] w-[420px]
                   rounded-full bg-brand-500/10 blur-[130px]"
        ></div>

        <div
            class="absolute -right-40 top-10 h-[350px] w-[350px]
                   rounded-full bg-yellow-400/[0.04] blur-[120px]"
        ></div>

    </div>


    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <div class="mx-auto max-w-3xl text-center">

            {{-- Badge --}}
            <div
                class="inline-flex items-center gap-2 rounded-full
                       border border-brand-400/20
                       bg-brand-400/[0.08]
                       px-4 py-2
                       text-[10px] font-black uppercase
                       tracking-[0.17em] text-brand-300
                       sm:text-xs"
            >
                <span class="relative flex h-2 w-2">

                    <span
                        class="absolute inline-flex h-full w-full
                               animate-ping rounded-full
                               bg-brand-400 opacity-60"
                    ></span>

                    <span
                        class="relative inline-flex h-2 w-2
                               rounded-full bg-brand-400"
                    ></span>

                </span>

                Android Game Library
            </div>


            {{-- Heading --}}
            <h1
                class="mt-4 text-3xl font-black tracking-tight
                       text-white sm:text-4xl lg:text-5xl"
            >
                Explore All

                <span
                    class="bg-gradient-to-r
                           from-yellow-300
                           via-yellow-400
                           to-orange-400
                           bg-clip-text text-transparent"
                >
                    Games
                </span>
            </h1>


            <p
                class="mx-auto mt-3 max-w-xl
                       text-sm leading-6 text-white/40
                       sm:text-base"
            >
                Search Android games, referral codes, developers,
                categories and download APKs from one place.
            </p>

        </div>


        {{-- =================================================
            FILTER PANEL
        ================================================== --}}
        <form
            id="gameFilterForm"
            action="{{ route('games.index') }}"
            method="GET"
            class="mx-auto mt-8 max-w-5xl"
        >

            <div
                class="rounded-[1.5rem]
                       border border-white/10
                       bg-white/[0.045]
                       p-3
                       shadow-2xl shadow-black/20
                       backdrop-blur-xl
                       sm:p-4"
            >

                {{-- Search row --}}
                <div
                    class="flex items-center rounded-2xl
                           border border-white/[0.07]
                           bg-black/20"
                >

                    {{-- Icon --}}
                    <div class="pl-4 text-white/35 sm:pl-5">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="20"
                            height="20"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.3-4.3"></path>
                        </svg>

                    </div>


                    {{-- Input --}}
                    <input
                        id="gameSearch"
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        autocomplete="off"
                        placeholder="Search game, developer, category or referral code..."
                        class="min-w-0 flex-1
                               bg-transparent
                               px-3 py-4
                               text-sm text-white
                               outline-none
                               placeholder:text-white/25
                               sm:px-4
                               sm:py-[17px]
                               sm:text-base"
                    >


                    {{-- Clear --}}
                    @if(request()->filled('q'))

                        <a
                            href="{{ route('games.index', array_filter([
                                'category' => request('category'),
                                'sort' => request('sort'),
                            ])) }}"
                            class="mr-1 hidden shrink-0
                                   rounded-xl px-3 py-2
                                   text-xs font-bold text-white/35
                                   transition
                                   hover:bg-white/5
                                   hover:text-white
                                   sm:inline-flex"
                        >
                            Clear
                        </a>

                    @endif


                    {{-- Search button --}}
                    <button
                        type="submit"
                        class="m-1.5 shrink-0
                               rounded-xl
                               bg-brand-500
                               px-4 py-3
                               text-xs font-black
                               text-white
                               transition
                               hover:bg-brand-400
                               active:scale-[0.98]
                               sm:px-6
                               sm:text-sm"
                    >
                        <span class="hidden sm:inline">
                            Search Games
                        </span>

                        <span class="sm:hidden">
                            Search
                        </span>
                    </button>

                </div>


                {{-- Bottom filters --}}
                <div
                    class="mt-3 grid gap-2
                           sm:grid-cols-[1fr_190px_auto]"
                >

                    {{-- Category --}}
                    <div class="relative">

                        <select
                            id="categorySelect"
                            name="category"
                            class="h-[46px] w-full
                                   cursor-pointer appearance-none
                                   rounded-xl
                                   border border-white/[0.07]
                                   bg-[#091610]
                                   px-4 pr-10
                                   text-xs font-bold
                                   text-white/65
                                   outline-none
                                   transition
                                   focus:border-brand-400/30
                                   sm:text-sm"
                        >

                            <option value="">
                                All Categories
                            </option>

                            @foreach($categories as $item)

                                <option
                                    value="{{ $item }}"
                                    @selected(request('category') === $item)
                                >
                                    {{ $item }}
                                </option>

                            @endforeach

                        </select>

                        <span
                            class="pointer-events-none
                                   absolute right-4 top-1/2
                                   -translate-y-1/2
                                   text-xs text-white/30"
                        >
                            ▼
                        </span>

                    </div>


                    {{-- Sort --}}
                    <div class="relative">

                        <select
                            id="sortGames"
                            name="sort"
                            class="h-[46px] w-full
                                   cursor-pointer appearance-none
                                   rounded-xl
                                   border border-white/[0.07]
                                   bg-[#091610]
                                   px-4 pr-10
                                   text-xs font-bold
                                   text-white/65
                                   outline-none
                                   transition
                                   focus:border-brand-400/30
                                   sm:text-sm"
                        >

                            <option
                                value="default"
                                @selected(request('sort', 'default') === 'default')
                            >
                                Default Order
                            </option>

                            <option
                                value="rating"
                                @selected(request('sort') === 'rating')
                            >
                                ★ Top Rated
                            </option>

                            <option
                                value="az"
                                @selected(request('sort') === 'az')
                            >
                                Name A-Z
                            </option>

                            <option
                                value="za"
                                @selected(request('sort') === 'za')
                            >
                                Name Z-A
                            </option>

                            <option
                                value="newest"
                                @selected(request('sort') === 'newest')
                            >
                                Newest First
                            </option>

                        </select>

                        <span
                            class="pointer-events-none
                                   absolute right-4 top-1/2
                                   -translate-y-1/2
                                   text-xs text-white/30"
                        >
                            ▼
                        </span>

                    </div>


                    {{-- Reset --}}
                    @if(
                        request()->filled('q') ||
                        request()->filled('category') ||
                        (
                            request()->filled('sort') &&
                            request('sort') !== 'default'
                        )
                    )

                        <a
                            href="{{ route('games.index') }}"
                            class="inline-flex h-[46px]
                                   items-center justify-center gap-2
                                   rounded-xl
                                   border border-red-400/15
                                   bg-red-400/[0.06]
                                   px-4
                                   text-xs font-black
                                   text-red-300
                                   transition
                                   hover:bg-red-400/10"
                        >
                            <span>×</span>

                            Reset
                        </a>

                    @endif

                </div>

            </div>

        </form>


        {{-- =================================================
            CATEGORY CHIPS
        ================================================== --}}
        @if($categories->count())

            <div
                class="mx-auto mt-5 flex max-w-6xl
                       flex-wrap justify-center gap-2"
            >

                {{-- All --}}
                <a
                    href="{{ route('games.index', array_filter([
                        'q' => request('q'),
                        'sort' => request('sort'),
                    ])) }}"
                    class="
                        rounded-full
                        border
                        px-4 py-2
                        text-xs font-bold
                        transition
                        sm:text-sm

                        {{ !request()->filled('category')
                            ? 'border-brand-400/35 bg-brand-400/15 text-brand-300'
                            : 'border-white/10 bg-white/[0.035] text-white/45 hover:border-white/20 hover:text-white'
                        }}
                    "
                >
                    All Games
                </a>


                @foreach($categories as $item)

                    <a
                        href="{{ route('games.index', array_filter([
                            'q' => request('q'),
                            'category' => $item,
                            'sort' => request('sort'),
                        ])) }}"
                        class="
                            rounded-full
                            border
                            px-4 py-2
                            text-xs font-bold
                            transition
                            sm:text-sm

                            {{ request('category') === $item
                                ? 'border-brand-400/35 bg-brand-400/15 text-brand-300'
                                : 'border-white/10 bg-white/[0.035] text-white/45 hover:border-white/20 hover:bg-white/[0.06] hover:text-white'
                            }}
                        "
                    >
                        {{ $item }}
                    </a>

                @endforeach

            </div>

        @endif

    </div>

</section>


{{-- =========================================================
    RESULTS
========================================================= --}}
<section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8 lg:pb-20">

    {{-- =====================================================
        RESULT BAR
    ====================================================== --}}
    <div
        class="mb-5 flex flex-col gap-3
               rounded-2xl
               border border-white/[0.06]
               bg-white/[0.025]
               px-4 py-3
               sm:flex-row
               sm:items-center
               sm:justify-between"
    >

        {{-- Left --}}
        <div class="flex min-w-0 items-center gap-3">

            <div
                class="grid h-9 min-w-9
                       place-items-center
                       rounded-xl
                       bg-brand-500/10
                       px-2
                       text-sm font-black
                       text-brand-300"
            >
                {{ $games->total() }}
            </div>


            <div class="min-w-0">

                <p class="text-sm font-bold text-white/70">

                    @if(request()->filled('q'))

                        Results for

                        <span class="text-white">
                            “{{ request('q') }}”
                        </span>

                    @elseif(request()->filled('category'))

                        {{ request('category') }} Games

                    @else

                        All Games

                    @endif

                </p>

                <p class="mt-0.5 text-[11px] text-white/30">
                    {{ $games->firstItem() ?: 0 }}
                    -
                    {{ $games->lastItem() ?: 0 }}

                    of

                    {{ $games->total() }}

                    results
                </p>

            </div>

        </div>


        {{-- Right --}}
        @if(
            request()->filled('q') ||
            request()->filled('category')
        )

            <div
                class="flex flex-wrap items-center gap-1.5
                       text-[10px]"
            >

                @if(request()->filled('q'))

                    <span
                        class="inline-flex items-center
                               rounded-full
                               border border-white/10
                               bg-white/5
                               px-3 py-1.5
                               font-bold text-white/50"
                    >
                        Search: {{ request('q') }}
                    </span>

                @endif


                @if(request()->filled('category'))

                    <span
                        class="inline-flex items-center
                               rounded-full
                               border border-brand-400/15
                               bg-brand-400/[0.07]
                               px-3 py-1.5
                               font-bold text-brand-300"
                    >
                        {{ request('category') }}
                    </span>

                @endif

            </div>

        @endif

    </div>


    {{-- =====================================================
        GAMES GRID
    ====================================================== --}}
    @if($games->count())

        <div
            class="grid items-stretch gap-4
                   sm:grid-cols-2
                   lg:grid-cols-3
                   xl:grid-cols-4"
        >

            @foreach($games as $game)

                @include('partials.game-card', [
                    'game' => $game
                ])

            @endforeach

        </div>


        {{-- =================================================
            PAGINATION
        ================================================== --}}
        @if($games->hasPages())

            <div
                class="mt-10
                       rounded-2xl
                       border border-white/[0.06]
                       bg-white/[0.025]
                       p-3"
            >

                {{ $games->onEachSide(1)->links() }}

            </div>

        @endif


    @else

        {{-- =================================================
            EMPTY STATE
        ================================================== --}}
        <div
            class="rounded-[1.7rem]
                   border border-dashed border-white/10
                   bg-white/[0.025]
                   px-6 py-16
                   text-center"
        >

            <div
                class="mx-auto grid
                       h-16 w-16
                       place-items-center
                       rounded-2xl
                       border border-white/[0.06]
                       bg-white/5
                       text-3xl"
            >
                🔍
            </div>


            <h2
                class="mt-5
                       text-xl font-black
                       text-white"
            >
                No Games Found
            </h2>


            @if(request()->filled('q'))

                <p
                    class="mx-auto mt-2
                           max-w-md
                           text-sm leading-6
                           text-white/40"
                >
                    We couldn't find any games matching
                    <strong class="text-white/70">
                        “{{ request('q') }}”
                    </strong>.
                    Try another game name, category,
                    developer or referral code.
                </p>

            @else

                <p
                    class="mx-auto mt-2
                           max-w-md
                           text-sm leading-6
                           text-white/40"
                >
                    No active games are currently available
                    for this category.
                </p>

            @endif


            <a
                href="{{ route('games.index') }}"
                class="mt-6 inline-flex
                       items-center justify-center
                       rounded-xl
                       bg-brand-500
                       px-5 py-3
                       text-sm font-black
                       text-white
                       transition
                       hover:bg-brand-400"
            >
                View All Games
            </a>

        </div>

    @endif

</section>


{{-- =========================================================
    SEARCH / FILTER JS
========================================================= --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form =
        document.getElementById('gameFilterForm');

    const searchInput =
        document.getElementById('gameSearch');

    const categorySelect =
        document.getElementById('categorySelect');

    const sortSelect =
        document.getElementById('sortGames');


    /*
    |--------------------------------------------------------------------------
    | Category Auto Submit
    |--------------------------------------------------------------------------
    */

    if (categorySelect) {

        categorySelect.addEventListener(
            'change',
            function () {

                form.submit();

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | Sort Auto Submit
    |--------------------------------------------------------------------------
    */

    if (sortSelect) {

        sortSelect.addEventListener(
            'change',
            function () {

                form.submit();

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | Search Debounce
    |--------------------------------------------------------------------------
    |
    | User typing rokne ke ~650ms baad server search chalega.
    |
    */

    let searchTimer = null;


    if (searchInput) {

        searchInput.addEventListener(
            'input',
            function () {

                clearTimeout(searchTimer);

                const value =
                    this.value.trim();


                /*
                 * Empty search -> refresh filters
                 */
                if (value.length === 0) {

                    searchTimer =
                        setTimeout(
                            function () {

                                form.submit();

                            },
                            350
                        );

                    return;
                }


                /*
                 * Don't search single character automatically
                 */
                if (value.length < 2) {
                    return;
                }


                searchTimer =
                    setTimeout(
                        function () {

                            form.submit();

                        },
                        650
                    );

            }
        );

    }

});
</script>

@endsection
