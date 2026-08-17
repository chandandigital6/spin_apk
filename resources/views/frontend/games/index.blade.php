@extends('layouts2.app')

@section('title', 'All Games | SPINCRASHAPK')

@section('content')
<section class="mx-auto max-w-7xl px-4 pb-6 pt-14 text-center lg:px-8 lg:pt-16">
    <p class="font-bold text-brand-300">APK COLLECTION</p>
    <h1 class="mt-2 text-4xl font-black sm:text-5xl">All Games</h1>
    <p class="mx-auto mt-4 max-w-2xl text-white/50">Search by game name, category or referral code.</p>

    <div class="mx-auto mt-8 max-w-3xl rounded-[1.4rem] border border-white/10 bg-white/[.06] p-2 shadow-2xl backdrop-blur-xl">
        <div class="flex items-center gap-3 rounded-2xl bg-black/20 px-4">
            <span class="text-xl">🔎</span>
            <input id="gameSearch" type="search" value="{{ request('q') }}" placeholder="Search game..."
                   class="w-full bg-transparent py-4 text-base text-white outline-none placeholder:text-white/30">
            <button id="clearSearch" type="button" class="hidden rounded-xl px-3 py-2 text-sm text-white/45 hover:bg-white/5 hover:text-white">Clear</button>
        </div>
    </div>

    <div class="mt-4 flex flex-wrap justify-center gap-2" id="categoryFilters">
        <button data-category="all" class="category-btn rounded-full border border-brand-400/35 bg-brand-400/15 px-4 py-2 text-sm text-brand-300">All</button>
        @foreach($games->pluck('category')->unique()->values() as $category)
            <button data-category="{{ strtolower($category) }}" class="category-btn rounded-full border border-white/10 bg-white/[.04] px-4 py-2 text-sm text-white/50 hover:text-white">{{ $category }}</button>
        @endforeach
    </div>

    <div class="mt-5 flex flex-wrap items-center justify-center gap-3 text-sm text-white/40">
        <span><b id="resultCount" class="text-white">{{ $games->count() }}</b> games found</span>
        <select id="sortGames" class="rounded-xl border border-white/10 bg-[#0b1710] px-3 py-2 text-white/70 outline-none">
            <option value="default">Default order</option>
            <option value="rating">Top rated</option>
            <option value="az">Name A-Z</option>
        </select>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 pb-16 lg:px-8">
    <div id="gameGrid" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @foreach($games as $game)
            @include('partials.game-card', ['game' => $game])
        @endforeach
    </div>

    <div id="emptyState" class="glass mt-6 hidden rounded-3xl px-6 py-14 text-center">
        <div class="text-5xl">🔍</div>
        <h3 class="mt-4 text-xl font-black">No game found</h3>
        <p class="mt-2 text-white/45">Try another name, referral code or category.</p>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const searchInput = document.getElementById('gameSearch');
    const clearSearch = document.getElementById('clearSearch');
    const sortGames = document.getElementById('sortGames');
    const gameGrid = document.getElementById('gameGrid');
    const emptyState = document.getElementById('emptyState');
    const resultCount = document.getElementById('resultCount');
    let activeCategory = 'all';

    function renderGames() {
        const query = searchInput.value.trim().toLowerCase();
        const cards = [...document.querySelectorAll('[data-game-card]')];

        let visibleCards = cards.filter(card => {
            const matchesCategory = activeCategory === 'all' || card.dataset.category === activeCategory;
            const haystack = `${card.dataset.name} ${card.dataset.category} ${card.dataset.description} ${card.dataset.referral}`;
            const matchesQuery = haystack.includes(query);
            return matchesCategory && matchesQuery;
        });

        cards.forEach(card => card.classList.add('hidden'));

        if (sortGames.value === 'rating') {
            visibleCards.sort((a, b) => parseFloat(b.dataset.rating) - parseFloat(a.dataset.rating));
        } else if (sortGames.value === 'az') {
            visibleCards.sort((a, b) => a.dataset.name.localeCompare(b.dataset.name));
        }

        visibleCards.forEach(card => {
            card.classList.remove('hidden');
            gameGrid.appendChild(card);
        });

        resultCount.textContent = visibleCards.length;
        emptyState.classList.toggle('hidden', visibleCards.length !== 0);
        clearSearch.classList.toggle('hidden', !query);
    }

    searchInput.addEventListener('input', renderGames);
    sortGames.addEventListener('change', renderGames);
    clearSearch.addEventListener('click', () => {
        searchInput.value = '';
        renderGames();
        searchInput.focus();
    });

    document.querySelectorAll('.category-btn').forEach(button => {
        button.addEventListener('click', () => {
            activeCategory = button.dataset.category;

            document.querySelectorAll('.category-btn').forEach(item => {
                const active = item.dataset.category === activeCategory;
                item.className = 'category-btn rounded-full border px-4 py-2 text-sm transition ' +
                    (active
                        ? 'border-brand-400/35 bg-brand-400/15 text-brand-300'
                        : 'border-white/10 bg-white/[.04] text-white/50 hover:text-white');
            });

            renderGames();
        });
    });

    renderGames();
</script>
@endpush
