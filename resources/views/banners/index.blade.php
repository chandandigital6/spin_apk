<x-layouts::app :title="__('Banner Management')">

    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl">

        {{-- Header --}}
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

            <div>
                <h1 class="text-2xl font-bold text-neutral-900 dark:text-white">
                    Banner Management
                </h1>

                <p class="text-sm text-neutral-500 dark:text-neutral-400">
                    Manage homepage offers, new APK banners and promotional slides.
                </p>
            </div>

            <a href="{{ route('banners.create', request()->route('current_team')) }}"
                class="inline-flex items-center justify-center rounded-xl bg-black px-5 py-3 text-sm font-semibold text-white transition hover:bg-neutral-800 dark:bg-white dark:text-black">
                + Create Banner
            </a>

        </div>


        {{-- Success --}}
        @if (session('success'))
            <div
                class="rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-medium text-green-700 dark:border-green-900/40 dark:bg-green-900/20 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif


      {{-- Stats + Filters --}}
<div
    class="overflow-hidden rounded-2xl border border-neutral-200 bg-white shadow-sm
           dark:border-neutral-700 dark:bg-neutral-900"
>

    {{-- Stats --}}
    <div class="grid grid-cols-2 divide-x divide-y divide-neutral-200
                md:grid-cols-4 md:divide-y-0
                dark:divide-neutral-700">

        {{-- Total --}}
        <div class="p-5 lg:p-6">
            <div class="flex items-center justify-between gap-3">

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-neutral-500
                              dark:text-neutral-400">
                        Total Banners
                    </p>

                    <h3 class="mt-2 text-2xl font-bold text-neutral-900 dark:text-white">
                        {{ $stats['total'] }}
                    </h3>
                </div>

                <div
                    class="flex h-11 w-11 shrink-0 items-center justify-center
                           rounded-xl bg-neutral-100 text-neutral-700
                           dark:bg-neutral-800 dark:text-neutral-200"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.8"
                        stroke="currentColor"
                        class="h-5 w-5"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5
                               1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5
                               a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0018.75 4.5H5.25
                               A2.25 2.25 0 003 6.75v10.5a2.25 2.25 0 002.25 2.25z"
                        />
                    </svg>
                </div>

            </div>
        </div>


        {{-- Active --}}
        <div class="p-5 lg:p-6">
            <div class="flex items-center justify-between gap-3">

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-neutral-500
                              dark:text-neutral-400">
                        Active
                    </p>

                    <h3 class="mt-2 text-2xl font-bold text-green-600 dark:text-green-400">
                        {{ $stats['active'] }}
                    </h3>
                </div>

                <div
                    class="flex h-11 w-11 shrink-0 items-center justify-center
                           rounded-xl bg-green-50 text-green-600
                           dark:bg-green-900/20 dark:text-green-400"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.8"
                        stroke="currentColor"
                        class="h-5 w-5"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M9 12.75l2.25 2.25L15 9.75M21 12
                               a9 9 0 11-18 0 9 9 0 0118 0z"
                        />
                    </svg>
                </div>

            </div>
        </div>


        {{-- Inactive --}}
        <div class="p-5 lg:p-6">
            <div class="flex items-center justify-between gap-3">

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-neutral-500
                              dark:text-neutral-400">
                        Inactive
                    </p>

                    <h3 class="mt-2 text-2xl font-bold text-red-600 dark:text-red-400">
                        {{ $stats['inactive'] }}
                    </h3>
                </div>

                <div
                    class="flex h-11 w-11 shrink-0 items-center justify-center
                           rounded-xl bg-red-50 text-red-600
                           dark:bg-red-900/20 dark:text-red-400"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.8"
                        stroke="currentColor"
                        class="h-5 w-5"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M6 18L18 6M6 6l12 12"
                        />
                    </svg>
                </div>

            </div>
        </div>


        {{-- Scheduled --}}
        <div class="p-5 lg:p-6">
            <div class="flex items-center justify-between gap-3">

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-neutral-500
                              dark:text-neutral-400">
                        Scheduled
                    </p>

                    <h3 class="mt-2 text-2xl font-bold text-blue-600 dark:text-blue-400">
                        {{ $stats['scheduled'] }}
                    </h3>
                </div>

                <div
                    class="flex h-11 w-11 shrink-0 items-center justify-center
                           rounded-xl bg-blue-50 text-blue-600
                           dark:bg-blue-900/20 dark:text-blue-400"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.8"
                        stroke="currentColor"
                        class="h-5 w-5"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0
                               9 9 0 0118 0z"
                        />
                    </svg>
                </div>

            </div>
        </div>

    </div>


    {{-- Filters --}}
    <div class="border-t border-neutral-200 p-4 dark:border-neutral-700">

        <form
            method="GET"
            action="{{ route('banners.index', request()->route('current_team')) }}"
            class="flex flex-col gap-3 lg:flex-row lg:items-center"
        >

            {{-- Search --}}
            <div class="relative flex-1">

                <div
                    class="pointer-events-none absolute inset-y-0 left-0
                           flex items-center pl-4 text-neutral-400"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.8"
                        stroke="currentColor"
                        class="h-5 w-5"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="m21 21-4.35-4.35m1.35-5.4
                               a6.75 6.75 0 11-13.5 0
                               6.75 6.75 0 0113.5 0z"
                        />
                    </svg>
                </div>

                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search banners..."
                    class="w-full rounded-xl border border-neutral-200 bg-neutral-50
                           py-3 pl-11 pr-4 text-sm text-neutral-900 outline-none
                           transition placeholder:text-neutral-400
                           focus:border-neutral-400 focus:bg-white
                           focus:ring-2 focus:ring-neutral-100
                           dark:border-neutral-700 dark:bg-neutral-950
                           dark:text-white dark:focus:border-neutral-600
                           dark:focus:ring-neutral-800"
                >

            </div>


            {{-- Status --}}
            <div class="w-full lg:w-48">

                <select
                    name="status"
                    class="w-full rounded-xl border border-neutral-200 bg-neutral-50
                           px-4 py-3 text-sm text-neutral-700 outline-none
                           transition focus:border-neutral-400 focus:bg-white
                           focus:ring-2 focus:ring-neutral-100
                           dark:border-neutral-700 dark:bg-neutral-950
                           dark:text-neutral-200 dark:focus:ring-neutral-800"
                >
                    <option value="">All Status</option>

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


            {{-- Buttons --}}
            <div class="flex gap-2">

                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-xl
                           bg-neutral-900 px-5 py-3 text-sm font-semibold text-white
                           transition hover:bg-neutral-700
                           dark:bg-white dark:text-neutral-900
                           dark:hover:bg-neutral-200"
                >
                    Filter
                </button>

                @if(request()->filled('search') || request()->filled('status'))
                    <a
                        href="{{ route('banners.index', request()->route('current_team')) }}"
                        class="inline-flex items-center justify-center rounded-xl
                               border border-neutral-200 px-5 py-3 text-sm font-medium
                               text-neutral-600 transition hover:bg-neutral-50
                               dark:border-neutral-700 dark:text-neutral-300
                               dark:hover:bg-neutral-800"
                    >
                        Reset
                    </a>
                @endif

            </div>

        </form>

    </div>

