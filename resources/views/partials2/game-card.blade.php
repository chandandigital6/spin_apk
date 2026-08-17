@php
    $isPlayStore = $game->distribution_type === 'play_store';

    $description = $game->short_description
        ?: $game->description
        ?: '';

    $category = $game->category ?: 'Other';

    $rating = is_numeric($game->rating)
        ? number_format((float) $game->rating, 1)
        : '0.0';

    $apkSize = $isPlayStore
        ? 'Play Store'
        : ($game->formatted_apk_size ?: '—');

    $downloadText = $isPlayStore
        ? 'Install'
        : 'Download APK';

    $downloadIcon = $isPlayStore
        ? '▶'
        : '↓';
@endphp


<article
    data-game-card
    data-name="{{ strtolower($game->name ?? '') }}"
    data-category="{{ strtolower($category) }}"
    data-description="{{ strtolower(strip_tags($description)) }}"
    data-referral="{{ strtolower($game->referral_code ?? '') }}"
    data-rating="{{ (float) ($game->rating ?? 0) }}"
    class="
        game-card
        group
        relative
        flex
        h-full
        flex-col
        overflow-hidden
        rounded-[1.6rem]
        border
        border-white/10
        bg-white/[0.035]
        p-4
        shadow-lg
        shadow-black/10
        backdrop-blur-xl
        transition
        duration-300

        hover:-translate-y-1
        hover:border-brand-400/20
        hover:bg-white/[0.055]
        hover:shadow-2xl
        hover:shadow-black/20

        sm:p-5
    "
