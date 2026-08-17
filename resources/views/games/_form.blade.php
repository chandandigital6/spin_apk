@php
    $editing = $game->exists;

    $distributionType = old(
        'distribution_type',
        $game->distribution_type ?: 'apk'
    );
@endphp

<div class="grid gap-6 xl:grid-cols-[1fr_380px]">

    {{-- LEFT --}}
    <div class="space-y-6">

        {{-- Basic Information --}}
        <div class="rounded-2xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">

            <h2 class="text-lg font-semibold text-neutral-900 dark:text-white">
                Game Information
            </h2>

            <p class="mt-1 text-sm text-neutral-500">
                Basic game details enter karein.
            </p>

            <div class="mt-6 grid gap-5 md:grid-cols-2">

                <div>
                    <label class="mb-2 block text-sm font-medium">
                        Game Name *
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $game->name) }}"
                        required
                        class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 dark:border-neutral-700 dark:bg-neutral-950"
                    >

                    @error('name')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>


                <div>
                    <label class="mb-2 block text-sm font-medium">
                        Slug
                    </label>

                    <input
                        type="text"
                        name="slug"
                        value="{{ old('slug', $game->slug) }}"
                        placeholder="auto-generated"
                        class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 dark:border-neutral-700 dark:bg-neutral-950"
                    >
                </div>


                <div>
                    <label class="mb-2 block text-sm font-medium">
                        Category
                    </label>

                    <input
                        type="text"
                        name="category"
                        value="{{ old('category', $game->category) }}"
                        placeholder="Arcade"
                        class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 dark:border-neutral-700 dark:bg-neutral-950"
                    >
                </div>


                <div>
                    <label class="mb-2 block text-sm font-medium">
                        Tag
                    </label>

                    <input
                        type="text"
                        name="tag"
                        value="{{ old('tag', $game->tag) }}"
                        placeholder="Featured"
                        class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 dark:border-neutral-700 dark:bg-neutral-950"
                    >
                </div>


                <div>
                    <label class="mb-2 block text-sm font-medium">
                        Version
                    </label>

                    <input
                        type="text"
                        name="version"
                        value="{{ old('version', $game->version) }}"
                        placeholder="1.0.0"
                        class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 dark:border-neutral-700 dark:bg-neutral-950"
                    >
                </div>


                <div>
                    <label class="mb-2 block text-sm font-medium">
                        Developer
                    </label>

                    <input
                        type="text"
                        name="developer"
                        value="{{ old('developer', $game->developer) }}"
                        class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 dark:border-neutral-700 dark:bg-neutral-950"
                    >
                </div>


                <div>
                    <label class="mb-2 block text-sm font-medium">
                        Minimum Android
                    </label>

                    <input
                        type="text"
                        name="min_android"
                        value="{{ old('min_android', $game->min_android) }}"
                        placeholder="Android 7.0+"
                        class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 dark:border-neutral-700 dark:bg-neutral-950"
                    >
                </div>


                <div>
                    <label class="mb-2 block text-sm font-medium">
                        Rating
                    </label>

                    <input
                        type="number"
                        step="0.1"
                        min="0"
                        max="5"
                        name="rating"
                        value="{{ old('rating', $game->rating ?: 0) }}"
                        class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 dark:border-neutral-700 dark:bg-neutral-950"
                    >
                </div>


                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-medium">
                        Short Description
                    </label>

                    <textarea
                        name="short_description"
                        rows="3"
                        class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 dark:border-neutral-700 dark:bg-neutral-950"
                    >{{ old('short_description', $game->short_description) }}</textarea>
                </div>


                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-medium">
                        Full Description
                    </label>

                    <textarea
                        name="description"
                        rows="7"
                        class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 dark:border-neutral-700 dark:bg-neutral-950"
                    >{{ old('description', $game->description) }}</textarea>
                </div>

            </div>

        </div>


        {{-- DISTRIBUTION --}}
        <div class="rounded-2xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">

            <h2 class="text-lg font-semibold">
                App Distribution
            </h2>

            <p class="mt-1 text-sm text-neutral-500">
                Play Store link ya direct APK upload select karein.
            </p>


            <div class="mt-6 grid gap-4 sm:grid-cols-2">

                <label class="cursor-pointer rounded-2xl border p-5 dark:border-neutral-700">

                    <div class="flex gap-3">

                        <input
                            type="radio"
                            name="distribution_type"
                            value="play_store"
                            onchange="toggleDistribution()"
                            @checked($distributionType === 'play_store')
                        >

                        <div>
                            <div class="font-semibold">
                                ▶ Play Store
                            </div>

                            <p class="mt-1 text-xs text-neutral-500">
                                User directly Google Play Store par jayega.
                            </p>
                        </div>

                    </div>

                </label>


                <label class="cursor-pointer rounded-2xl border p-5 dark:border-neutral-700">

                    <div class="flex gap-3">

                        <input
                            type="radio"
                            name="distribution_type"
                            value="apk"
                            onchange="toggleDistribution()"
                            @checked($distributionType === 'apk')
                        >

                        <div>
                            <div class="font-semibold">
                                ⬇ APK Upload
                            </div>

                            <p class="mt-1 text-xs text-neutral-500">
                                APK website se direct download hoga.
                            </p>
                        </div>

                    </div>

                </label>

            </div>


            {{-- Play Store --}}
            <div
                id="playStoreBox"
                class="mt-5"
            >

                <label class="mb-2 block text-sm font-medium">
                    Google Play Store Link
                </label>

                <input
                    type="url"
                    name="play_store_url"
                    value="{{ old('play_store_url', $game->play_store_url) }}"
                    placeholder="https://play.google.com/store/apps/details?id=..."
                    class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 dark:border-neutral-700 dark:bg-neutral-950"
                >

                @error('play_store_url')
                    <p class="mt-1 text-xs text-red-500">
                        {{ $message }}
                    </p>
                @enderror

            </div>


            {{-- APK --}}
            <div
                id="apkBox"
                class="mt-5"
            >

                <label class="mb-2 block text-sm font-medium">
                    APK File
                </label>

                <input
                    type="file"
                    name="apk_file"
                    accept=".apk"
                    class="w-full rounded-xl border border-neutral-300 bg-white p-3 dark:border-neutral-700 dark:bg-neutral-950"
                >

                <p class="mt-2 text-xs text-neutral-500">
                    APK size automatically calculate hoga.
                </p>

                @if(
                    $editing &&
                    $game->apk_path
                )

                    <div class="mt-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm dark:border-green-900/50 dark:bg-green-900/20">

                        <div class="font-semibold text-green-700 dark:text-green-300">
                            Existing APK Available
                        </div>

                        <div class="mt-1 text-xs text-green-600 dark:text-green-400">
                            Size:
                            {{ $game->formatted_apk_size }}
                        </div>

                    </div>

                @endif

                @error('apk_file')
                    <p class="mt-1 text-xs text-red-500">
                        {{ $message }}
                    </p>
                @enderror

            </div>

        </div>


        {{-- REFERRAL + BONUS --}}
        <div class="rounded-2xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">

            <h2 class="text-lg font-semibold">
                Referral & Signup Bonus
            </h2>

            <div class="mt-6 grid gap-5 md:grid-cols-2">

                <div>
                    <label class="mb-2 block text-sm font-medium">
                        Referral Code
                    </label>

                    <input
                        type="text"
                        name="referral_code"
                        value="{{ old('referral_code', $game->referral_code) }}"
                        placeholder="SPIN100"
                        class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 dark:border-neutral-700 dark:bg-neutral-950"
                    >
                </div>


                <div>
                    <label class="mb-2 block text-sm font-medium">
                        Referral Bonus
                    </label>

                    <input
                        type="text"
                        name="referral_bonus"
                        value="{{ old('referral_bonus', $game->referral_bonus) }}"
                        placeholder="₹100 Referral Reward"
                        class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 dark:border-neutral-700 dark:bg-neutral-950"
                    >
                </div>


                <div>
                    <label class="mb-2 block text-sm font-medium">
                        Signup Bonus Amount
                    </label>

                    <div class="relative">

                        <span class="absolute left-4 top-1/2 -translate-y-1/2 font-bold">
                            ₹
                        </span>

                        <input
                            type="number"
                            name="signup_bonus_amount"
                            min="0"
                            step="0.01"
                            value="{{ old('signup_bonus_amount', $game->signup_bonus_amount) }}"
                            placeholder="500"
                            class="w-full rounded-xl border border-neutral-300 bg-white py-3 pl-9 pr-4 dark:border-neutral-700 dark:bg-neutral-950"
                        >

                    </div>
                </div>


                <div>
                    <label class="mb-2 block text-sm font-medium">
                        Signup Bonus Label
                    </label>

                    <input
                        type="text"
                        name="signup_bonus_label"
                        value="{{ old('signup_bonus_label', $game->signup_bonus_label) }}"
                        placeholder="New User Signup Bonus"
                        class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 dark:border-neutral-700 dark:bg-neutral-950"
                    >
                </div>

            </div>

        </div>


        {{-- STATS --}}
        <div class="rounded-2xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">

            <h2 class="text-lg font-semibold">
                Display Stats
            </h2>

            <div class="mt-5 grid gap-5 md:grid-cols-2">

                <div>
                    <label class="mb-2 block text-sm font-medium">
                        Downloads
                    </label>

                    <input
                        type="text"
                        name="downloads"
                        value="{{ old('downloads', $game->downloads) }}"
                        placeholder="25K+"
                        class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 dark:border-neutral-700 dark:bg-neutral-950"
                    >
                </div>


                <div>
                    <label class="mb-2 block text-sm font-medium">
                        People Earning
                    </label>

                    <input
                        type="text"
                        name="people_earning"
                        value="{{ old('people_earning', $game->people_earning) }}"
                        placeholder="8.4K+"
                        class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 dark:border-neutral-700 dark:bg-neutral-950"
                    >
                </div>

            </div>

        </div>

    </div>


    {{-- RIGHT --}}
    <div class="space-y-6">

        {{-- Icon --}}
        <div class="rounded-2xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">

            <h2 class="font-semibold">
                Game Icon
            </h2>

            <input
                type="file"
                name="icon"
                accept="image/*"
                class="mt-4 w-full rounded-xl border p-3 dark:border-neutral-700"
            >

            @if($game->icon_url)

                <img
                    src="{{ $game->icon_url }}"
                    class="mt-4 h-28 w-28 rounded-2xl object-cover"
                >

            @endif

        </div>


        {{-- Publish --}}
        <div class="rounded-2xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">

            <h2 class="font-semibold">
                Publishing
            </h2>

            <div class="mt-5 space-y-4">

                <label class="flex items-center justify-between rounded-xl border p-4 dark:border-neutral-700">

                    <div>
                        <div class="font-medium">
                            Active
                        </div>

                        <p class="text-xs text-neutral-500">
                            Website par show kare
                        </p>
                    </div>

                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        @checked(
                            old(
                                'is_active',
                                $game->exists
                                    ? $game->is_active
                                    : true
                            )
                        )
                    >

                </label>


                <label class="flex items-center justify-between rounded-xl border p-4 dark:border-neutral-700">

                    <div>
                        <div class="font-medium">
                            Featured
                        </div>

                        <p class="text-xs text-neutral-500">
                            Homepage par show kare
                        </p>
                    </div>

                    <input
                        type="checkbox"
                        name="is_featured"
                        value="1"
                        @checked(
                            old(
                                'is_featured',
                                $game->is_featured
                            )
                        )
                    >

                </label>


                <div>
                    <label class="mb-2 block text-sm font-medium">
                        Sort Order
                    </label>

                    <input
                        type="number"
                        name="sort_order"
                        value="{{ old('sort_order', $game->sort_order ?? 0) }}"
                        min="0"
                        class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 dark:border-neutral-700 dark:bg-neutral-950"
                    >
                </div>


                <div>
                    <label class="mb-2 block text-sm font-medium">
                        Publish Date
                    </label>

                    <input
                        type="datetime-local"
                        name="published_at"
                        value="{{ old(
                            'published_at',
                            $game->published_at
                                ? $game->published_at->format('Y-m-d\TH:i')
                                : ''
                        ) }}"
                        class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 dark:border-neutral-700 dark:bg-neutral-950"
                    >
                </div>

            </div>

        </div>


        {{-- Save --}}
        <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">

            <button
                type="submit"
                class="w-full rounded-xl bg-black px-5 py-3.5 font-semibold text-white dark:bg-white dark:text-black"
            >
                {{ $editing
                    ? 'Update Game'
                    : 'Create Game'
                }}
            </button>

            <a
                href="{{ route('admin.games.index') }}"
                class="mt-3 flex justify-center rounded-xl border px-5 py-3 text-sm dark:border-neutral-700"
            >
                Cancel
            </a>

        </div>

    </div>

</div>


<script>
    function toggleDistribution() {

        const selected =
            document.querySelector(
                'input[name="distribution_type"]:checked'
            )?.value;

        const playStoreBox =
            document.getElementById(
                'playStoreBox'
            );

        const apkBox =
            document.getElementById(
                'apkBox'
            );

        if (selected === 'play_store') {

            playStoreBox.classList.remove(
                'hidden'
            );

            apkBox.classList.add(
                'hidden'
            );

        } else {

            playStoreBox.classList.add(
                'hidden'
            );

            apkBox.classList.remove(
                'hidden'
            );
        }
    }

    document.addEventListener(
        'DOMContentLoaded',
        toggleDistribution
    );
</script>