</div>

        {{-- Table --}}
        <div
            class="relative flex-1 overflow-hidden rounded-2xl border border-neutral-200 bg-white shadow-sm dark:border-neutral-700 dark:bg-neutral-900">

            <div class="overflow-x-auto">

                <table class="min-w-[1200px] w-full divide-y divide-neutral-200 dark:divide-neutral-700">

                    <thead class="bg-neutral-100 dark:bg-neutral-800">

                        <tr>

                            <th
                                class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-neutral-600 dark:text-neutral-300">
                                #
                            </th>

                            <th
                                class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-neutral-600 dark:text-neutral-300">
                                Banner
                            </th>

                            <th
                                class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-neutral-600 dark:text-neutral-300">
                                Details
                            </th>

                            <th
                                class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-neutral-600 dark:text-neutral-300">
                                Order
                            </th>

                            <th
                                class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-neutral-600 dark:text-neutral-300">
                                Status
                            </th>

                            <th
                                class="px-5 py-4 text-right text-xs font-semibold uppercase tracking-wider text-neutral-600 dark:text-neutral-300">
                                Actions
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">

                        @forelse($banners as $banner)
                            <tr class="transition hover:bg-neutral-50 dark:hover:bg-neutral-800/60">

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-neutral-500">
                                    {{ $banner->id }}
                                </td>


                                {{-- Image --}}
                                <td class="px-5 py-4">

                                    <div class="flex items-center gap-4">

                                        <div
                                            class="h-20 w-36 flex-none overflow-hidden rounded-xl border border-neutral-200 bg-neutral-100 dark:border-neutral-700 dark:bg-neutral-800">

                                            @if ($banner->image_url)
                                                <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}"
                                                    class="h-full w-full object-cover">
                                            @else
                                                <div
                                                    class="flex h-full items-center justify-center text-xs text-neutral-400">
                                                    No Image
                                                </div>
                                            @endif

                                        </div>


                                        <div class="min-w-[180px]">

                                            @if ($banner->badge)
                                                <span
                                                    class="inline-flex rounded-full bg-yellow-100 px-2.5 py-1 text-[10px] font-bold text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-300">
                                                    {{ $banner->badge }}
                                                </span>
                                            @endif

                                            <div class="mt-1 font-semibold text-neutral-900 dark:text-white">
                                                {{ $banner->title }}
                                            </div>

                                            <div class="mt-1 text-xs text-neutral-500">
                                                {{ $banner->created_at->format('d M Y') }}
                                            </div>

                                        </div>

                                    </div>

                                </td>


                                {{-- Details --}}
                                <td class="px-5 py-4">

                                    <div class="max-w-xs">

                                        <div class="line-clamp-2 text-sm text-neutral-600 dark:text-neutral-300">
                                            {{ $banner->subtitle ?: 'No subtitle' }}
                                        </div>

                                        @if ($banner->url)
                                            <div class="mt-2 max-w-[280px] truncate text-xs text-blue-500">
                                                {{ $banner->url }}
                                            </div>
                                        @endif

                                    </div>

                                </td>


                                {{-- Order --}}
                                <td class="px-5 py-4">

                                    <span
                                        class="inline-flex h-9 min-w-9 items-center justify-center rounded-xl bg-neutral-100 px-3 text-sm font-bold text-neutral-700 dark:bg-neutral-800 dark:text-neutral-300">
                                        {{ $banner->sort_order }}
                                    </span>

                                </td>


                                {{-- Status --}}
                                <td class="px-5 py-4">

                                    <form
                                        action="{{ route('banners.toggle-status', [request()->route('current_team'), $banner]) }}"
                                        method="POST">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-xs font-semibold
                                                {{ $banner->is_active
                                                    ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300'
                                                    : 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-300' }}">

                                            <span
                                                class="h-2 w-2 rounded-full {{ $banner->is_active ? 'bg-green-500' : 'bg-red-500' }}"></span>

                                            {{ $banner->is_active ? 'Active' : 'Inactive' }}

                                        </button>

                                    </form>

                                </td>


                                {{-- Actions --}}
                                <td class="whitespace-nowrap px-5 py-4">

                                    <div class="flex items-center justify-end gap-2">


                                        {{-- Edit --}}
                                        <a href="{{ route('banners.edit', [request()->route('current_team'), $banner]) }}"
                                            class="rounded-xl border border-yellow-200 bg-yellow-50 px-3 py-2 text-xs font-medium text-yellow-700 transition hover:bg-yellow-100 dark:border-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-300">
                                            Edit
                                        </a>


                                        {{-- Duplicate --}}
                                        <form
                                            action="{{ route('banners.duplicate', [request()->route('current_team'), $banner]) }}"
                                            method="POST">

                                            @csrf

                                            <button type="submit"
                                                class="rounded-xl border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-medium text-blue-600 transition hover:bg-blue-100 dark:border-blue-800 dark:bg-blue-900/20 dark:text-blue-300">
                                                Duplicate
                                            </button>

                                        </form>


                                        {{-- Delete --}}
                                        <form
                                            action="{{ route('banners.destroy', [request()->route('current_team'), $banner]) }}"
                                            method="POST" onsubmit="return confirm('Delete this banner?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-medium text-red-600 transition hover:bg-red-100 dark:border-red-800 dark:bg-red-900/20 dark:text-red-300">
                                                Delete
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6" class="px-6 py-20 text-center">

                                    <div class="flex flex-col items-center justify-center">

                                        <div
                                            class="mb-4 flex h-20 w-20 items-center justify-center rounded-full bg-neutral-100 text-3xl dark:bg-neutral-800">
                                            🖼️
                                        </div>

                                        <h3 class="text-lg font-semibold text-neutral-800 dark:text-white">
                                            No Banners Found
                                        </h3>

                                        <p class="mt-1 text-sm text-neutral-500">
                                            Create your first homepage banner.
                                        </p>

                                    </div>

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- Pagination --}}
        @if ($banners->hasPages())
            <div>
                {{ $banners->links() }}
            </div>
        @endif

    </div>

</x-layouts::app>
