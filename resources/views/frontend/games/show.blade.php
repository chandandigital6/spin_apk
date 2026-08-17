@extends('layouts2.app')

@section(
    'title',
    $game->name . ' APK Details | SPINCRASHAPK'
)

@section(
    'meta_description',
    $game->short_description ?: $game->description
)

@section('content')

@php
    $isPlayStore = $game->distribution_type === 'play_store';
    $isApk = $game->distribution_type === 'apk';

    $description = $game->short_description
        ?: $game->description
        ?: 'Game information and download details.';

    $rating = is_numeric($game->rating)
        ? number_format((float) $game->rating, 1)
        : '0.0';

    $category = $game->category ?: 'Android Game';
@endphp


{{-- =========================================================
    PAGE
========================================================= --}}
<section
    class="
        relative
        overflow-hidden
        pb-16
        pt-6

        sm:pt-8
        lg:pb-20
        lg:pt-10
    "
>

    {{-- Background Glow --}}
    <div class="pointer-events-none absolute inset-0 overflow-hidden">

        <div
            class="
                absolute
                -left-40
                top-0
                h-[450px]
                w-[450px]
                rounded-full
                bg-brand-500/[0.08]
                blur-[130px]
            "
        ></div>

        <div
            class="
                absolute
                -right-40
                top-48
                h-[400px]
                w-[400px]
                rounded-full
                bg-yellow-400/[0.04]
                blur-[120px]
            "
        ></div>

    </div>


    <div
        class="
            relative
            mx-auto
            max-w-7xl
            px-4

            sm:px-6
            lg:px-8
        "
    >

        {{-- =================================================
            BREADCRUMB
        ================================================== --}}
        <div
            class="
                mb-5
                flex
                flex-wrap
                items-center
                gap-2
                text-xs
                text-white/35
            "
        >

            <a
                href="{{ url('/') }}"
                class="transition hover:text-white"
            >
                Home
            </a>

            <span class="text-white/15">
                /
            </span>

            <a
                href="{{ route('games.index') }}"
                class="transition hover:text-white"
            >
                Games
            </a>

            <span class="text-white/15">
                /
            </span>

            <span class="max-w-[200px] truncate text-brand-300">
                {{ $game->name }}
            </span>

        </div>


        {{-- =================================================
            HERO CARD
        ================================================== --}}
        <div
            class="
                relative
                overflow-hidden
                rounded-[1.7rem]
                border
                border-white/10
                bg-white/[0.035]
                shadow-2xl
                shadow-black/20
                backdrop-blur-xl

                sm:rounded-[2rem]
            "
        >

            {{-- Hero decoration --}}
            <div
                class="
                    pointer-events-none
                    absolute
                    -right-20
                    -top-20
                    h-80
                    w-80
                    rounded-full
                    bg-brand-500/[0.08]
                    blur-[100px]
                "
            ></div>


            <div
                class="
                    relative
                    p-5

                    sm:p-7
                    lg:p-10
                "
            >

                <div
                    class="
                        grid
                        gap-6

                        md:grid-cols-[170px_1fr]
                        md:items-center

                        lg:grid-cols-[200px_1fr]
                        lg:gap-9
                    "
                >

                    {{-- =====================================
                        ICON
                    ====================================== --}}
                    <div
                        class="
                            flex
                            justify-center

                            md:justify-start
                        "
                    >

                        <div class="relative">

                            @if($game->icon_url)

                                <img
                                    src="{{ $game->icon_url }}"
                                    alt="{{ $game->name }}"
                                    class="
                                        h-32
                                        w-32
                                        rounded-[1.8rem]
                                        object-cover
                                        shadow-2xl
                                        shadow-black/30
                                        ring-1
                                        ring-white/10

                                        sm:h-40
                                        sm:w-40

                                        lg:h-44
                                        lg:w-44
                                    "
                                >

                            @else

                                <div
                                    class="
                                        grid
                                        h-32
                                        w-32
                                        place-items-center
                                        rounded-[1.8rem]
                                        border
                                        border-white/10
                                        bg-gradient-to-br
                                        from-brand-500/20
                                        to-yellow-400/10
                                        text-5xl
                                        shadow-2xl

                                        sm:h-40
                                        sm:w-40

                                        lg:h-44
                                        lg:w-44
                                    "
                                >
                                    🎮
                                </div>

                            @endif


                            {{-- Store badge --}}
                            <div
                                class="
                                    absolute
                                    -bottom-2
                                    left-1/2
                                    -translate-x-1/2
                                    whitespace-nowrap
                                    rounded-full
                                    border
                                    border-white/10
                                    bg-[#07130f]
                                    px-3
                                    py-1.5
                                    text-[9px]
                                    font-black
                                    uppercase
                                    tracking-wider
                                    shadow-xl

                                    {{ $isPlayStore
                                        ? 'text-green-300'
                                        : 'text-brand-300'
                                    }}
                                "
                            >
                                {{ $isPlayStore
                                    ? '▶ Play Store'
                                    : '↓ Android APK'
                                }}
                            </div>

                        </div>

                    </div>


                    {{-- =====================================
                        CONTENT
                    ====================================== --}}
                    <div class="min-w-0 text-center md:text-left">

                        {{-- Badges --}}
                        <div
                            class="
                                flex
                                flex-wrap
                                justify-center
                                gap-2

                                md:justify-start
                            "
                        >

                            {{-- Category --}}
                            <span
                                class="
                                    inline-flex
                                    items-center
                                    rounded-full
                                    border
                                    border-brand-400/20
                                    bg-brand-400/10
                                    px-3
                                    py-1.5
                                    text-[10px]
                                    font-black
                                    uppercase
                                    tracking-wider
                                    text-brand-300
                                "
                            >
                                {{ $category }}
                            </span>


                            {{-- Distribution --}}
                            @if($isPlayStore)

                                <span
                                    class="
                                        inline-flex
                                        items-center
                                        gap-1
                                        rounded-full
                                        border
                                        border-green-400/15
                                        bg-green-400/[0.07]
                                        px-3
                                        py-1.5
                                        text-[10px]
                                        font-black
                                        uppercase
                                        tracking-wider
                                        text-green-300
                                    "
                                >
                                    <span>▶</span>

                                    Google Play
                                </span>

                            @else

                                <span
                                    class="
                                        inline-flex
                                        items-center
                                        gap-1
                                        rounded-full
                                        border
                                        border-white/10
                                        bg-white/5
                                        px-3
                                        py-1.5
                                        text-[10px]
                                        font-black
                                        uppercase
                                        tracking-wider
                                        text-white/60
                                    "
                                >
                                    Android APK
                                </span>

                            @endif


                            {{-- Rating --}}
                            <span
                                class="
                                    inline-flex
                                    items-center
                                    gap-1.5
                                    rounded-full
                                    border
                                    border-yellow-300/15
                                    bg-yellow-300/[0.07]
                                    px-3
                                    py-1.5
                                    text-[10px]
                                    font-black
                                    text-yellow-300
                                "
                            >
                                ★ {{ $rating }}
                            </span>


                            @if($game->tag)

                                <span
                                    class="
                                        inline-flex
                                        items-center
                                        rounded-full
                                        border
                                        border-white/10
                                        bg-white/5
                                        px-3
                                        py-1.5
                                        text-[10px]
                                        font-black
                                        uppercase
                                        tracking-wider
                                        text-white/50
                                    "
                                >
                                    {{ $game->tag }}
                                </span>

                            @endif

                        </div>


                        {{-- Name --}}
                        <h1
                            class="
                                mt-4
                                break-words
                                text-3xl
                                font-black
                                leading-[1.1]
                                tracking-tight
                                text-white

                                sm:text-4xl
                                lg:text-5xl
                                xl:text-6xl
                            "
                        >
                            {{ $game->name }}
                        </h1>


                        {{-- Description --}}
                        <p
                            class="
                                mx-auto
                                mt-4
                                max-w-3xl
                                text-sm
                                leading-7
                                text-white/50

                                md:mx-0

                                sm:text-base
                            "
                        >
                            {{ $description }}
                        </p>


                        {{-- Buttons --}}
                        <div
                            class="
                                mt-6
                                flex
                                flex-col
                                justify-center
                                gap-2.5

                                sm:flex-row
                                sm:flex-wrap

                                md:justify-start
                            "
                        >

                            @if($game->install_url)

                                <a
                                    href="{{ $game->install_url }}"

                                    @if($isPlayStore)
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    @else
                                        download
                                    @endif

                                    class="
                                        inline-flex
                                        min-h-[50px]
                                        items-center
                                        justify-center
                                        gap-2
                                        rounded-xl
                                        bg-brand-500
                                        px-6
                                        py-3
                                        text-sm
                                        font-black
                                        text-white
                                        shadow-lg
                                        shadow-brand-950/30
                                        transition

                                        hover:-translate-y-0.5
                                        hover:bg-brand-400

                                        active:scale-[0.98]
                                    "
                                >

                                    @if($isPlayStore)

                                        <span>
                                            ▶
                                        </span>

                                        Get on Play Store

                                    @else

                                        <span>
                                            ↓
                                        </span>

                                        Download APK

                                    @endif

                                </a>

                            @endif


                            <a
                                href="https://t.me/spincrashapk"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="
                                    inline-flex
                                    min-h-[50px]
                                    items-center
                                    justify-center
                                    gap-2
                                    rounded-xl
                                    border
                                    border-sky-400/20
                                    bg-sky-400/[0.08]
                                    px-6
                                    py-3
                                    text-sm
                                    font-black
                                    text-sky-300
                                    transition

                                    hover:border-sky-400/30
                                    hover:bg-sky-400/[0.13]
                                "
                            >
                                <span>
                                    ✈
                                </span>

                                Daily Updates
                            </a>


                            <a
                                href="{{ route('games.index') }}"
                                class="
                                    inline-flex
                                    min-h-[50px]
                                    items-center
                                    justify-center
                                    gap-2
                                    rounded-xl
                                    border
                                    border-white/10
                                    bg-white/[0.04]
                                    px-5
                                    py-3
                                    text-sm
                                    font-bold
                                    text-white/60
                                    transition

                                    hover:bg-white/[0.08]
                                    hover:text-white
                                "
                            >
                                ← All Games
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- =================================================
            STATS
        ================================================== --}}
        <div
            class="
                mt-4
                grid
                grid-cols-2
                gap-2.5

                sm:grid-cols-3

                lg:grid-cols-5
                lg:gap-3
            "
        >

            {{-- Version --}}
            <div
                class="
                    rounded-2xl
                    border
                    border-white/10
                    bg-white/[0.035]
                    p-4

                    sm:p-5
                "
            >

                <div
                    class="
                        flex
                        items-center
                        gap-2
                        text-[9px]
                        font-black
                        uppercase
                        tracking-[0.15em]
                        text-white/30
                    "
                >
                    <span>⚙</span>

                    Version
                </div>

                <strong
                    class="
                        mt-2
                        block
                        truncate
                        text-base
                        font-black
                        text-white

                        sm:text-lg
                    "
                >
                    {{ $game->version ?: '—' }}
                </strong>

            </div>


            {{-- Size --}}
            <div
                class="
                    rounded-2xl
                    border
                    border-white/10
                    bg-white/[0.035]
                    p-4

                    sm:p-5
                "
            >

                <div
                    class="
                        flex
                        items-center
                        gap-2
                        text-[9px]
                        font-black
                        uppercase
                        tracking-[0.15em]
                        text-white/30
                    "
                >
                    <span>
                        {{ $isPlayStore ? '▶' : '📦' }}
                    </span>

                    {{ $isPlayStore ? 'Available On' : 'APK Size' }}
                </div>

                <strong
                    class="
                        mt-2
                        block
                        truncate
                        text-base
                        font-black

                        {{ $isPlayStore
                            ? 'text-green-300'
                            : 'text-white'
                        }}

                        sm:text-lg
                    "
                >
                    {{ $isPlayStore
                        ? 'Play Store'
                        : ($game->formatted_apk_size ?: '—')
                    }}
                </strong>

            </div>


            {{-- Downloads --}}
            <div
                class="
                    rounded-2xl
                    border
                    border-white/10
                    bg-white/[0.035]
                    p-4

                    sm:p-5
                "
            >

                <div
                    class="
                        flex
                        items-center
                        gap-2
                        text-[9px]
                        font-black
                        uppercase
                        tracking-[0.15em]
                        text-white/30
                    "
                >
                    <span>↓</span>

                    Downloads
                </div>

                <strong
                    class="
                        mt-2
                        block
                        truncate
                        text-base
                        font-black
                        text-white

                        sm:text-lg
                    "
                >
                    {{ $game->downloads ?: '—' }}
                </strong>

            </div>


            {{-- People Earning --}}
            <div
                class="
                    rounded-2xl
                    border
                    border-yellow-300/10
                    bg-yellow-300/[0.035]
                    p-4

                    sm:p-5
                "
            >

                <div
                    class="
                        flex
                        items-center
                        gap-2
                        text-[9px]
                        font-black
                        uppercase
                        tracking-[0.15em]
                        text-white/30
                    "
                >
                    <span>👥</span>

                    People Earning
                </div>

                <strong
                    class="
                        mt-2
                        block
                        truncate
                        text-base
                        font-black
                        text-yellow-300

                        sm:text-lg
                    "
                >
                    {{ $game->people_earning ?: '—' }}
                </strong>

            </div>


            {{-- Rating --}}
            <div
                class="
                    col-span-2
                    rounded-2xl
                    border
                    border-yellow-300/10
                    bg-yellow-300/[0.035]
                    p-4

                    sm:col-span-1
                    sm:p-5
                "
            >

                <div
                    class="
                        flex
                        items-center
                        gap-2
                        text-[9px]
                        font-black
                        uppercase
                        tracking-[0.15em]
                        text-white/30
                    "
                >
                    <span>★</span>

                    Rating
                </div>

                <strong
                    class="
                        mt-2
                        block
                        text-base
                        font-black
                        text-yellow-300

                        sm:text-lg
                    "
                >
                    {{ $rating }} / 5
                </strong>

            </div>

        </div>


        {{-- =================================================
            MAIN CONTENT
        ================================================== --}}
        <div
            class="
                mt-5
                grid
                gap-5

                lg:grid-cols-[minmax(0,1fr)_350px]
            "
        >

            {{-- =============================================
                LEFT SIDE
            ============================================== --}}
            <div class="space-y-5">


                {{-- =========================================
                    SIGNUP BONUS
                ========================================== --}}
                @if($game->signup_bonus_amount !== null)

                    <section
                        class="
                            relative
                            overflow-hidden
                            rounded-[1.6rem]
                            border
                            border-yellow-300/15
                            bg-gradient-to-br
                            from-yellow-300/[0.09]
                            via-orange-400/[0.035]
                            to-white/[0.02]
                            p-5

                            sm:p-6
                        "
                    >

                        <div
                            class="
                                pointer-events-none
                                absolute
                                -right-12
                                -top-12
                                h-40
                                w-40
                                rounded-full
                                bg-yellow-300/10
                                blur-[70px]
                            "
                        ></div>


                        <div
                            class="
                                relative
                                flex
                                flex-col
                                gap-5

                                sm:flex-row
                                sm:items-center
                                sm:justify-between
                            "
                        >

                            <div class="flex items-center gap-4">

                                <div
                                    class="
                                        grid
                                        h-14
                                        w-14
                                        shrink-0
                                        place-items-center
                                        rounded-2xl
                                        border
                                        border-yellow-300/15
                                        bg-yellow-300/10
                                        text-2xl
                                    "
                                >
                                    🎁
                                </div>


                                <div>

                                    <p
                                        class="
                                            text-[10px]
                                            font-black
                                            uppercase
                                            tracking-[0.18em]
                                            text-yellow-300
                                        "
                                    >
                                        Signup Bonus
                                    </p>


                                    <h2
                                        class="
                                            mt-1
                                            text-2xl
                                            font-black
                                            text-white

                                            sm:text-3xl
                                        "
                                    >
                                        {{ $game->formatted_signup_bonus }}
                                    </h2>


                                    @if($game->signup_bonus_label)

                                        <p
                                            class="
                                                mt-1
                                                text-sm
                                                text-white/45
                                            "
                                        >
                                            {{ $game->signup_bonus_label }}
                                        </p>

                                    @endif

                                </div>

                            </div>


                            @if($game->install_url)

                                <a
                                    href="{{ $game->install_url }}"

                                    @if($isPlayStore)
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    @else
                                        download
                                    @endif

                                    class="
                                        inline-flex
                                        min-h-[48px]
                                        items-center
                                        justify-center
                                        gap-2
                                        rounded-xl
                                        bg-yellow-300
                                        px-5
                                        py-3
                                        text-sm
                                        font-black
                                        text-black
                                        transition

                                        hover:bg-yellow-200
                                        active:scale-[0.98]
                                    "
                                >
                                    @if($isPlayStore)

                                        ▶ Install Now

                                    @else

                                        ↓ Download Now

                                    @endif
                                </a>

                            @endif

                        </div>

                    </section>

                @endif


                {{-- =========================================
                    REFERRAL
                ========================================== --}}
                @if($game->referral_code || $game->referral_bonus)

                    <section
                        class="
                            rounded-[1.6rem]
                            border
                            border-white/10
                            bg-white/[0.035]
                            p-5

                            sm:p-6
                        "
                    >

                        <div class="flex items-center gap-3">

                            <div
                                class="
                                    grid
                                    h-11
                                    w-11
                                    shrink-0
                                    place-items-center
                                    rounded-xl
                                    bg-brand-500/10
                                    text-lg
                                "
                            >
                                🎁
                            </div>


                            <div>

                                <p
                                    class="
                                        text-[9px]
                                        font-black
                                        uppercase
                                        tracking-[0.17em]
                                        text-brand-300
                                    "
                                >
                                    Referral
                                </p>

                                <h2
                                    class="
                                        mt-0.5
                                        text-lg
                                        font-black
                                        text-white

                                        sm:text-xl
                                    "
                                >
                                    Get Started With Referral
                                </h2>

                            </div>

                        </div>


                        <div
                            class="
                                mt-5
                                rounded-2xl
                                border
                                border-brand-400/10
                                bg-brand-400/[0.035]
                                p-4

                                sm:p-5
                            "
                        >

                            <div
                                class="
                                    flex
                                    flex-col
                                    gap-4

                                    sm:flex-row
                                    sm:items-center
                                    sm:justify-between
                                "
                            >

                                <div class="min-w-0">

                                    @if($game->referral_code)

                                        <p
                                            class="
                                                text-[10px]
                                                font-bold
                                                uppercase
                                                tracking-wider
                                                text-white/30
                                            "
                                        >
                                            Your Referral Code
                                        </p>


                                        <div
                                            id="referralCode"
                                            class="
                                                mt-1
                                                break-all
                                                font-mono
                                                text-xl
                                                font-black
                                                tracking-[0.16em]
                                                text-yellow-300

                                                sm:text-2xl
                                            "
                                        >
                                            {{ $game->referral_code }}
                                        </div>

                                    @endif


                                    @if($game->referral_bonus)

                                        <p
                                            class="
                                                mt-2
                                                text-sm
                                                font-medium
                                                leading-6
                                                text-white/50
                                            "
                                        >
                                            {{ $game->referral_bonus }}
                                        </p>

                                    @endif

                                </div>


                                @if($game->referral_code)

                                    <button
                                        id="copyReferralButton"
                                        type="button"
                                        onclick="copyReferral()"
                                        class="
                                            inline-flex
                                            shrink-0
                                            items-center
                                            justify-center
                                            gap-2
                                            rounded-xl
                                            bg-yellow-300
                                            px-5
                                            py-3
                                            text-sm
                                            font-black
                                            text-black
                                            transition

                                            hover:bg-yellow-200
                                            active:scale-[0.98]
                                        "
                                    >
                                        <span>
                                            📋
                                        </span>

                                        <span id="copyButtonText">
                                            Copy Code
                                        </span>
                                    </button>

                                @endif

                            </div>

                        </div>


                        <p
                            id="copyMessage"
                            class="
                                mt-3
                                hidden
                                text-xs
                                font-bold
                                text-brand-300
                            "
                        >
                            ✓ Referral code copied successfully.
                        </p>

                    </section>

                @endif


                {{-- =========================================
                    ABOUT GAME
                ========================================== --}}
                <section
                    class="
                        rounded-[1.6rem]
                        border
                        border-white/10
                        bg-white/[0.035]
                        p-5

                        sm:p-6
                    "
                >

                    <div class="flex items-center gap-3">

                        <div
                            class="
                                grid
                                h-10
                                w-10
                                place-items-center
                                rounded-xl
                                bg-brand-500/10
                                text-lg
                            "
                        >
                            🎮
                        </div>


                        <div>

                            <p
                                class="
                                    text-[9px]
                                    font-black
                                    uppercase
                                    tracking-[0.17em]
                                    text-brand-300
                                "
                            >
                                Game Details
                            </p>

                            <h2
                                class="
                                    text-xl
                                    font-black
                                    text-white
                                "
                            >
                                About {{ $game->name }}
                            </h2>

                        </div>

                    </div>


                    <div
                        class="
                            mt-5
                            border-t
                            border-white/[0.06]
                            pt-5
                        "
                    >

                        <p
                            class="
                                whitespace-pre-line
                                text-sm
                                leading-7
                                text-white/50

                                sm:text-[15px]
                                sm:leading-8
                            "
                        >
                            {{ $game->description ?: $description }}
                        </p>

                    </div>

                </section>

            </div>


            {{-- =============================================
                RIGHT SIDE
            ============================================== --}}
            <aside class="space-y-5">

                {{-- =========================================
                    GAME INFORMATION
                ========================================== --}}
                <section
                    class="
                        rounded-[1.6rem]
                        border
                        border-white/10
                        bg-white/[0.035]
                        p-5
                    "
                >

                    <div class="flex items-center gap-3">

                        <div
                            class="
                                grid
                                h-10
                                w-10
                                place-items-center
                                rounded-xl
                                bg-white/5
                                text-lg
                            "
                        >
                            ℹ️
                        </div>


                        <div>

                            <p
                                class="
                                    text-[9px]
                                    font-black
                                    uppercase
                                    tracking-[0.17em]
                                    text-brand-300
                                "
                            >
                                Information
                            </p>

                            <h2
                                class="
                                    text-lg
                                    font-black
                                    text-white
                                "
                            >
                                Game Information
                            </h2>

                        </div>

                    </div>


                    <div class="mt-5 space-y-0">

                        @foreach([
                            [
                                'label' => 'Category',
                                'value' => $game->category,
                                'icon' => '🎮'
                            ],
                            [
                                'label' => 'Developer',
                                'value' => $game->developer,
                                'icon' => '👨‍💻'
                            ],
                            [
                                'label' => 'Version',
                                'value' => $game->version,
                                'icon' => '⚙'
                            ],
                            [
                                'label' => 'Minimum Android',
                                'value' => $game->min_android,
                                'icon' => '🤖'
                            ],
                            [
                                'label' => 'Available On',
                                'value' => $isPlayStore
                                    ? 'Google Play Store'
                                    : 'Direct APK',
                                'icon' => $isPlayStore ? '▶' : '↓'
                            ],
                            [
                                'label' => 'App Size',
                                'value' => $isApk
                                    ? $game->formatted_apk_size
                                    : 'Managed by Play Store',
                                'icon' => '📦'
                            ],
                        ] as $row)

                            <div
                                class="
                                    flex
                                    items-center
                                    justify-between
                                    gap-4
                                    border-b
                                    border-white/[0.06]
                                    py-3.5

                                    first:pt-0
                                    last:border-0
                                    last:pb-0
                                "
                            >

                                <div
                                    class="
                                        flex
                                        min-w-0
                                        items-center
                                        gap-2.5
                                    "
                                >

                                    <span
                                        class="
                                            grid
                                            h-8
                                            w-8
                                            shrink-0
                                            place-items-center
                                            rounded-lg
                                            bg-white/[0.04]
                                            text-xs
                                        "
                                    >
                                        {{ $row['icon'] }}
                                    </span>

                                    <span
                                        class="
                                            text-xs
                                            font-medium
                                            text-white/35
                                        "
                                    >
                                        {{ $row['label'] }}
                                    </span>

                                </div>


                                <strong
                                    class="
                                        max-w-[52%]
                                        break-words
                                        text-right
                                        text-xs
                                        font-bold
                                        text-white/75
                                    "
                                >
                                    {{ $row['value'] ?: '—' }}
                                </strong>

                            </div>

                        @endforeach

                    </div>

                </section>


                {{-- =========================================
                    DOWNLOAD CARD
                ========================================== --}}
                <section
                    class="
                        overflow-hidden
                        rounded-[1.6rem]
                        border
                        border-brand-400/15
                        bg-gradient-to-br
                        from-brand-500/[0.09]
                        to-white/[0.025]
                        p-5
                    "
                >

                    <div
                        class="
                            grid
                            h-11
                            w-11
                            place-items-center
                            rounded-xl
                            bg-brand-500/15
                            text-xl
                        "
                    >
                        {{ $isPlayStore ? '▶' : '↓' }}
                    </div>


                    <p
                        class="
                            mt-4
                            text-[9px]
                            font-black
                            uppercase
                            tracking-[0.17em]
                            text-brand-300
                        "
                    >
                        {{ $isPlayStore
                            ? 'Google Play Store'
                            : 'APK Download'
                        }}
                    </p>


                    <h3
                        class="
                            mt-1
                            text-xl
                            font-black
                            text-white
                        "
                    >
                        {{ $isPlayStore
                            ? 'Install ' . $game->name
                            : 'Download ' . $game->name
                        }}
                    </h3>


                    <p
                        class="
                            mt-2
                            text-xs
                            leading-5
                            text-white/40
                        "
                    >
                        @if($isPlayStore)

                            Open the official Play Store page to install the game.

                        @else

                            Download the Android APK directly to your device.

                        @endif
                    </p>


                    @if($game->install_url)

                        <a
                            href="{{ $game->install_url }}"

                            @if($isPlayStore)
                                target="_blank"
                                rel="noopener noreferrer"
                            @else
                                download
                            @endif

                            class="
                                mt-5
                                inline-flex
                                w-full
                                min-h-[48px]
                                items-center
                                justify-center
                                gap-2
                                rounded-xl
                                bg-brand-500
                                px-4
                                py-3
                                text-sm
                                font-black
                                text-white
                                transition

                                hover:bg-brand-400
                                active:scale-[0.98]
                            "
                        >
                            @if($isPlayStore)

                                ▶ Install Now

                            @else

                                ↓ Download APK

                            @endif
                        </a>

                    @else

                        <div
                            class="
                                mt-5
                                rounded-xl
                                border
                                border-white/10
                                bg-white/[0.035]
                                px-4
                                py-3
                                text-center
                                text-xs
                                font-bold
                                text-white/35
                            "
                        >
                            Download link not available
                        </div>

                    @endif

                </section>


                {{-- =========================================
                    TELEGRAM SUPPORT
                ========================================== --}}
                <section
                    class="
                        rounded-[1.6rem]
                        border
                        border-sky-400/15
                        bg-sky-400/[0.045]
                        p-5
                    "
                >

                    <div class="flex items-center gap-3">

                        <div
                            class="
                                grid
                                h-10
                                w-10
                                shrink-0
                                place-items-center
                                rounded-xl
                                bg-sky-500
                                text-lg
                                text-white
                            "
                        >
                            ✈
                        </div>


                        <div>

                            <p
                                class="
                                    text-[9px]
                                    font-black
                                    uppercase
                                    tracking-[0.15em]
                                    text-sky-300
                                "
                            >
                                Telegram
                            </p>

                            <h3
                                class="
                                    text-sm
                                    font-black
                                    text-white
                                "
                            >
                                Get Daily Updates
                            </h3>

                        </div>

                    </div>


                    <p
                        class="
                            mt-3
                            text-xs
                            leading-5
                            text-white/40
                        "
                    >
                        Latest game APKs, versions, referral updates and announcements.
                    </p>


                    <a
                        href="https://t.me/spincrashapk"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="
                            mt-4
                            inline-flex
                            w-full
                            items-center
                            justify-center
                            gap-2
                            rounded-xl
                            border
                            border-sky-400/20
                            bg-sky-400/10
                            px-4
                            py-3
                            text-xs
                            font-black
                            text-sky-300
                            transition

                            hover:bg-sky-400/15
                        "
                    >
                        Join @spincrashapk

                        <span>→</span>
                    </a>

                </section>

            </aside>

        </div>

    </div>

