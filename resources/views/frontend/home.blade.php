@extends('layouts2.app')

@section('title', 'SPINCRASHAPK - Android Game APK Library')

@section('content')
<section class="mx-auto max-w-7xl px-4 pb-9 pt-14 text-center lg:px-8 lg:pt-20">
    <div class="mx-auto max-w-4xl">
        <div class="mx-auto mb-5 inline-flex items-center gap-2 rounded-full border border-brand-400/20 bg-brand-400/10 px-3 py-1.5 text-sm text-brand-300">
            <span class="h-2 w-2 animate-pulse rounded-full bg-brand-400"></span>
            Multiple Android games in one place
        </div>

        <h1 class="text-4xl font-black leading-tight sm:text-5xl lg:text-6xl">
            Find your next
            <span class="bg-gradient-to-r from-yellow-300 via-yellow-400 to-orange-400 bg-clip-text text-transparent">game APK</span>
        </h1>

        <p class="mx-auto mt-5 max-w-2xl text-base leading-7 text-white/55 sm:text-lg">
            Search games, check referral codes, view full details, download APKs and get daily Telegram updates.
        </p>
    </div>

    <div class="mx-auto mt-9 max-w-3xl rounded-[1.4rem] border border-white/10 bg-white/[.06] p-2 shadow-2xl backdrop-blur-xl">
        <form action="{{ route('games.index') }}" method="GET" class="flex items-center gap-3 rounded-2xl bg-black/20 px-4">
            <span class="text-xl">🔎</span>
            <input name="q" type="search" placeholder="Search all games... e.g. Ludo, Cricket, Card"
                   class="w-full bg-transparent py-4 text-base text-white outline-none placeholder:text-white/30">
            <button class="rounded-xl bg-brand-500 px-4 py-2.5 text-sm font-black hover:bg-brand-400">Search</button>
        </form>
    </div>
</section>

<section id="offers" class="mx-auto max-w-7xl px-4 pb-8 lg:px-8">
    <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="font-bold text-yellow-300">FEATURED UPDATES</p>
            <h2 class="mt-1 text-3xl font-black">Offers & New APKs</h2>
        </div>
        <p class="text-sm text-white/40">Banner data ab controller se aa raha hai.</p>
    </div>

    <div id="bannerRoot"></div>
</section>

<section class="mx-auto max-w-7xl px-4 py-10 lg:px-8">
    <div class="mb-7 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="font-bold text-brand-300">FEATURED GAMES</p>
            <h2 class="mt-1 text-3xl font-black">Explore Games</h2>
        </div>
        <a href="{{ route('games.index') }}" class="rounded-xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-bold hover:bg-white/10">View All Games →</a>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @foreach($featuredGames as $game)
            @include('partials.game-card', ['game' => $game])
        @endforeach
    </div>
</section>

<section id="activity" class="overflow-hidden border-y border-white/10 bg-white/[.025] py-14">
    <div class="mx-auto max-w-7xl px-4 lg:px-8">
        <p class="font-bold text-brand-300">COMMUNITY ACTIVITY</p>
        <h2 class="mt-1 text-3xl font-black">Players activity</h2>
        <p class="mt-2 text-sm text-white/40">Demo/sample values for design preview.</p>
    </div>

    <div class="mt-7 overflow-hidden">
        <div class="ticker gap-4 px-4">
            @for($repeat = 0; $repeat < 2; $repeat++)
                <div class="flex gap-4 pr-4">
                    @foreach([
                        ['Aman','Kanpur','₹420'], ['Rohit','Lucknow','₹680'], ['Sahil','Delhi','₹950'], ['Vikas','Noida','₹510'],
                        ['Ankit','Jaipur','₹760'], ['Rahul','Bhopal','₹1,120'], ['Arjun','Indore','₹390'], ['Mohit','Prayagraj','₹840']
                    ] as $item)
                        <div class="glass min-w-[245px] rounded-2xl p-4">
                            <div class="flex items-center gap-3">
                                <div class="grid h-10 w-10 place-items-center rounded-full bg-brand-500/15 font-black text-brand-300">{{ substr($item[0], 0, 1) }}</div>
                                <div><b>{{ $item[0] }}</b><div class="text-xs text-white/35">{{ $item[1] }}</div></div>
                            </div>
                            <div class="mt-3 text-sm text-white/55">Demo earning activity <b class="text-yellow-300">{{ $item[2] }}</b></div>
                        </div>
                    @endforeach
                </div>
            @endfor
        </div>
    </div>
</section>

<section id="testimonials" class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
    <div class="mb-8 text-center">
        <p class="font-bold text-brand-300">TESTIMONIALS</p>
        <h2 class="mt-1 text-3xl font-black">What users say</h2>
    </div>

    <div class="grid gap-4 md:grid-cols-3">
        <blockquote class="glass rounded-3xl p-6"><p class="leading-7 text-white/70">“Games are easy to find and download from mobile.”</p><footer class="mt-5 text-sm font-bold text-brand-300">Demo User • Kanpur</footer></blockquote>
        <blockquote class="glass rounded-3xl p-6"><p class="leading-7 text-white/70">“Referral codes and game details are easy to check.”</p><footer class="mt-5 text-sm font-bold text-brand-300">Demo User • Lucknow</footer></blockquote>
        <blockquote class="glass rounded-3xl p-6"><p class="leading-7 text-white/70">“Telegram updates make new APKs easy to track.”</p><footer class="mt-5 text-sm font-bold text-brand-300">Demo User • Delhi</footer></blockquote>
    </div>
