@extends('layouts2.app')

@section('title', 'SPINCRASHAPK - Android Game APK Library')

@section('content')

    {{-- =========================================================
    HERO SECTION
========================================================= --}}
    <section class="relative overflow-hidden">

        {{-- Background Decoration --}}
        <div class="pointer-events-none absolute inset-0 overflow-hidden">
            <div class="absolute -left-32 top-0 h-[420px] w-[420px] rounded-full bg-brand-500/10 blur-[120px]"></div>
            <div class="absolute -right-32 top-20 h-[380px] w-[380px] rounded-full bg-yellow-400/5 blur-[120px]"></div>
        </div>

        <div class="relative mx-auto max-w-7xl px-4 pb-12 pt-12 sm:px-6 sm:pt-16 lg:px-8 lg:pb-16 lg:pt-20">

            <div class="mx-auto max-w-4xl text-center">

                {{-- Badge --}}
                <div
                    class="mx-auto mb-5 inline-flex items-center gap-2 rounded-full
                       border border-brand-400/20 bg-brand-400/10
                       px-4 py-2 text-xs font-bold text-brand-300
                       shadow-lg shadow-brand-950/20 sm:text-sm">
                    <span class="relative flex h-2.5 w-2.5">
                        <span
                            class="absolute inline-flex h-full w-full animate-ping rounded-full bg-brand-400 opacity-60"></span>
                        <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-brand-400"></span>
                    </span>

                    Android Games • APK Downloads • Latest Updates
                </div>

                {{-- Heading --}}
                <h1
                    class="text-4xl font-black leading-[1.08] tracking-tight text-white
                       sm:text-5xl lg:text-6xl xl:text-7xl">
                    Find & Download Your

                    <span
                        class="mt-1 block bg-gradient-to-r
                           from-yellow-300 via-yellow-400 to-orange-400
                           bg-clip-text text-transparent">
                        Favourite Game APK
                    </span>
                </h1>

                {{-- Description --}}
                <p
                    class="mx-auto mt-5 max-w-2xl
                       text-sm leading-7 text-white/50
                       sm:text-base lg:text-lg">
                    Discover Android games, check game details, referral codes,
                    latest versions and download APK files easily from one place.
                </p>

                {{-- Search --}}
                <div
                    class="mx-auto mt-8 max-w-3xl rounded-2xl
                       border border-white/10
                       bg-white/[0.06] p-1.5
                       shadow-2xl shadow-black/20
                       backdrop-blur-xl
                       sm:rounded-[1.4rem] sm:p-2">
                    <form action="{{ route('games.index') }}" method="GET"
                        class="flex items-center rounded-xl bg-black/20
                           sm:rounded-2xl">
                        <div class="pl-4 text-lg text-white/40 sm:pl-5">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" class="h-5 w-5">
                                <circle cx="11" cy="11" r="8"></circle>
                                <path d="m21 21-4.3-4.3"></path>
                            </svg>
                        </div>

                        <input name="q" type="search" autocomplete="off"
                            placeholder="Search Ludo, Cricket, Card games..."
                            class="min-w-0 flex-1 bg-transparent
                               px-3 py-4 text-sm text-white
                               outline-none placeholder:text-white/30
                               sm:px-4 sm:py-[18px] sm:text-base">

                        <button type="submit"
                            class="m-1.5 shrink-0 rounded-xl
                               bg-brand-500 px-4 py-3
                               text-xs font-black text-white
                               transition duration-200
                               hover:bg-brand-400
                               active:scale-95
                               sm:px-6 sm:text-sm">
                            <span class="hidden sm:inline">Search Games</span>
                            <span class="sm:hidden">Search</span>
                        </button>
                    </form>
                </div>

                {{-- Tiny Benefits --}}
                <div
                    class="mt-5 flex flex-wrap items-center justify-center
                       gap-x-5 gap-y-2 text-xs font-medium text-white/35">
                    <span class="flex items-center gap-1.5">
                        <span class="text-green-400">✓</span>
                        Easy Downloads
                    </span>

                    <span class="flex items-center gap-1.5">
                        <span class="text-green-400">✓</span>
                        Latest Games
                    </span>

                    <span class="flex items-center gap-1.5">
                        <span class="text-green-400">✓</span>
                        Mobile Friendly
                    </span>
                </div>

            </div>
        </div>
    </section>


    {{-- =========================================================
    BANNER / OFFERS
========================================================= --}}
    <section id="offers" class="mx-auto max-w-7xl px-4 pb-10 sm:px-6 lg:px-8">

        {{-- Heading --}}
        <div class="mb-5 flex items-end justify-between gap-4 sm:mb-6">

            <div>
                <div class="mb-2 flex items-center gap-2">
                    <span class="h-1.5 w-1.5 rounded-full bg-yellow-300"></span>

                    <p class="text-xs font-black uppercase tracking-[0.16em] text-yellow-300 sm:text-sm">
                        Featured Updates
                    </p>
                </div>

                <h2 class="text-2xl font-black tracking-tight text-white sm:text-3xl">
                    Offers & New APKs
                </h2>
            </div>

            @if ($banners->count() > 1)
                <div class="hidden items-center gap-2 sm:flex">

                    <button type="button" id="bannerPrev" aria-label="Previous banner"
                        class="grid h-10 w-10 place-items-center rounded-xl
                           border border-white/10 bg-white/5
                           text-white/70 transition
                           hover:border-white/20 hover:bg-white/10 hover:text-white">
                        ←
                    </button>

                    <button type="button" id="bannerNext" aria-label="Next banner"
                        class="grid h-10 w-10 place-items-center rounded-xl
                           border border-white/10 bg-white/5
                           text-white/70 transition
                           hover:border-white/20 hover:bg-white/10 hover:text-white">
                        →
                    </button>

                </div>
            @endif

        </div>


        @if ($banners->count())

            <div id="bannerSlider"
                class="group relative overflow-hidden rounded-[1.5rem]
                   border border-white/10
                   bg-white/[0.04]
                   shadow-2xl shadow-black/20
                   sm:rounded-[2rem]">

                @foreach ($banners as $index => $banner)
                    <article data-banner-slide class="{{ $index === 0 ? '' : 'hidden' }} relative">

                        <a href="{{ $banner->url ?: '#' }}"
                            @if ($banner->url) target="_blank"
                            rel="noopener noreferrer" @endif
                            class="relative block">

                            <div
                                class="relative aspect-[4/5] overflow-hidden
                                   sm:aspect-[16/8]
                                   lg:aspect-[21/8]">

                                <picture>

                                    @if ($banner->mobile_image_url)
                                        <source media="(max-width: 639px)" srcset="{{ $banner->mobile_image_url }}">
                                    @endif

                                    <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}"
                                        loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                                        class="absolute inset-0 h-full w-full
                                           object-cover object-center
                                           transition-transform duration-700
                                           group-hover:scale-[1.025]">

                                </picture>


                                {{-- Overlay --}}
                                <div
                                    class="absolute inset-0
                                       bg-gradient-to-t
                                       from-black via-black/45 to-transparent
                                       sm:bg-gradient-to-r
                                       sm:from-black/95
                                       sm:via-black/50
                                       sm:to-black/5">
                                </div>


                                {{-- Content --}}
                                <div
                                    class="absolute inset-x-0 bottom-0 z-10
                                       p-5 pb-16
                                       sm:inset-y-0 sm:flex sm:max-w-[68%]
                                       sm:flex-col sm:justify-center
                                       sm:p-8
                                       lg:max-w-[60%] lg:p-12">

                                    @if ($banner->badge)
                                        <span
                                            class="inline-flex w-fit rounded-full
                                               bg-yellow-300 px-3 py-1.5
                                               text-[10px] font-black
                                               uppercase tracking-wider text-black
                                               shadow-lg shadow-black/10
                                               sm:text-xs">
                                            {{ $banner->badge }}
                                        </span>
                                    @endif


                                    <h3
                                        class="mt-3 max-w-2xl
                                           text-2xl font-black leading-tight
                                           tracking-tight text-white
                                           sm:mt-4 sm:text-4xl
                                           lg:text-5xl">
                                        {{ $banner->title }}
                                    </h3>


                                    @if ($banner->subtitle)
                                        <p
                                            class="mt-3 max-w-xl
                                               text-sm leading-6 text-white/65
                                               sm:text-base sm:leading-7">
                                            {{ $banner->subtitle }}
                                        </p>
                                    @endif


                                    <span
                                        class="mt-5 inline-flex w-fit items-center gap-2
                                           rounded-xl bg-white
                                           px-4 py-2.5
                                           text-xs font-black text-gray-950
                                           shadow-xl transition
                                           sm:px-5 sm:py-3 sm:text-sm">
                                        {{ $banner->button_text ?: 'View Now' }}

                                        <span>→</span>
                                    </span>

                                </div>

                            </div>

                        </a>

                    </article>
                @endforeach


                {{-- Mobile Previous --}}
                @if ($banners->count() > 1)

                    <button type="button" data-banner-prev aria-label="Previous banner"
                        class="absolute left-3 top-1/2 z-20
                           grid h-9 w-9 -translate-y-1/2
                           place-items-center rounded-full
                           border border-white/15
                           bg-black/40 text-white
                           opacity-100 backdrop-blur
                           transition
                           sm:opacity-0 sm:group-hover:opacity-100">
                        ‹
                    </button>


                    {{-- Mobile Next --}}
                    <button type="button" data-banner-next aria-label="Next banner"
                        class="absolute right-3 top-1/2 z-20
                           grid h-9 w-9 -translate-y-1/2
                           place-items-center rounded-full
                           border border-white/15
                           bg-black/40 text-white
                           opacity-100 backdrop-blur
                           transition
                           sm:opacity-0 sm:group-hover:opacity-100">
                        ›
                    </button>


                    {{-- Dots --}}
                    <div
                        class="absolute bottom-4 left-1/2 z-20
                           flex -translate-x-1/2 items-center
                           gap-1.5 rounded-full
                           border border-white/10
                           bg-black/30 px-3 py-2
                           backdrop-blur-md">

                        @foreach ($banners as $index => $banner)
                            <button type="button" data-banner-dot="{{ $index }}"
                                aria-label="Banner {{ $index + 1 }}"
                                class="{{ $index === 0 ? 'w-6 bg-white' : 'w-2 bg-white/40' }} h-2 rounded-full transition-all duration-300"></button>
                        @endforeach

                    </div>

                @endif

            </div>
        @else
            <div
                class="rounded-[1.5rem]
                   border border-dashed border-white/10
                   bg-white/[0.03]
                   px-6 py-14 text-center">
                <div
                    class="mx-auto grid h-14 w-14 place-items-center
                       rounded-2xl bg-white/5 text-2xl">
                    🖼️
                </div>

                <h3 class="mt-4 font-black text-white">
                    No Featured Update
                </h3>

                <p class="mt-1 text-sm text-white/40">
                    New offers and APK updates will appear here.
                </p>
            </div>

        @endif

    </section>


    {{-- =========================================================
    FEATURED GAMES
========================================================= --}}
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">

        <div class="mb-6 flex flex-col gap-4
               sm:flex-row sm:items-end sm:justify-between">

            <div>
                <div class="mb-2 flex items-center gap-2">
                    <span class="h-1.5 w-1.5 rounded-full bg-brand-300"></span>

                    <p
                        class="text-xs font-black uppercase
                           tracking-[0.16em] text-brand-300 sm:text-sm">
                        Featured Games
                    </p>
                </div>

                <h2 class="text-2xl font-black tracking-tight text-white sm:text-3xl">
                    Explore Popular Games
                </h2>

                <p class="mt-2 max-w-xl text-sm leading-6 text-white/40">
                    Browse popular Android games and open any game to check
                    details, referral information and download options.
                </p>
            </div>


            <a href="{{ route('games.index') }}"
                class="inline-flex w-fit items-center gap-2
                   rounded-xl border border-white/10
                   bg-white/5 px-5 py-3
                   text-sm font-bold text-white/80
                   transition
                   hover:border-brand-400/30
                   hover:bg-brand-400/10
                   hover:text-brand-300">
                View All Games

                <span>→</span>
            </a>

        </div>


        @if ($featuredGames->count())

            <div
                class="grid gap-4
                   sm:grid-cols-2
                   lg:grid-cols-3
                   xl:grid-cols-4">

                @foreach ($featuredGames as $game)
                    @include('partials.game-card', [
                        'game' => $game,
                    ])
                @endforeach

            </div>
        @else
            <div
                class="rounded-3xl border border-dashed border-white/10
                   bg-white/[0.025]
                   px-6 py-14 text-center">
                <div
                    class="mx-auto grid h-16 w-16 place-items-center
                       rounded-2xl bg-white/5 text-3xl">
                    🎮
                </div>

                <h3 class="mt-4 text-lg font-black text-white">
                    No Games Available
                </h3>

                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-white/40">
                    Games will appear here once they are added from the admin panel.
                </p>
            </div>

        @endif

    </section>




    {{-- =========================================================
    ACTIVITY
========================================================= --}}

