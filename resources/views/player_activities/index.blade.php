<x-layouts::app :title="__('Player Activity Management')">

    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl">

        {{-- Header --}}
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

            <div>

                <h1 class="text-2xl font-bold text-neutral-900 dark:text-white">
                    Player Activity Management
                </h1>

                <p class="text-sm text-neutral-500 dark:text-neutral-400">
                    Manage community activity shown on the frontend ticker.
                </p>

            </div>


            <a
                href="{{ route(
                    'admin.player-activities.create'
                ) }}"
                class="inline-flex items-center justify-center rounded-xl bg-black px-5 py-3 text-sm font-semibold text-white transition hover:bg-neutral-800 dark:bg-white dark:text-black"
            >
                + Create Activity
            </a>

        </div>


        {{-- Success --}}
        @if(session('success'))

            <div class="rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-medium text-green-700 dark:border-green-900/40 dark:bg-green-900/20 dark:text-green-300">
                {{ session('success') }}
            </div>

        @endif


        {{-- Stats --}}
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">

                <div class="text-sm text-neutral-500">
                    Total Activities
                </div>

                <div class="mt-2 text-3xl font-bold dark:text-white">
                    {{ $stats['total'] ?? 0 }}
                </div>

            </div>


            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">

                <div class="text-sm text-neutral-500">
                    Active
                </div>

                <div class="mt-2 text-3xl font-bold text-green-600">
                    {{ $stats['active'] ?? 0 }}
                </div>

            </div>


            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">

                <div class="text-sm text-neutral-500">
                    Online
                </div>

                <div class="mt-2 text-3xl font-bold text-blue-600">
                    {{ $stats['online'] ?? 0 }}
                </div>

            </div>


            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">

                <div class="text-sm text-neutral-500">
                    Inactive
                </div>

                <div class="mt-2 text-3xl font-bold text-red-600">
                    {{ $stats['inactive'] ?? 0 }}
                </div>

            </div>

        </div>


        {{-- Filters --}}
        <div class="rounded-2xl border border-neutral-200 bg-white p-4 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">

            <form
                method="GET"
                action="{{ route(
                    'admin.player-activities.index'
                ) }}"
                class="grid gap-3 md:grid-cols-2 xl:grid-cols-[1fr_180px_180px_auto]"
            >

                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search name, city or label..."
                    class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 text-sm dark:border-neutral-700 dark:bg-neutral-950 dark:text-white"
                >


                <select
                    name="status"
                    class="rounded-xl border border-neutral-300 bg-white px-4 py-3 text-sm dark:border-neutral-700 dark:bg-neutral-950 dark:text-white"
                >
                    <option value="">
                        All Status
                    </option>

                    <option
                        value="active"
                        @selected(
                            request('status') ===
                            'active'
                        )
                    >
                        Active
                    </option>

                    <option
                        value="inactive"
                        @selected(
                            request('status') ===
                            'inactive'
                        )
                    >
                        Inactive
                    </option>
                </select>


                <select
                    name="online"
                    class="rounded-xl border border-neutral-300 bg-white px-4 py-3 text-sm dark:border-neutral-700 dark:bg-neutral-950 dark:text-white"
                >

                    <option value="">
                        Online Status
                    </option>

                    <option
                        value="online"
                        @selected(
                            request('online') ===
                            'online'
                        )
                    >
                        Online
                    </option>

                    <option
                        value="offline"
                        @selected(
                            request('online') ===
                            'offline'
                        )
                    >
                        Offline
                    </option>

                </select>


                <div class="flex gap-2">

                    <button
                        class="rounded-xl bg-black px-5 py-3 text-sm font-semibold text-white dark:bg-white dark:text-black"
                    >
                        Filter
                    </button>


                    <a
                        href="{{ route(
                            'admin.player-activities.index'
                        ) }}"
                        class="rounded-xl border border-neutral-200 px-5 py-3 text-sm font-semibold dark:border-neutral-700"
                    >
                        Reset
                    </a>

                </div>

            </form>

        </div>


        {{-- Table --}}
        <div class="overflow-hidden rounded-2xl border border-neutral-200 bg-white shadow-sm dark:border-neutral-700 dark:bg-neutral-900">

            <div class="overflow-x-auto">

                <table class="w-full min-w-[1100px] divide-y divide-neutral-200 dark:divide-neutral-700">

                    <thead class="bg-neutral-100 dark:bg-neutral-800">

                        <tr>

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase">
                                #
                            </th>

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase">
                                Player
                            </th>

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase">
                                Activity
                            </th>

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase">
                                Online
                            </th>

                            <th class="px-5 py-4 text-left text-xs font-semibold uppercase">
                                Status
                            </th>

                            <th class="px-5 py-4 text-right text-xs font-semibold uppercase">
                                Actions
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">

                        @forelse(
                            $activities as $activity
                        )

                            <tr class="hover:bg-neutral-50 dark:hover:bg-neutral-800/60">

                                <td class="px-5 py-4 text-sm text-neutral-500">
                                    {{ $activity->id }}
                                </td>


                                <td class="px-5 py-4">

                                    <div class="flex items-center gap-3">

                                        <div class="grid h-11 w-11 place-items-center rounded-xl bg-black text-sm font-black text-white dark:bg-white dark:text-black">
                                            {{ $activity->initial }}
                                        </div>

                                        <div>

                                            <div class="font-semibold dark:text-white">
                                                {{ $activity->player_name }}
                                            </div>

                                            <div class="text-xs text-neutral-500">
                                                {{ $activity->city ?: 'No city' }}
                                            </div>

                                        </div>

                                    </div>

                                </td>


                                <td class="px-5 py-4">

                                    <div class="font-bold text-yellow-600 dark:text-yellow-300">
                                        {{ $activity->formatted_amount }}
                                    </div>

                                    <div class="mt-1 text-xs text-neutral-500">
                                        {{ $activity->label ?: 'Activity' }}
                                    </div>

                                </td>


                                <td class="px-5 py-4">

                                    <form
                                        action="{{ route(
                                            'admin.player-activities.toggle-online',
                                            $activity
                                        ) }}"
                                        method="POST"
                                    >

                                        @csrf
                                        @method('PATCH')

                                        <button
                                            class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-xs font-semibold
                                            {{
                                                $activity->is_online
                                                    ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300'
                                                    : 'bg-neutral-100 text-neutral-500 dark:bg-neutral-800'
                                            }}"
                                        >

                                            <span class="h-2 w-2 rounded-full {{ $activity->is_online ? 'bg-green-500' : 'bg-neutral-400' }}"></span>

                                            {{ $activity->is_online ? 'Online' : 'Offline' }}

                                        </button>

                                    </form>

                                </td>


                                <td class="px-5 py-4">

                                    <form
                                        action="{{ route(
                                            'admin.player-activities.toggle-status',
                                            $activity
                                        ) }}"
                                        method="POST"
                                    >

                                        @csrf
                                        @method('PATCH')

                                        <button
                                            class="rounded-full px-3 py-1.5 text-xs font-semibold
                                            {{
                                                $activity->is_active
                                                    ? 'bg-green-100 text-green-700'
                                                    : 'bg-red-100 text-red-700'
                                            }}"
                                        >

                                            {{ $activity->is_active ? 'Active' : 'Inactive' }}

                                        </button>

                                    </form>

                                </td>


                                <td class="px-5 py-4">

                                    <div class="flex justify-end gap-2">

                                        <a
                                            href="{{ route(
                                                'admin.player-activities.edit',
                                                $activity
                                            ) }}"
                                            class="rounded-xl border border-yellow-200 bg-yellow-50 px-3 py-2 text-xs font-medium text-yellow-700"
                                        >
                                            Edit
                                        </a>


                                        <form
                                            action="{{ route(
                                                'admin.player-activities.duplicate',
                                                $activity
                                            ) }}"
                                            method="POST"
                                        >

                                            @csrf

                                            <button
                                                class="rounded-xl border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-medium text-blue-600"
                                            >
                                                Duplicate
                                            </button>

                                        </form>


                                        <form
                                            action="{{ route(
                                                'admin.player-activities.destroy',
                                                $activity
                                            ) }}"
                                            method="POST"
                                            onsubmit="return confirm('Delete this activity?')"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                class="rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-medium text-red-600"
                                            >
                                                Delete
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="6"
                                    class="px-6 py-20 text-center"
                                >

                                    <div class="text-4xl">
                                        🎮
                                    </div>

                                    <h3 class="mt-3 text-lg font-semibold dark:text-white">
                                        No Player Activity
                                    </h3>

                                    <p class="mt-1 text-sm text-neutral-500">
                                        Create your first community activity.
                                    </p>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        @if($activities->hasPages())

            <div>
                {{ $activities->links() }}
            </div>

        @endif

    </div>

</x-layouts::app>