</section>

<section id="faq" class="mx-auto max-w-4xl px-4 py-16">
    <div class="mb-8 text-center">
        <p class="font-bold text-brand-300">FAQ</p>
        <h2 class="mt-1 text-3xl font-black">Frequently asked questions</h2>
    </div>

    <div class="space-y-3">
        @foreach([
            ['How can I find a game?', 'Use the search on homepage or open All Games and filter by name/category.'],
            ['How do I download an APK?', 'Open a game and click Download APK. Put the actual APK file inside public/apk.'],
            ['Can I see details first?', 'Yes, every game has its own Laravel route and details Blade page.'],
            ['Will this become database driven?', 'Yes. The Blade structure is already prepared; later replace controller sample arrays with Game and Banner model queries.']
        ] as $i => $faq)
            <div class="glass overflow-hidden rounded-2xl">
                <button type="button" onclick="this.nextElementSibling.classList.toggle('hidden')" class="flex w-full items-center justify-between gap-4 p-5 text-left font-bold">
                    <span>{{ $faq[0] }}</span><span class="text-brand-300">+</span>
                </button>
                <div class="{{ $i ? 'hidden' : '' }} px-5 pb-5 text-sm leading-6 text-white/55">{{ $faq[1] }}</div>
            </div>
        @endforeach
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 pb-16 lg:px-8">
    <div class="rounded-[2rem] border border-sky-400/20 bg-gradient-to-br from-sky-500/15 via-brand-950 to-brand-950 p-8 sm:p-10">
        <div class="grid gap-8 lg:grid-cols-2">
            <div>
                <p class="text-sm font-bold text-sky-300">DAILY GAME UPDATES</p>
                <h2 class="mt-2 text-3xl font-black">Join Telegram Channel</h2>
                <p class="mt-3 text-white/55">New APKs, versions, offers and announcements.</p>
                <a target="_blank" rel="noopener" href="https://t.me/spincrashapk" class="mt-5 inline-flex rounded-2xl bg-sky-500 px-6 py-3.5 font-extrabold text-white hover:bg-sky-400">✈ Open @spincrashapk</a>
            </div>
            <div>
                <p class="text-sm font-bold text-brand-300">CUSTOMER SUPPORT</p>
                <h2 class="mt-2 text-3xl font-black">Need Help?</h2>
                <p class="mt-3 text-white/55">APK, download or account-related support ke liye Telegram support open karein.</p>
                <a target="_blank" rel="noopener" href="https://t.me/spincrashapksupport" class="mt-5 inline-flex rounded-2xl border border-brand-400/20 bg-brand-400/10 px-6 py-3.5 font-extrabold text-brand-300 hover:bg-brand-400/15">💬 Open Support</a>
            </div>
        </div>
    </div>
</section>

<script>
    const banners = @json($banners);
    let bannerIndex = 0;
    let bannerTimer = null;

    function showBanner(index) {
        if (!banners.length) return;

        bannerIndex = (index + banners.length) % banners.length;
        const banner = banners[bannerIndex];

        document.getElementById('bannerRoot').innerHTML = `
            <div class="banner-wrap relative overflow-hidden rounded-[2rem] border border-white/10 bg-white/[.04] shadow-2xl">
                <a href="${banner.url}" class="block">
                    <img src="${banner.image}" alt="${banner.title}" class="banner-image h-[210px] w-full object-cover sm:h-[280px] lg:h-[340px]">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/75 via-black/25 to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 p-5 sm:p-8">
                        <span class="rounded-full bg-yellow-300 px-3 py-1 text-xs font-black text-black">${banner.badge}</span>
                        <h3 class="mt-3 max-w-2xl text-2xl font-black sm:text-4xl">${banner.title}</h3>
                        <p class="mt-2 max-w-xl text-sm text-white/65 sm:text-base">${banner.subtitle}</p>
                        <span class="mt-4 inline-flex rounded-xl bg-white px-4 py-2.5 text-sm font-black text-emerald-950">${banner.button} →</span>
                    </div>
                </a>
                <div class="absolute bottom-4 right-4 flex gap-2">
                    ${banners.map((_, i) => `<button onclick="setBanner(${i})" class="h-2.5 rounded-full ${i === bannerIndex ? 'w-7 bg-white' : 'w-2.5 bg-white/40'}"></button>`).join('')}
                </div>
            </div>`;
    }

    function startBanner() {
        clearInterval(bannerTimer);
        bannerTimer = setInterval(() => showBanner(bannerIndex + 1), 5000);
    }

    function setBanner(index) {
        showBanner(index);
        startBanner();
    }

    showBanner(0);
    startBanner();
</script>
@endsection