@if($playerActivities->isNotEmpty())

<section
    id="activity"
    class="relative overflow-hidden border-y border-white/10 bg-white/[0.02] py-14"
>

    {{-- Glow --}}
    <div class="pointer-events-none absolute inset-0">

        <div
            class="absolute left-1/3 top-0 h-40 w-80 rounded-full bg-brand-500/5 blur-[80px]"
        ></div>

    </div>


    {{-- Heading --}}
    <div
        class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8"
    >

        <div class="max-w-xl">

            <div
                class="mb-2 flex items-center gap-2"
            >

                <span
                    class="h-1.5 w-1.5 rounded-full bg-brand-300"
                ></span>

                <p
                    class="text-xs font-black uppercase tracking-[0.16em] text-brand-300"
                >
                    Community Activity
                </p>

            </div>


            <h2
                class="text-2xl font-black text-white sm:text-3xl"
            >
                Players Activity
            </h2>


            <p
                class="mt-2 text-sm leading-6 text-white/40"
            >
                Recent activity from the gaming community.
            </p>

        </div>

    </div>


    {{-- Ticker --}}
    <div
        class="relative mt-8 overflow-hidden"
    >

        {{-- Left Fade --}}
        <div
            class="pointer-events-none absolute inset-y-0 left-0 z-10 w-10 bg-gradient-to-r from-[#061411] to-transparent sm:w-24"
        ></div>


        {{-- Right Fade --}}
        <div
            class="pointer-events-none absolute inset-y-0 right-0 z-10 w-10 bg-gradient-to-l from-[#061411] to-transparent sm:w-24"
        ></div>


        <div
            class="ticker flex w-max gap-4 px-4"
        >

            {{-- Repeat twice for smooth infinite ticker --}}
            @for(
                $repeat = 0;
                $repeat < 2;
                $repeat++
            )

                @foreach(
                    $playerActivities as $activity
                )

                    <div
                        class="min-w-[220px] rounded-2xl border border-white/10 bg-white/[0.045] p-4 backdrop-blur sm:min-w-[250px]"
                    >

                        {{-- Top --}}
                        <div
                            class="flex items-center gap-3"
                        >

                            {{-- Initial --}}
                            <div
                                class="grid h-11 w-11 shrink-0 place-items-center rounded-xl border border-brand-400/15 bg-brand-500/10 text-sm font-black text-brand-300"
                            >
                                {{ $activity->initial }}
                            </div>


                            {{-- Name / City --}}
                            <div class="min-w-0">

                                <p
                                    class="truncate text-sm font-black text-white"
                                >
                                    {{ $activity->player_name }}
                                </p>


                                @if($activity->city)

                                    <p
                                        class="mt-0.5 text-xs text-white/35"
                                    >
                                        {{ $activity->city }}
                                    </p>

                                @endif

                            </div>


                            {{-- Online Indicator --}}
                            <span
                                class="
                                    ml-auto
                                    h-2
                                    w-2
                                    shrink-0
                                    rounded-full

                                    {{
                                        $activity->is_online
                                            ? 'bg-green-400'
                                            : 'bg-white/20'
                                    }}
                                "
                            ></span>

                        </div>


                        {{-- Bottom --}}
                        <div
                            class="mt-4 flex items-center justify-between gap-3 border-t border-white/5 pt-3"
                        >

                            <div>

                                <span
                                    class="block text-xs text-white/40"
                                >
                                    {{ $activity->label ?: 'Activity' }}
                                </span>


                                @if($activity->status_text)

                                    <span
                                        class="mt-0.5 block text-[10px]
                                        {{
                                            $activity->is_online
                                                ? 'text-green-400/70'
                                                : 'text-white/25'
                                        }}"
                                    >
                                        {{ $activity->status_text }}
                                    </span>

                                @endif

                            </div>


                            <strong
                                class="text-sm text-yellow-300"
                            >
                                {{ $activity->formatted_amount }}
                            </strong>

                        </div>

                    </div>

                @endforeach

            @endfor

        </div>

    </div>