>

    {{-- Decorative Glow --}}
    <div
        class="
            pointer-events-none
            absolute
            -right-12
            -top-12
            h-28
            w-28
            rounded-full
            bg-brand-500/5
            blur-3xl
            transition
            duration-300

            group-hover:bg-brand-500/10
        "
    ></div>


    {{-- =====================================================
        HEADER
    ====================================================== --}}
    <div class="relative flex items-start gap-3">

        {{-- Icon --}}
        <a
            href="{{ route('games.show', $game) }}"
            class="shrink-0"
        >

            @if($game->icon_url)

                <img
                    src="{{ $game->icon_url }}"
                    alt="{{ $game->name }}"
                    loading="lazy"
                    class="
                        h-16
                        w-16
                        rounded-2xl
                        object-cover
                        shadow-lg
                        ring-1
                        ring-white/10
                        transition
                        duration-300

                        group-hover:scale-[1.03]

                        sm:h-[72px]
                        sm:w-[72px]
                    "
                >

            @else

                <div
                    class="
                        grid
                        h-16
                        w-16
                        place-items-center
                        rounded-2xl
                        bg-gradient-to-br
                        from-brand-500/20
                        to-yellow-400/10
                        text-3xl
                        ring-1
                        ring-white/10

                        sm:h-[72px]
                        sm:w-[72px]
                    "
                >
                    🎮
                </div>

            @endif

        </a>


        {{-- Game Information --}}
        <div class="min-w-0 flex-1">

            <div class="flex min-w-0 items-start justify-between gap-2">

                <div class="min-w-0">

                    {{-- Tag --}}
                    @if($game->tag)

                        <span
                            class="
                                block
                                truncate
                                text-[10px]
                                font-black
                                uppercase
                                tracking-[0.16em]
                                text-brand-300
                            "
                        >
                            {{ $game->tag }}
                        </span>

                    @else

                        <span
                            class="
                                block
                                text-[10px]
                                font-black
                                uppercase
                                tracking-[0.16em]
                                text-white/30
                            "
                        >
                            {{ $isPlayStore ? 'Play Store Game' : 'Android Game' }}
                        </span>

                    @endif


                    {{-- Name --}}
                    <a
                        href="{{ route('games.show', $game) }}"
                        class="block"
                    >
                        <h3
                            class="
                                mt-1
                                line-clamp-1
                                text-base
                                font-black
                                leading-6
                                text-white
                                transition

                                group-hover:text-brand-300

                                sm:text-lg
                            "
                        >
                            {{ $game->name }}
                        </h3>
                    </a>

                </div>


                {{-- Rating --}}
                <div
                    class="
                        flex
                        shrink-0
                        items-center
                        gap-1
                        rounded-lg
                        border
                        border-yellow-300/10
                        bg-yellow-300/[0.07]
                        px-2
                        py-1
                    "
                >
                    <span class="text-[10px] text-yellow-300">
                        ★
                    </span>

                    <span class="text-xs font-black text-yellow-300">
                        {{ $rating }}
                    </span>
                </div>

            </div>


            {{-- Category + Version --}}
            <div
                class="
                    mt-1.5
                    flex
                    min-w-0
                    flex-wrap
                    items-center
                    gap-x-1.5
                    gap-y-1
                    text-[11px]
                    text-white/35
                "
            >

                <span class="truncate">
                    {{ $category }}
                </span>

                @if($game->version)
                    <span class="text-white/15">
                        •
                    </span>

                    <span>
                        v{{ $game->version }}
                    </span>
                @endif

            </div>

        </div>

    </div>


    {{-- =====================================================
        DESCRIPTION
    ====================================================== --}}
    <p
        class="
            relative
            mt-4
            line-clamp-2
            min-h-[44px]
            text-[13px]
            leading-[22px]
            text-white/45
        "
    >
        {{ $description ?: 'Game information and download details are available on the details page.' }}
    </p>


    {{-- =====================================================
        SIGNUP BONUS
    ====================================================== --}}
    @if($game->signup_bonus_amount !== null)

        <div
            class="
                relative
                mt-4
                overflow-hidden
                rounded-xl
                border
                border-yellow-300/15
                bg-gradient-to-r
                from-yellow-300/[0.08]
                to-orange-400/[0.035]
                p-3
            "
        >

            <div class="flex items-center justify-between gap-3">

                <div class="min-w-0">

                    <div
                        class="
                            flex
                            items-center
                            gap-1.5
                            text-[9px]
                            font-black
                            uppercase
                            tracking-[0.16em]
                            text-yellow-300
                        "
                    >
                        <span>🎁</span>

                        Signup Bonus
                    </div>

                    <div
                        class="
                            mt-1
                            truncate
                            text-lg
                            font-black
                            text-white
                        "
                    >
                        {{ $game->formatted_signup_bonus }}
                    </div>

                </div>


                <div
                    class="
                        grid
                        h-9
                        w-9
                        shrink-0
                        place-items-center
                        rounded-xl
                        bg-yellow-300/10
                        text-lg
                    "
                >
                    💰
                </div>

            </div>

        </div>

    @endif


    {{-- =====================================================
        GAME META
    ====================================================== --}}
    <div class="relative mt-4 grid grid-cols-2 gap-2">

        {{-- Downloads --}}
        <div
            class="
                rounded-xl
                border
                border-white/[0.05]
                bg-white/[0.035]
                p-3
            "
        >

            <div
                class="
                    flex
                    items-center
                    gap-1.5
                    text-[10px]
                    font-medium
                    text-white/30
                "
            >
                <span>↓</span>

                Downloads
            </div>

            <strong
                class="
                    mt-1.5
                    block
                    truncate
                    text-sm
                    font-black
                    text-white/80
                "
            >
                {{ $game->downloads ?: '—' }}
            </strong>

        </div>


        {{-- Size / Play Store --}}
        <div
            class="
                rounded-xl
                border
                border-white/[0.05]
                bg-white/[0.035]
                p-3
            "
        >

            <div
                class="
                    flex
                    items-center
                    gap-1.5
                    text-[10px]
                    font-medium
                    text-white/30
                "
            >

                @if($isPlayStore)

                    <span>▶</span>
                    Available On

                @else

                    <span>📦</span>
                    APK Size

                @endif

            </div>


            <strong
                class="
                    mt-1.5
                    block
                    truncate
                    text-sm
                    font-black

                    {{ $isPlayStore
                        ? 'text-green-300'
                        : 'text-white/80'
                    }}
                "
            >
                {{ $apkSize }}
            </strong>

        </div>

    </div>


    {{-- =====================================================
        REFERRAL
    ====================================================== --}}
    @if($game->referral_code)

        <div
            class="
                relative
                mt-2
                flex
                items-center
                justify-between
                gap-2
                rounded-xl
                border
                border-brand-400/10
                bg-brand-400/[0.04]
                px-3
                py-2.5
            "
        >

            <div class="min-w-0">

                <span
                    class="
                        block
                        text-[9px]
                        font-bold
                        uppercase
                        tracking-wider
                        text-white/30
                    "
                >
                    Referral Code
                </span>

                <strong
                    class="
                        mt-0.5
                        block
                        truncate
                        font-mono
                        text-xs
                        font-black
                        tracking-wider
                        text-brand-300
                    "
                >
                    {{ $game->referral_code }}
                </strong>

            </div>


            <span
                class="
                    shrink-0
                    rounded-lg
                    bg-brand-500/10
                    px-2
                    py-1
                    text-[9px]
                    font-black
                    text-brand-300
                "
            >
                CODE
            </span>

        </div>

    @endif


    {{-- Spacer --}}
    <div class="flex-1"></div>


    {{-- =====================================================
        BUTTONS
    ====================================================== --}}
    <div
        class="
            relative
            mt-4
            grid
            {{ $game->install_url ? 'grid-cols-2' : 'grid-cols-1' }}
            gap-2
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
                    min-h-[46px]
                    items-center
                    justify-center
                    gap-1.5
                    rounded-xl
                    bg-brand-500
                    px-3
                    py-3
                    text-center
                    text-xs
                    font-black
                    text-white
                    shadow-lg
                    shadow-brand-950/20
                    transition

                    hover:bg-brand-400
                    active:scale-[0.98]

                    sm:text-sm
                "
            >

                <span>
                    {{ $downloadIcon }}
                </span>

                <span class="truncate">
                    {{ $downloadText }}
                </span>

            </a>

        @endif


        <a
            href="{{ route('games.show', $game) }}"
            class="
                inline-flex
                min-h-[46px]
                items-center
                justify-center
                gap-1.5
                rounded-xl
                border
                border-white/10
                bg-white/[0.045]
                px-3
                py-3
                text-center
                text-xs
                font-bold
                text-white/70
                transition

                hover:border-white/20
                hover:bg-white/[0.08]
                hover:text-white
                active:scale-[0.98]

                sm:text-sm
            "
        >
            View Details

            <span>→</span>
        </a>

    </div>

</article>
