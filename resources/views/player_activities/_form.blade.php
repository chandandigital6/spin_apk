@php
    $editing = $activity->exists;
@endphp

<div class="grid gap-6 xl:grid-cols-[1fr_360px]">

    {{-- Main --}}
    <div class="rounded-2xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">

        <div>
            <h2 class="text-lg font-semibold text-neutral-900 dark:text-white">
                Activity Information
            </h2>

            <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">
                Player name, city and activity amount manage karein.
            </p>
        </div>


        <div class="mt-6 grid gap-5 md:grid-cols-2">

            {{-- Name --}}
            <div>

                <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">
                    Player Name *
                </label>

                <input
                    type="text"
                    name="player_name"
                    required
                    value="{{ old(
                        'player_name',
                        $activity->player_name
                    ) }}"
                    placeholder="Aman"
                    class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 text-sm outline-none focus:border-black dark:border-neutral-700 dark:bg-neutral-950 dark:text-white"
                >

                @error('player_name')
                    <p class="mt-1 text-xs text-red-500">
                        {{ $message }}
                    </p>
                @enderror

            </div>


            {{-- City --}}
            <div>

                <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">
                    City
                </label>

                <input
                    type="text"
                    name="city"
                    value="{{ old(
                        'city',
                        $activity->city
                    ) }}"
                    placeholder="Kanpur"
                    class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 text-sm outline-none focus:border-black dark:border-neutral-700 dark:bg-neutral-950 dark:text-white"
                >

            </div>


            {{-- Amount --}}
            <div>

                <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">
                    Amount *
                </label>

                <div class="relative">

                    <span class="absolute left-4 top-1/2 -translate-y-1/2 font-bold text-neutral-500">
                        ₹
                    </span>

                    <input
                        type="number"
                        name="amount"
                        required
                        min="0"
                        step="0.01"
                        value="{{ old(
                            'amount',
                            $activity->amount
                        ) }}"
                        placeholder="420"
                        class="w-full rounded-xl border border-neutral-300 bg-white py-3 pl-9 pr-4 text-sm outline-none focus:border-black dark:border-neutral-700 dark:bg-neutral-950 dark:text-white"
                    >

                </div>

                @error('amount')
                    <p class="mt-1 text-xs text-red-500">
                        {{ $message }}
                    </p>
                @enderror

            </div>


            {{-- Label --}}
            <div>

                <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">
                    Activity Label
                </label>

                <input
                    type="text"
                    name="label"
                    value="{{ old(
                        'label',
                        $activity->label
                    ) }}"
                    placeholder="Demo activity"
                    class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 text-sm outline-none focus:border-black dark:border-neutral-700 dark:bg-neutral-950 dark:text-white"
                >

            </div>


            {{-- Status text --}}
            <div>

                <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">
                    Status Text
                </label>

                <input
                    type="text"
                    name="status_text"
                    value="{{ old(
                        'status_text',
                        $activity->status_text
                    ) }}"
                    placeholder="Online"
                    class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 text-sm outline-none focus:border-black dark:border-neutral-700 dark:bg-neutral-950 dark:text-white"
                >

            </div>


            {{-- Date --}}
            <div>

                <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">
                    Activity Time
                </label>

                <input
                    type="datetime-local"
                    name="occurred_at"
                    value="{{ old(
                        'occurred_at',
                        $activity->occurred_at
                            ? \Illuminate\Support\Carbon::parse(
                                $activity->occurred_at
                            )->format('Y-m-d\TH:i')
                            : ''
                    ) }}"
                    class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 text-sm outline-none focus:border-black dark:border-neutral-700 dark:bg-neutral-950 dark:text-white"
                >

            </div>

        </div>

    </div>


    {{-- Sidebar --}}
    <div class="space-y-6">

        <div class="rounded-2xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">

            <h2 class="text-lg font-semibold text-neutral-900 dark:text-white">
                Display Settings
            </h2>


            <div class="mt-5 space-y-4">

                {{-- Active --}}
                <label class="flex cursor-pointer items-center justify-between rounded-xl border border-neutral-200 p-4 dark:border-neutral-700">

                    <div>
                        <div class="font-medium text-neutral-900 dark:text-white">
                            Active
                        </div>

                        <p class="text-xs text-neutral-500">
                            Frontend ticker me show kare
                        </p>
                    </div>

                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        @checked(
                            old(
                                'is_active',
                                $activity->exists
                                    ? $activity->is_active
                                    : true
                            )
                        )
                        class="h-5 w-5 rounded"
                    >

                </label>


                {{-- Online --}}
                <label class="flex cursor-pointer items-center justify-between rounded-xl border border-neutral-200 p-4 dark:border-neutral-700">

                    <div>
                        <div class="font-medium text-neutral-900 dark:text-white">
                            Online
                        </div>

                        <p class="text-xs text-neutral-500">
                            Green online indicator show kare
                        </p>
                    </div>

                    <input
                        type="checkbox"
                        name="is_online"
                        value="1"
                        @checked(
                            old(
                                'is_online',
                                $activity->exists
                                    ? $activity->is_online
                                    : true
                            )
                        )
                        class="h-5 w-5 rounded"
                    >

                </label>


                {{-- Sort --}}
                <div>

                    <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">
                        Sort Order
                    </label>

                    <input
                        type="number"
                        name="sort_order"
                        min="0"
                        value="{{ old(
                            'sort_order',
                            $activity->sort_order ?? 0
                        ) }}"
                        class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 text-sm outline-none dark:border-neutral-700 dark:bg-neutral-950 dark:text-white"
                    >

                </div>

            </div>

        </div>


        <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">

            <button
                type="submit"
                class="w-full rounded-xl bg-black px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-neutral-800 dark:bg-white dark:text-black"
            >
                {{ $editing
                    ? 'Update Activity'
                    : 'Create Activity'
                }}
            </button>


            <a
                href="{{ route(
                    'admin.player-activities.index'
                ) }}"
                class="mt-3 flex w-full items-center justify-center rounded-xl border border-neutral-200 px-5 py-3 text-sm font-medium text-neutral-600 hover:bg-neutral-50 dark:border-neutral-700 dark:text-neutral-300 dark:hover:bg-neutral-800"
            >
                Cancel
            </a>

        </div>

    </div>

</div>