</section>

@endif


    {{-- =========================================================
    TESTIMONIALS
========================================================= --}}
    <section id="testimonials" class="mx-auto max-w-7xl px-4 py-14
           sm:px-6 lg:px-8 lg:py-20">

        <div class="mx-auto mb-8 max-w-2xl text-center">

            <p class="text-xs font-black uppercase
                   tracking-[0.16em] text-brand-300">
                Testimonials
            </p>

            <h2 class="mt-2 text-2xl font-black text-white sm:text-3xl">
                What Players Say
            </h2>

            <p class="mt-3 text-sm leading-6 text-white/40">
                Simple browsing and easy access to game information.
            </p>

        </div>


        <div class="grid gap-4 md:grid-cols-3">

            @foreach ([
            [
                'text' => 'Games are easy to find and download from mobile.',
                'name' => 'Demo User',
                'city' => 'Kanpur',
            ],
            [
                'text' => 'Referral codes and game details are very easy to check.',
                'name' => 'Demo User',
                'city' => 'Lucknow',
            ],
            [
                'text' => 'Telegram updates make new APKs easy to track.',
                'name' => 'Demo User',
                'city' => 'Delhi',
            ],
        ] as $testimonial)
                <blockquote
                    class="relative overflow-hidden rounded-3xl
                       border border-white/10
                       bg-white/[0.035]
                       p-6 transition duration-300
                       hover:-translate-y-1
                       hover:border-brand-400/20
                       hover:bg-white/[0.05]">

                    <div
                        class="absolute -right-2 -top-8
                           text-[100px] font-black leading-none
                           text-white/[0.025]">
                        “
                    </div>


                    {{-- Stars --}}
                    <div class="flex gap-1 text-sm text-yellow-300">
                        ★ ★ ★ ★ ★
                    </div>


                    <p class="relative mt-4 min-h-[84px]
                           text-sm leading-7 text-white/65">
                        “{{ $testimonial['text'] }}”
                    </p>


                    <footer class="mt-5 flex items-center gap-3
                           border-t border-white/5 pt-4">

                        <div
                            class="grid h-10 w-10 place-items-center
                               rounded-full bg-brand-500/10
                               text-xs font-black text-brand-300">
                            {{ substr($testimonial['name'], 0, 1) }}
                        </div>

                        <div>
                            <p class="text-sm font-black text-white">
                                {{ $testimonial['name'] }}
                            </p>

                            <p class="text-xs text-white/35">
                                {{ $testimonial['city'] }}
                            </p>
                        </div>

                    </footer>

                </blockquote>
            @endforeach

        </div>

    </section>


    {{-- =========================================================
    FAQ
========================================================= --}}
    <section id="faq" class="mx-auto max-w-4xl
           px-4 pb-16 pt-6
           sm:px-6 lg:pb-20">

        <div class="mb-8 text-center">

            <p class="text-xs font-black uppercase
                   tracking-[0.16em] text-brand-300">
                FAQ
            </p>

            <h2 class="mt-2 text-2xl font-black text-white sm:text-3xl">
                Frequently Asked Questions
            </h2>

            <p class="mt-3 text-sm text-white/40">
                Common questions about finding and downloading games.
            </p>

        </div>


        <div class="space-y-3">

            @foreach ([['How can I find a game?', 'Use the search box on the homepage or open the All Games page and search by game name or category.'], ['How do I download an APK?', 'Open the required game details page and use its download option. If the game has a Play Store link, you can also open the official store page.'], ['Can I see game details before downloading?', 'Yes. Every game can have its own details page where users can check the description, version, size, referral information and download options.'], ['Where do I get new game updates?', 'Join the SPINCRASHAPK Telegram channel to receive new APK, version, offer and announcement updates.']] as $i => $faq)
                <div data-faq-item
                    class="overflow-hidden rounded-2xl
                       border border-white/10
                       bg-white/[0.035]
                       transition
                       hover:border-white/15">

                    <button type="button" data-faq-button aria-expanded="{{ $i === 0 ? 'true' : 'false' }}"
                        class="flex w-full items-center
                           justify-between gap-5
                           px-5 py-5 text-left
                           sm:px-6">

                        <span class="text-sm font-bold text-white sm:text-base">
                            {{ $faq[0] }}
                        </span>

                        <span data-faq-icon
                            class="grid h-8 w-8 shrink-0 place-items-center
                               rounded-lg bg-brand-500/10
                               text-lg font-normal text-brand-300
                               transition-transform duration-200
                               {{ $i === 0 ? 'rotate-45' : '' }}">
                            +
                        </span>

                    </button>


                    <div data-faq-content
                        class="{{ $i === 0 ? '' : 'hidden' }}
                           border-t border-white/5
                           px-5 pb-5 pt-4
                           text-sm leading-7 text-white/50
                           sm:px-6">
                        {{ $faq[1] }}
                    </div>

                </div>
            @endforeach

        </div>

    </section>


    {{-- =========================================================
    TELEGRAM + SUPPORT CTA
========================================================= --}}
    <section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8 lg:pb-20">

        <div
            class="relative overflow-hidden rounded-[1.7rem]
               border border-white/10
               bg-gradient-to-br
               from-white/[0.06]
               via-brand-950
               to-brand-950
               p-6
               shadow-2xl shadow-black/20
               sm:p-8 lg:rounded-[2rem] lg:p-10">

            {{-- Decorations --}}
            <div
                class="pointer-events-none absolute
                   -right-20 -top-20 h-60 w-60
                   rounded-full bg-sky-500/10 blur-[80px]">
            </div>

            <div
                class="pointer-events-none absolute
                   -bottom-28 left-1/3 h-60 w-60
                   rounded-full bg-brand-500/10 blur-[80px]">
            </div>


            <div class="relative grid gap-5 lg:grid-cols-2">

                {{-- Telegram --}}
                <div
                    class="rounded-2xl border border-sky-400/15
                       bg-sky-500/[0.055]
                       p-6 sm:p-7">

                    <div
                        class="grid h-12 w-12 place-items-center
                           rounded-xl bg-sky-500
                           text-xl text-white shadow-lg
                           shadow-sky-500/20">
                        ✈
                    </div>

                    <p
                        class="mt-5 text-xs font-black
                           uppercase tracking-[0.14em]
                           text-sky-300">
                        Daily Game Updates
                    </p>

                    <h2 class="mt-2 text-2xl font-black text-white">
                        Join Telegram Channel
                    </h2>

                    <p class="mt-3 max-w-md text-sm leading-6 text-white/45">
                        Get new APK releases, latest versions, offers and
                        important announcements directly on Telegram.
                    </p>

                    <a target="_blank" rel="noopener noreferrer" href="https://t.me/spincrashapk"
                        class="mt-6 inline-flex items-center gap-2
                           rounded-xl bg-sky-500
                           px-5 py-3
                           text-sm font-black text-white
                           transition
                           hover:bg-sky-400
                           active:scale-95">
                        Open @spincrashapk

                        <span>→</span>
                    </a>

                </div>


                {{-- Support --}}
                <div
                    class="rounded-2xl border border-brand-400/15
                       bg-brand-400/[0.045]
                       p-6 sm:p-7">

                    <div
                        class="grid h-12 w-12 place-items-center
                           rounded-xl bg-brand-500/15
                           text-xl text-brand-300">
                        💬
                    </div>

                    <p
                        class="mt-5 text-xs font-black
                           uppercase tracking-[0.14em]
                           text-brand-300">
                        Customer Support
                    </p>

                    <h2 class="mt-2 text-2xl font-black text-white">
                        Need Help?
                    </h2>

                    <p class="mt-3 max-w-md text-sm leading-6 text-white/45">
                        Game APK, downloading or website-related support ke liye
                        hamare Telegram support channel se contact karein.
                    </p>

                    <a target="_blank" rel="noopener noreferrer" href="https://t.me/spincrashapksupport"
                        class="mt-6 inline-flex items-center gap-2
                           rounded-xl
                           border border-brand-400/20
                           bg-brand-400/10
                           px-5 py-3
                           text-sm font-black text-brand-300
                           transition
                           hover:bg-brand-400/15
                           active:scale-95">
                        Open Support

                        <span>→</span>
                    </a>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
    JAVASCRIPT
