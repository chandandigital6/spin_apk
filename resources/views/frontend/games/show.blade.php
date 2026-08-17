@extends('layouts2.app')

@section('title', $game['name'] . ' APK Details | SPINCRASHAPK')
@section('meta_description', $game['description'])

@section('content')
<section class="mx-auto max-w-7xl px-4 py-8 lg:px-8 lg:py-12">
    <div class="glass overflow-hidden rounded-[2rem] shadow-glow">
        <div class="relative p-5 sm:p-8 lg:p-10">
            <div class="absolute right-0 top-0 h-64 w-64 rounded-full bg-brand-500/10 blur-3xl"></div>

            <div class="relative grid items-center gap-7 md:grid-cols-[190px_1fr]">
                @if(!empty($game['icon']))
                    <img src="{{ asset($game['icon']) }}" class="h-36 w-36 rounded-[2rem] object-cover shadow-2xl ring-1 ring-white/10 sm:h-44 sm:w-44" alt="{{ $game['name'] }}">
                @else
                    <div class="grid h-36 w-36 place-items-center rounded-[2rem] bg-gradient-to-br from-emerald-500/25 to-yellow-400/10 text-6xl ring-1 ring-white/10 sm:h-44 sm:w-44">{{ $game['emoji'] ?? '🎮' }}</div>
                @endif

                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full border border-brand-400/20 bg-brand-400/10 px-3 py-1 text-xs font-black uppercase tracking-wider text-brand-300">{{ $game['category'] }}</span>
                        <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs font-bold text-white/45">ANDROID APK</span>
                        <span class="rounded-full border border-yellow-300/15 bg-yellow-300/[.08] px-3 py-1 text-xs font-bold text-yellow-300">★ {{ $game['rating'] }}</span>
                    </div>

                    <h1 class="mt-4 text-4xl font-black leading-tight sm:text-5xl lg:text-6xl">{{ $game['name'] }}</h1>
                    <p class="mt-4 max-w-3xl leading-7 text-white/55">{{ $game['description'] }}</p>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ asset($game['apk']) }}" download class="rounded-2xl bg-brand-500 px-6 py-3.5 font-extrabold hover:bg-brand-400">⬇ Download APK</a>
                        <a href="https://t.me/spincrashapk" target="_blank" rel="noopener" class="rounded-2xl border border-sky-400/20 bg-sky-400/10 px-6 py-3.5 font-bold text-sky-300 hover:bg-sky-400/15">✈ Daily Updates</a>
                        <a href="https://t.me/spincrashapksupport" target="_blank" rel="noopener" class="rounded-2xl border border-white/10 bg-white/5 px-6 py-3.5 font-bold hover:bg-white/10">💬 Customer Support</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
        @foreach([
            ['VERSION', $game['version'], ''],
            ['APK SIZE', $game['size'], ''],
            ['DOWNLOADS*', $game['downloads'], ''],
            ['PEOPLE EARNING*', $game['earning'], 'text-yellow-300'],
            ['RATING*', $game['rating'].' ★', '']
        ] as $stat)
            <div class="glass rounded-2xl p-5">
                <span class="text-xs text-white/35">{{ $stat[0] }}</span>
                <b class="mt-2 block text-xl {{ $stat[2] }}">{{ $stat[1] }}</b>
            </div>
        @endforeach
    </div>

    <p class="mt-3 text-xs text-white/30">*Demo/sample values. Replace with verified live data before publication.</p>

    <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_360px]">
        <div class="space-y-5">
            <div class="glass rounded-3xl p-6 sm:p-7">
                <div class="flex items-center gap-3">
                    <span class="grid h-11 w-11 place-items-center rounded-2xl bg-brand-500/15 text-xl">🎁</span>
                    <div>
                        <p class="text-xs font-black uppercase tracking-widest text-brand-300">Referral Code</p>
                        <h2 class="text-2xl font-black">Get started with referral</h2>
                    </div>
                </div>

                <div class="mt-5 flex flex-col gap-3 rounded-2xl border border-yellow-300/15 bg-yellow-300/[.06] p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-xs text-white/40">Your referral code</p>
                        <div id="referralCode" class="mt-1 font-mono text-2xl font-black tracking-[.18em] text-yellow-300">{{ $game['referral_code'] }}</div>
                        <div class="mt-1 text-sm font-bold text-white/60">{{ $game['referral_bonus'] }}</div>
                    </div>

                    <button type="button" onclick="copyReferral()" class="rounded-xl bg-yellow-300 px-5 py-3 text-sm font-black text-black hover:bg-yellow-200">📋 Copy Code</button>
                </div>

                <p id="copyMessage" class="mt-3 hidden text-sm font-bold text-brand-300">Referral code copied.</p>
            </div>

            <div class="glass rounded-3xl p-6 sm:p-7">
                <h2 class="text-2xl font-black">About {{ $game['name'] }}</h2>
                <p class="mt-4 leading-7 text-white/58">{{ $game['description'] }} This section is ready for your full game description, rules, screenshots and update history.</p>
            </div>

            <div class="glass rounded-3xl p-6 sm:p-7">
                <h2 class="text-2xl font-black">Game highlights</h2>
                <ul class="mt-5 grid gap-3 text-white/62 sm:grid-cols-2">
                    <li class="rounded-xl bg-white/[.035] p-3">✓ Android-ready APK</li>
                    <li class="rounded-xl bg-white/[.035] p-3">✓ Fast direct download</li>
                    <li class="rounded-xl bg-white/[.035] p-3">✓ Version & size information</li>
                    <li class="rounded-xl bg-white/[.035] p-3">✓ Telegram daily updates</li>
                    <li class="rounded-xl bg-white/[.035] p-3">✓ Customer support</li>
                    <li class="rounded-xl bg-white/[.035] p-3">✓ Referral code section</li>
                </ul>
            </div>
        </div>

        <aside class="space-y-5">
            <div class="glass rounded-3xl p-6">
                <h3 class="text-xl font-black">App information</h3>
                <div class="mt-5 space-y-3 text-sm">
                    @foreach([
                        ['Category', $game['category']],
                        ['Developer', $game['developer']],
                        ['Updated', $game['updated']],
                        ['Version', $game['version']],
                        ['Android', $game['min_android']],
                        ['File size', $game['size']]
                    ] as $row)
                        <div class="flex justify-between gap-5 border-b border-white/10 pb-3 last:border-0 last:pb-0">
                            <span class="text-white/40">{{ $row[0] }}</span>
                            <b class="text-right">{{ $row[1] }}</b>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="glass rounded-3xl p-6">
                <p class="text-xs font-black uppercase tracking-wider text-sky-300">Need Help?</p>
                <h3 class="mt-2 text-xl font-black">Customer Support</h3>
                <p class="mt-2 text-sm leading-6 text-white/45">APK, download or account related help ke liye Telegram support open karein.</p>
                <a href="https://t.me/spincrashapksupport" target="_blank" rel="noopener" class="mt-4 flex items-center justify-center gap-2 rounded-2xl bg-sky-500 px-5 py-3.5 font-extrabold text-white hover:bg-sky-400">✈ Open Support</a>
            </div>
        </aside>
    </div>

    @if($relatedGames->isNotEmpty())
        <section class="mt-12">
            <div class="mb-6 flex items-end justify-between gap-4">
                <div>
                    <p class="font-bold text-brand-300">MORE {{ strtoupper($game['category']) }}</p>
                    <h2 class="mt-1 text-3xl font-black">Related Games</h2>
                </div>
                <a href="{{ route('games.index') }}" class="text-sm font-bold text-white/50 hover:text-white">All Games →</a>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($relatedGames as $related)
                    @include('partials.game-card', ['game' => $related])
                @endforeach
            </div>
        </section>
    @endif
</section>
@endsection

@push('scripts')
<script>
    function copyReferral() {
        const code = document.getElementById('referralCode').textContent.trim();
        navigator.clipboard.writeText(code).then(() => {
            const message = document.getElementById('copyMessage');
            message.classList.remove('hidden');
            setTimeout(() => message.classList.add('hidden'), 1800);
        });
    }
</script>
@endpush
