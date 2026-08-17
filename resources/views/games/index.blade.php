<x-layouts::app :title="__('Game Management')">

    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl">

        {{-- Header --}}
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

            <div>
                <h1 class="text-2xl font-bold text-neutral-900 dark:text-white">
                    Game Management
                </h1>

                <p class="text-sm text-neutral-500 dark:text-neutral-400">
                    Manage Play Store games, APK downloads, referral codes and signup bonuses.
                </p>
            </div>

            <a
                href="{{ route('admin.games.create') }}"
                class="inline-flex items-center justify-center rounded-xl bg-black px-5 py-3 text-sm font-semibold text-white transition hover:bg-neutral-800 dark:bg-white dark:text-black"
            >
                + Create Game
            </a>

        </div>


        {{-- Success Message --}}
        @if(session('success'))
            <div class="rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-medium text-green-700 dark:border-green-900/40 dark:bg-green-900/20 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif


        {{-- Stats --}}
        <div class="grid auto-rows-min gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">

            {{-- Total --}}
            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">

                <div class="text-sm text-neutral-500 dark:text-neutral-400">
                    Total Games
                </div>

                <div class="mt-2 text-3xl font-bold text-black dark:text-white">
                    {{ $stats['total'] ?? 0 }}
                </div>

            </div>


            {{-- Active --}}
            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">

                <div class="text-sm text-neutral-500 dark:text-neutral-400">
                    Active Games
                </div>

                <div class="mt-2 text-3xl font-bold text-green-600 dark:text-green-400">
                    {{ $stats['active'] ?? 0 }}
                </div>

            </div>


            {{-- Featured --}}
            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">

                <div class="text-sm text-neutral-500 dark:text-neutral-400">
                    Featured
                </div>

                <div class="mt-2 text-3xl font-bold text-yellow-600 dark:text-yellow-400">
                    {{ $stats['featured'] ?? 0 }}
                </div>

            </div>


            {{-- Play Store --}}
            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">

                <div class="text-sm text-neutral-500 dark:text-neutral-400">
                    Play Store
                </div>

                <div class="mt-2 text-3xl font-bold text-blue-600 dark:text-blue-400">
                    {{ $stats['play_store'] ?? 0 }}
                </div>

            </div>


            {{-- APK --}}
            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">

                <div class="text-sm text-neutral-500 dark:text-neutral-400">
                    Direct APK
                </div>

                <div class="mt-2 text-3xl font-bold text-purple-600 dark:text-purple-400">
                    {{ $stats['apk'] ?? 0 }}
                </div>

            </div>

        </div>


        {{-- Filters --}}
        <div class="rounded-2xl border border-neutral-200 bg-white p-4 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">

            <form
                method="GET"
                action="{{ route('admin.games.index') }}"
                class="grid gap-3 md:grid-cols-2 xl:grid-cols-[1fr_190px_200px_auto]"
            >

                {{-- Search --}}
                <div>

                    <input
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search game, category, developer or referral code..."
                        class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 text-sm text-neutral-900 outline-none transition focus:border-black focus:ring-1 focus:ring-black dark:border-neutral-700 dark:bg-neutral-950 dark:text-white dark:focus:border-white dark:focus:ring-white"
                    >

                </div>


                {{-- Status --}}
                <div>

                    <select
                        name="status"
                        class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 text-sm text-neutral-900 outline-none dark:border-neutral-700 dark:bg-neutral-950 dark:text-white"
                    >

                        <option value="">
                            All Status
                        </option>

                        <option
                            value="active"
                            @selected(request('status') === 'active')
                        >
                            Active
                        </option>

                        <option
                            value="inactive"
                            @selected(request('status') === 'inactive')
                        >
                            Inactive
                        </option>

                    </select>

                </div>


                {{-- Distribution --}}
                <div>

                    <select
                        name="distribution_type"
                        class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 text-sm text-neutral-900 outline-none dark:border-neutral-700 dark:bg-neutral-950 dark:text-white"
                    >

                        <option value="">
                            All Distribution
                        </option>

                        <option
                            value="play_store"
                            @selected(request('distribution_type') === 'play_store')
                        >
                            Play Store
                        </option>

                        <option
                            value="apk"
                            @selected(request('distribution_type') === 'apk')
                        >
                            Direct APK
                        </option>

                    </select>

                </div>


                {{-- Actions --}}
                <div class="flex gap-2">

                    <button
                        type="submit"
                        class="flex-1 rounded-xl bg-black px-5 py-3 text-sm font-semibold text-white transition hover:bg-neutral-800 dark:bg-white dark:text-black"
                    >
                        Filter
                    </button>

                    <a
                        href="{{ route('admin.games.index') }}"
                        class="flex items-center justify-center rounded-xl border border-neutral-200 px-5 py-3 text-sm font-semibold text-neutral-600 transition hover:bg-neutral-50 dark:border-neutral-700 dark:text-neutral-300 dark:hover:bg-neutral-800"
                    >
                        Reset
                    </a>

                </div>

            </form>

        </div>


        {{-- Table --}}
        <div class="relative flex-1 overflow-hidden rounded-2xl border border-neutral-200 bg-white shadow-sm dark:border-neutral-700 dark:bg-neutral-900">

            <div class="overflow-x-auto">

                <table class="w-full min-w-[1450px] divide-y divide-neutral-200 dark:divide-neutral-700">

                    {{-- Table Header --}}
                    <thead class="bg-neutral-100 dark:bg-neutral-800">

                        <tr>

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-neutral-600 dark:text-neutral-300">
                                #
                            </th>

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-neutral-600 dark:text-neutral-300">
                                Game
                            </th>

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-neutral-600 dark:text-neutral-300">
                                App Details
                            </th>

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-neutral-600 dark:text-neutral-300">
                                Distribution
                            </th>

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-neutral-600 dark:text-neutral-300">
                                Bonus
                            </th>

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-neutral-600 dark:text-neutral-300">
                                Rating
                            </th>

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-neutral-600 dark:text-neutral-300">
                                Status
                            </th>

                            <th class="px-5 py-4 text-right text-xs font-semibold uppercase tracking-wider text-neutral-600 dark:text-neutral-300">
                                Actions
                            </th>

                        </tr>

                    </thead>


                    {{-- Body --}}
                    <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">

                        @forelse($games as $game)

                            <tr class="transition hover:bg-neutral-50 dark:hover:bg-neutral-800/60">

                                {{-- ID --}}
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-neutral-500 dark:text-neutral-400">

                                    {{ $game->id }}

                                </td>


                                {{-- Game --}}
                                <td class="px-5 py-4">

                                    <div class="flex min-w-[260px] items-center gap-4">

                                        {{-- Icon --}}
                                        <div class="h-16 w-16 flex-none overflow-hidden rounded-2xl border border-neutral-200 bg-neutral-100 dark:border-neutral-700 dark:bg-neutral-800">

                                            @if($game->icon_url)

                                                <img
                                                    src="{{ $game->icon_url }}"
                                                    alt="{{ $game->name }}"
                                                    class="h-full w-full object-cover"
                                                >

                                            @else

                                                <div class="flex h-full w-full items-center justify-center text-2xl">
                                                    🎮
                                                </div>

                                            @endif

                                        </div>


                                        {{-- Details --}}
                                        <div class="min-w-0">

                                            <div class="flex flex-wrap items-center gap-2">

                                                <h3 class="font-semibold text-neutral-900 dark:text-white">
                                                    {{ $game->name }}
                                                </h3>


                                                @if($game->is_featured)

                                                    <span class="rounded-full bg-yellow-100 px-2 py-0.5 text-[10px] font-bold uppercase text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-300">
                                                        Featured
                                                    </span>

                                                @endif

                                            </div>


                                            <div class="mt-1 flex flex-wrap items-center gap-2 text-xs text-neutral-500">

                                                @if($game->category)

                                                    <span>
                                                        {{ $game->category }}
                                                    </span>

                                                @endif


                                                @if($game->tag)

                                                    <span>
                                                        • {{ $game->tag }}
                                                    </span>

                                                @endif

                                            </div>


                                            <div class="mt-1 max-w-[240px] truncate text-xs text-neutral-400">

                                                /games/{{ $game->slug }}

                                            </div>

                                        </div>

                                    </div>

                                </td>


                                {{-- App Details --}}
                                <td class="px-5 py-4">

                                    <div class="min-w-[170px] space-y-1.5 text-sm">

                                        <div class="flex items-center gap-2">

                                            <span class="text-neutral-400">
                                                Version:
                                            </span>

                                            <span class="font-medium text-neutral-700 dark:text-neutral-300">
                                                {{ $game->version ?: '—' }}
                                            </span>

                                        </div>


                                        <div class="flex items-center gap-2">

                                            <span class="text-neutral-400">
                                                Developer:
                                            </span>

                                            <span class="max-w-[130px] truncate font-medium text-neutral-700 dark:text-neutral-300">
                                                {{ $game->developer ?: '—' }}
                                            </span>

                                        </div>


                                        <div class="flex items-center gap-2">

                                            <span class="text-neutral-400">
                                                Android:
                                            </span>

                                            <span class="font-medium text-neutral-700 dark:text-neutral-300">
                                                {{ $game->min_android ?: '—' }}
                                            </span>

                                        </div>

                                    </div>

                                </td>


                                {{-- Distribution --}}
                                <td class="px-5 py-4">

                                    @if($game->distribution_type === 'play_store')

                                        <div class="min-w-[150px]">

                                            <span class="inline-flex items-center gap-2 rounded-full bg-blue-100 px-3 py-1.5 text-xs font-semibold text-blue-700 dark:bg-blue-900/30 dark:text-blue-300">

                                                <span>
                                                    ▶
                                                </span>

                                                Play Store

                                            </span>


                                            @if($game->play_store_url)

                                                <a
                                                    href="{{ $game->play_store_url }}"
                                                    target="_blank"
                                                    rel="noopener"
                                                    class="mt-2 block max-w-[180px] truncate text-xs font-medium text-blue-500 hover:underline"
                                                >
                                                    Open Store ↗
                                                </a>

                                            @endif

                                        </div>

                                    @else

                                        <div class="min-w-[150px]">

                                            <span class="inline-flex items-center gap-2 rounded-full bg-purple-100 px-3 py-1.5 text-xs font-semibold text-purple-700 dark:bg-purple-900/30 dark:text-purple-300">

                                                ↓ Direct APK

                                            </span>


                                            <div class="mt-2 text-xs text-neutral-500 dark:text-neutral-400">

                                                Size:

                                                <span class="font-semibold text-neutral-700 dark:text-neutral-300">
                                                    {{ $game->formatted_apk_size }}
                                                </span>

                                            </div>


                                            @if($game->apk_path)

                                                <a
                                                    href="{{ $game->apk_url }}"
                                                    target="_blank"
                                                    class="mt-1 block text-xs font-medium text-purple-500 hover:underline"
                                                >
                                                    View APK
                                                </a>

                                            @else

                                                <span class="mt-1 block text-xs font-medium text-red-500">
                                                    APK Missing
                                                </span>

                                            @endif

                                        </div>

                                    @endif

                                </td>


                                {{-- Bonus --}}
                                <td class="px-5 py-4">

                                    <div class="min-w-[180px] space-y-2">

                                        {{-- Signup Bonus --}}
                                        @if($game->signup_bonus_amount !== null)

                                            <div>

                                                <div class="text-[10px] font-semibold uppercase tracking-wider text-neutral-400">
                                                    Signup Bonus
                                                </div>

                                                <div class="mt-0.5 text-lg font-bold text-green-600 dark:text-green-400">
                                                    {{ $game->formatted_signup_bonus }}
                                                </div>

                                                @if($game->signup_bonus_label)

                                                    <div class="max-w-[180px] truncate text-xs text-neutral-400">
                                                        {{ $game->signup_bonus_label }}
                                                    </div>

                                                @endif

                                            </div>

                                        @else

                                            <span class="text-sm text-neutral-400">
                                                No signup bonus
                                            </span>

                                        @endif


                                        {{-- Referral --}}
                                        @if($game->referral_code)

                                            <div class="rounded-lg bg-neutral-100 px-2.5 py-2 dark:bg-neutral-800">

                                                <div class="text-[10px] uppercase text-neutral-400">
                                                    Referral
                                                </div>

                                                <div class="mt-0.5 font-mono text-xs font-bold text-neutral-700 dark:text-neutral-200">
                                                    {{ $game->referral_code }}
                                                </div>

                                            </div>

                                        @endif

                                    </div>

                                </td>


                                {{-- Rating --}}
                                <td class="px-5 py-4">

                                    <div class="min-w-[100px]">

                                        <div class="inline-flex items-center gap-1 rounded-lg bg-yellow-50 px-2.5 py-1.5 text-sm font-semibold text-yellow-700 dark:bg-yellow-900/20 dark:text-yellow-300">

                                            ★ {{ $game->rating ?: '0.0' }}

                                        </div>


                                        @if($game->downloads)

                                            <div class="mt-2 text-xs text-neutral-500">
                                                {{ $game->downloads }} downloads
                                            </div>

                                        @endif

                                    </div>

                                </td>


                                {{-- Status --}}
                                <td class="px-5 py-4">

                                    <div class="min-w-[100px]">

                                        <form
                                            action="{{ route(
                                                'admin.games.toggle-status',
                                                $game
                                            ) }}"
                                            method="POST"
                                        >

                                            @csrf
                                            @method('PATCH')


                                            <button
                                                type="submit"
                                                class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-xs font-semibold transition
                                                {{
                                                    $game->is_active
                                                        ? 'bg-green-100 text-green-700 hover:bg-green-200 dark:bg-green-900/30 dark:text-green-300'
                                                        : 'bg-red-100 text-red-700 hover:bg-red-200 dark:bg-red-900/30 dark:text-red-300'
                                                }}"
                                            >

                                                <span
                                                    class="h-2 w-2 rounded-full
                                                    {{
                                                        $game->is_active
                                                            ? 'bg-green-500'
                                                            : 'bg-red-500'
                                                    }}"
                                                ></span>

                                                {{
                                                    $game->is_active
                                                        ? 'Active'
                                                        : 'Inactive'
                                                }}

                                            </button>

                                        </form>


                                        @if($game->published_at)

                                            <div class="mt-2 whitespace-nowrap text-[10px] text-neutral-400">
                                                {{ $game->published_at->format('d M Y') }}
                                            </div>

                                        @endif

                                    </div>

                                </td>


                                {{-- Actions --}}
                                <td class="whitespace-nowrap px-5 py-4">

                                    <div class="flex items-center justify-end gap-2">

                                        {{-- Website View --}}
                                        @if($game->is_active)

                                            <a
                                                href="{{ route('games.show', $game) }}"
                                                target="_blank"
                                                class="rounded-xl border border-green-200 bg-green-50 px-3 py-2 text-xs font-medium text-green-700 transition hover:bg-green-100 dark:border-green-800 dark:bg-green-900/20 dark:text-green-300"
                                            >
                                                View
                                            </a>

                                        @endif


                                        {{-- Edit --}}
                                        <a
                                            href="{{ route(
                                                'admin.games.edit',
                                                $game
                                            ) }}"
                                            class="rounded-xl border border-yellow-200 bg-yellow-50 px-3 py-2 text-xs font-medium text-yellow-700 transition hover:bg-yellow-100 dark:border-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-300"
                                        >
                                            Edit
                                        </a>


                                        {{-- Duplicate --}}
                                        <form
                                            action="{{ route(
                                                'admin.games.duplicate',
                                                $game
                                            ) }}"
                                            method="POST"
                                        >

                                            @csrf

                                            <button
                                                type="submit"
                                                onclick="return confirm('Duplicate this game?')"
                                                class="rounded-xl border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-medium text-blue-600 transition hover:bg-blue-100 dark:border-blue-800 dark:bg-blue-900/20 dark:text-blue-300"
                                            >
                                                Duplicate
                                            </button>

                                        </form>


                                        {{-- Delete --}}
                                        <form
                                            action="{{ route(
                                                'admin.games.destroy',
                                                $game
                                            ) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this game? APK and icon files will also be deleted.')"
                                        >

                                            @csrf
                                            @method('DELETE')


                                            <button
                                                type="submit"
                                                class="rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-medium text-red-600 transition hover:bg-red-100 dark:border-red-800 dark:bg-red-900/20 dark:text-red-300"
                                            >
                                                Delete
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            {{-- Empty State --}}
                            <tr>

                                <td
                                    colspan="8"
                                    class="px-6 py-20 text-center"
                                >

                                    <div class="flex flex-col items-center justify-center">

                                        <div class="mb-4 flex h-20 w-20 items-center justify-center rounded-full bg-neutral-100 text-4xl dark:bg-neutral-800">
                                            🎮
                                        </div>


                                        <h3 class="text-lg font-semibold text-neutral-800 dark:text-white">
                                            No Games Found
                                        </h3>


                                        <p class="mt-1 max-w-md text-sm text-neutral-500">
                                            No games match your current filters. Create your first game or reset the filters.
                                        </p>


                                        <div class="mt-5 flex flex-wrap justify-center gap-3">

                                            <a
                                                href="{{ route('admin.games.create') }}"
                                                class="rounded-xl bg-black px-5 py-3 text-sm font-semibold text-white dark:bg-white dark:text-black"
                                            >
                                                + Create Game
                                            </a>


                                            @if(request()->hasAny([
                                                'search',
                                                'status',
                                                'distribution_type'
                                            ]))

                                                <a
                                                    href="{{ route('admin.games.index') }}"
                                                    class="rounded-xl border border-neutral-200 px-5 py-3 text-sm font-semibold text-neutral-600 dark:border-neutral-700 dark:text-neutral-300"
                                                >
                                                    Reset Filters
                                                </a>

                                            @endif

                                        </div>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- Bottom --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div class="text-sm text-neutral-500 dark:text-neutral-400">

                @if($games->total())

                    Showing

                    <span class="font-medium text-neutral-800 dark:text-neutral-200">
                        {{ $games->firstItem() }}
                    </span>

                    to

                    <span class="font-medium text-neutral-800 dark:text-neutral-200">
                        {{ $games->lastItem() }}
                    </span>

                    of

                    <span class="font-medium text-neutral-800 dark:text-neutral-200">
                        {{ $games->total() }}
                    </span>

                    games

                @else

                    0 games

                @endif

            </div>


            {{-- Pagination --}}
            @if($games->hasPages())

                <div>
                    {{ $games->links() }}
                </div>

            @endif

        </div>

    </div>

</x-layouts::app>