========================================================= --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            /*
            |--------------------------------------------------------------------------
            | Banner Slider
            |--------------------------------------------------------------------------
            */

            const slides = Array.from(
                document.querySelectorAll('[data-banner-slide]')
            );

            const dots = Array.from(
                document.querySelectorAll('[data-banner-dot]')
            );

            const topPrev = document.getElementById('bannerPrev');
            const topNext = document.getElementById('bannerNext');

            const sliderPrev = document.querySelector('[data-banner-prev]');
            const sliderNext = document.querySelector('[data-banner-next]');

            const slider = document.getElementById('bannerSlider');

            let currentBanner = 0;
            let bannerTimer = null;


            function showBanner(index) {

                if (!slides.length) {
                    return;
                }

                currentBanner = (index + slides.length) % slides.length;

                slides.forEach(function(slide, slideIndex) {

                    if (slideIndex === currentBanner) {
                        slide.classList.remove('hidden');
                    } else {
                        slide.classList.add('hidden');
                    }

                });


                dots.forEach(function(dot, dotIndex) {

                    if (dotIndex === currentBanner) {

                        dot.classList.remove(
                            'w-2',
                            'bg-white/40'
                        );

                        dot.classList.add(
                            'w-6',
                            'bg-white'
                        );

                    } else {

                        dot.classList.remove(
                            'w-6',
                            'bg-white'
                        );

                        dot.classList.add(
                            'w-2',
                            'bg-white/40'
                        );

                    }

                });
            }


            function nextBanner() {
                showBanner(currentBanner + 1);
            }


            function previousBanner() {
                showBanner(currentBanner - 1);
            }


            function startBannerTimer() {

                stopBannerTimer();

                if (slides.length <= 1) {
                    return;
                }

                bannerTimer = setInterval(function() {
                    nextBanner();
                }, 5000);
            }


            function stopBannerTimer() {

                if (bannerTimer) {
                    clearInterval(bannerTimer);
                    bannerTimer = null;
                }

            }


            function resetBannerTimer() {
                startBannerTimer();
            }


            if (slides.length) {

                showBanner(0);
                startBannerTimer();

            }


            [topNext, sliderNext].forEach(function(button) {

                if (!button) {
                    return;
                }

                button.addEventListener('click', function() {

                    nextBanner();
                    resetBannerTimer();

                });

            });


            [topPrev, sliderPrev].forEach(function(button) {

                if (!button) {
                    return;
                }

                button.addEventListener('click', function() {

                    previousBanner();
                    resetBannerTimer();

                });

            });


            dots.forEach(function(dot) {

                dot.addEventListener('click', function() {

                    const index = Number(
                        this.getAttribute('data-banner-dot')
                    );

                    showBanner(index);
                    resetBannerTimer();

                });

            });


            if (slider) {

                slider.addEventListener('mouseenter', function() {
                    stopBannerTimer();
                });

                slider.addEventListener('mouseleave', function() {
                    startBannerTimer();
                });

            }


            /*
            |--------------------------------------------------------------------------
            | Touch / Swipe Banner
            |--------------------------------------------------------------------------
            */

            let touchStartX = 0;
            let touchEndX = 0;


            if (slider) {

                slider.addEventListener(
                    'touchstart',
                    function(event) {

                        touchStartX =
                            event.changedTouches[0].screenX;

                    }, {
                        passive: true
                    }
                );


                slider.addEventListener(
                    'touchend',
                    function(event) {

                        touchEndX =
                            event.changedTouches[0].screenX;

                        const distance =
                            touchStartX - touchEndX;


                        if (Math.abs(distance) < 50) {
                            return;
                        }


                        if (distance > 0) {

                            nextBanner();

                        } else {

                            previousBanner();

                        }


                        resetBannerTimer();

                    }, {
                        passive: true
                    }
                );

            }


            /*
            |--------------------------------------------------------------------------
            | FAQ Accordion
            |--------------------------------------------------------------------------
            */

            const faqButtons =
                document.querySelectorAll('[data-faq-button]');


            faqButtons.forEach(function(button) {

                button.addEventListener('click', function() {

                    const currentItem =
                        this.closest('[data-faq-item]');

                    const currentContent =
                        currentItem.querySelector('[data-faq-content]');

                    const currentIcon =
                        currentItem.querySelector('[data-faq-icon]');

                    const isOpen = !currentContent.classList.contains('hidden');


                    /*
                     * Close Other FAQs
                     */
                    document
                        .querySelectorAll('[data-faq-item]')
                        .forEach(function(item) {

                            if (item === currentItem) {
                                return;
                            }

                            const content =
                                item.querySelector('[data-faq-content]');

                            const icon =
                                item.querySelector('[data-faq-icon]');

                            const itemButton =
                                item.querySelector('[data-faq-button]');


                            content.classList.add('hidden');

                            icon.classList.remove('rotate-45');

                            itemButton.setAttribute(
                                'aria-expanded',
                                'false'
                            );

                        });


                    /*
                     * Toggle Current FAQ
                     */
                    if (isOpen) {

                        currentContent.classList.add('hidden');

                        currentIcon.classList.remove('rotate-45');

                        this.setAttribute(
                            'aria-expanded',
                            'false'
                        );

                    } else {

                        currentContent.classList.remove('hidden');

                        currentIcon.classList.add('rotate-45');

                        this.setAttribute(
                            'aria-expanded',
                            'true'
                        );

                    }

                });

            });

        });
    </script>

@endsection
