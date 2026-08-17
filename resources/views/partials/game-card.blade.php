<article
    class="game-card glass rounded-[1.7rem] p-5"
>

    <div class="flex items-start justify-between gap-3">

        <div class="flex min-w-0 items-center gap-3">

            @if($game->icon_url)

                <img
                    src="{{ $game->icon_url }}"
                    alt="{{ $game->name }}"
                    class="h-16 w-16 rounded-2xl object-cover ring-1 ring-white/10"
                >

            @else

                <div
                    class="grid h-16 w-16 place-items-center rounded-2xl bg-gradient-to-br from-emerald-500/25 to-yellow-400/10 text-3xl ring-1 ring-white/10"
                >
                    🎮
                </div>

            @endif


            <div class="min-w-0">

                @if($game->tag)

                    <span
                        class="text-[10px] font-black uppercase tracking-[.16em] text-brand-300"
                    >
                        {{ $game->tag }}
                    </span>

                @endif


                <h3
                    class="mt-1 truncate text-lg font-black"
                >
                    {{ $game->name }}
                </h3>


                <p class="text-xs text-white/40">
                    {{ $game->category }}

                    @if($game->version)
                        • v{{ $game->version }}
                    @endif
                </p>

            </div>

        </div>


        <span
            class="rounded-lg bg-yellow-300/10 px-2 py-1 text-xs font-bold text-yellow-300"
        >
            ★ {{ $game->rating }}
        </span>

    </div>


    <p
        class="mt-4 line-clamp-2 min-h-[42px] text-sm leading-6 text-white/48"
    >
        {{ $game->short_description ?: $game->description }}
    </p>


    {{-- Signup Bonus --}}
    @if(
        $game->signup_bonus_amount !==
        null
    )

        <div
            class="mt-4 rounded-xl border border-yellow-300/15 bg-yellow-300/[.06] p-3"
        >

            <span
                class="block text-[10px] font-black uppercase tracking-wider text-yellow-300"
            >
                Signup Bonus
            </span>

            <b
                class="mt-1 block text-lg text-white"
            >
                {{ $game->formatted_signup_bonus }}
            </b>

        </div>

    @endif


    <div class="mt-4 grid grid-cols-2 gap-2 text-xs">

        <div
            class="rounded-xl bg-white/[.045] p-3"
        >
            <span
                class="block text-white/35"
            >
                Downloads
            </span>

            <b class="mt-1 block text-sm">
                {{ $game->downloads ?: '—' }}
            </b>
        </div>


        <div
            class="rounded-xl bg-white/[.045] p-3"
        >
            <span
                class="block text-white/35"
            >
                {{ $game->distribution_type === 'play_store'
                    ? 'Available On'
                    : 'APK Size'
                }}
            </span>

            <b class="mt-1 block text-sm">

                @if(
                    $game->distribution_type ===
                    'play_store'
                )
                    Play Store
                @else
                    {{ $game->formatted_apk_size }}
                @endif

            </b>
        </div>

    </div>


    <div class="mt-4 grid grid-cols-2 gap-2">

        @if($game->install_url)

            <a
                href="{{ $game->install_url }}"

                @if(
                    $game->distribution_type ===
                    'play_store'
                )
                    target="_blank"
                    rel="noopener"
                @else
                    download
                @endif

                class="rounded-xl bg-brand-500 px-3 py-3 text-center text-sm font-extrabold hover:bg-brand-400"
            >

                @if(
                    $game->distribution_type ===
                    'play_store'
                )
                    ▶ Install
                @else
                    ⬇ Download
                @endif

            </a>

        @endif


        <a
            href="{{ route(
                'games.show',
                $game
            ) }}"
            class="rounded-xl border border-white/10 bg-white/5 px-3 py-3 text-center text-sm font-bold hover:bg-white/10"
        >
            View Details
        </a>

    </div>

</article>