</section>


{{-- =========================================================
    MOBILE STICKY DOWNLOAD BUTTON
========================================================= --}}
@if($game->install_url)

    <div
        class="
            fixed
            inset-x-0
            bottom-0
            z-40
            border-t
            border-white/10
            bg-[#06110d]/95
            p-3
            backdrop-blur-xl

            lg:hidden
        "
    >

        <div
            class="
                mx-auto
                flex
                max-w-2xl
                items-center
                gap-3
            "
        >

            <div class="min-w-0 flex-1">

                <p
                    class="
                        truncate
                        text-xs
                        font-black
                        text-white
                    "
                >
                    {{ $game->name }}
                </p>

                <p
                    class="
                        mt-0.5
                        text-[10px]
                        text-white/35
                    "
                >
                    {{ $isPlayStore
                        ? 'Available on Play Store'
                        : ($game->formatted_apk_size ?: 'Android APK')
                    }}
                </p>

            </div>


            <a
                href="{{ $game->install_url }}"

                @if($isPlayStore)
                    target="_blank"
                    rel="noopener noreferrer"
                @else
                    download
                @endif

                class="
                    inline-flex
                    shrink-0
                    items-center
                    justify-center
                    gap-1.5
                    rounded-xl
                    bg-brand-500
                    px-4
                    py-3
                    text-xs
                    font-black
                    text-white
                "
            >
                @if($isPlayStore)

                    ▶ Install

                @else

                    ↓ Download

                @endif
            </a>

        </div>

    </div>

@endif


{{-- =========================================================
    JAVASCRIPT
========================================================= --}}
<script>
    function copyReferral() {

        const referralElement =
            document.getElementById('referralCode');

        const message =
            document.getElementById('copyMessage');

        const buttonText =
            document.getElementById('copyButtonText');


        if (!referralElement) {
            return;
        }


        const referralCode =
            referralElement.textContent.trim();


        function copied() {

            if (message) {

                message.classList.remove('hidden');

                setTimeout(function () {

                    message.classList.add('hidden');

                }, 2500);

            }


            if (buttonText) {

                buttonText.textContent =
                    'Copied!';


                setTimeout(function () {

                    buttonText.textContent =
                        'Copy Code';

                }, 2000);

            }

        }


        if (
            navigator.clipboard &&
            window.isSecureContext
        ) {

            navigator.clipboard
                .writeText(referralCode)
                .then(copied)
                .catch(function () {
                    fallbackCopy(referralCode);
                });

        } else {

            fallbackCopy(referralCode);

        }

    }


    function fallbackCopy(text) {

        const textarea =
            document.createElement('textarea');

        textarea.value = text;

        textarea.style.position =
            'fixed';

        textarea.style.left =
            '-999999px';

        document.body.appendChild(
            textarea
        );

        textarea.focus();
        textarea.select();


        try {

            document.execCommand(
                'copy'
            );

            const message =
                document.getElementById('copyMessage');

            const buttonText =
                document.getElementById('copyButtonText');


            if (message) {

                message.classList.remove('hidden');

                setTimeout(function () {

                    message.classList.add('hidden');

                }, 2500);

            }


            if (buttonText) {

                buttonText.textContent =
                    'Copied!';

                setTimeout(function () {

                    buttonText.textContent =
                        'Copy Code';

                }, 2000);

            }

        } catch (error) {

            console.error(
                'Unable to copy referral code.',
                error
            );

        }


        document.body.removeChild(
            textarea
        );

    }
</script>

@endsection
