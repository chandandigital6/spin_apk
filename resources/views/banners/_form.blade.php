@php
    $editing = $banner->exists;
@endphp

<div class="grid gap-6 xl:grid-cols-[1fr_380px]">

    {{-- Left --}}
    <div class="space-y-6">

        {{-- Main Information --}}
        <div class="rounded-2xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">

            <div class="mb-6">
                <h2 class="text-lg font-semibold text-neutral-900 dark:text-white">
                    Banner Information
                </h2>

                <p class="mt-1 text-sm text-neutral-500">
                    Homepage banner content configure karein.
                </p>
            </div>


            <div class="grid gap-5 md:grid-cols-2">

                {{-- Badge --}}
                <div>
                    <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">
                        Badge
                    </label>

                    <input
                        type="text"
                        name="badge"
                        value="{{ old('badge', $banner->badge) }}"
                        placeholder="NEW APK"
                        class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 text-sm outline-none focus:border-black dark:border-neutral-700 dark:bg-neutral-950 dark:text-white"
                    >

                    @error('badge')
                        <p class="mt-1 text-xs text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                {{-- Button --}}
                <div>
                    <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">
                        Button Text
                    </label>

                    <input
                        type="text"
                        name="button_text"
                        value="{{ old(
                            'button_text',
                            $banner->button_text ?: 'View Now'
                        ) }}"
                        placeholder="View Game"
                        class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 text-sm outline-none focus:border-black dark:border-neutral-700 dark:bg-neutral-950 dark:text-white"
                    >
                </div>


                {{-- Title --}}
                <div class="md:col-span-2">

                    <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">
                        Title
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        name="title"
                        value="{{ old('title', $banner->title) }}"
                        required
                        placeholder="SPIN CRUSH Latest APK"
                        class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 text-sm outline-none focus:border-black dark:border-neutral-700 dark:bg-neutral-950 dark:text-white"
                    >

                    @error('title')
                        <p class="mt-1 text-xs text-red-500">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- Subtitle --}}
                <div class="md:col-span-2">

                    <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">
                        Subtitle
                    </label>

                    <textarea
                        name="subtitle"
                        rows="4"
                        placeholder="New APK, referral code and direct download..."
                        class="w-full resize-none rounded-xl border border-neutral-300 bg-white px-4 py-3 text-sm outline-none focus:border-black dark:border-neutral-700 dark:bg-neutral-950 dark:text-white"
                    >{{ old('subtitle', $banner->subtitle) }}</textarea>

                </div>


                {{-- URL --}}
                <div class="md:col-span-2">

                    <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">
                        Banner Click URL
                    </label>

                    <input
                        type="text"
                        name="url"
                        value="{{ old('url', $banner->url) }}"
                        placeholder="/games/spin-crush or https://example.com"
                        class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 text-sm outline-none focus:border-black dark:border-neutral-700 dark:bg-neutral-950 dark:text-white"
                    >

                </div>

            </div>

        </div>


        {{-- Images --}}
        <div class="rounded-2xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">

            <div class="mb-6">

                <h2 class="text-lg font-semibold text-neutral-900 dark:text-white">
                    Banner Images
                </h2>

                <p class="mt-1 text-sm text-neutral-500">
                    Desktop aur mobile ke liye separate image use kar sakte hain.
                </p>

            </div>


            <div class="grid gap-6 md:grid-cols-2">

                {{-- Desktop --}}
                <div>

                    <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">
                        Desktop Banner
                    </label>

                    <input
                        id="desktopImage"
                        type="file"
                        name="image"
                        accept="image/png,image/jpeg,image/webp"
                        onchange="previewImage(this, 'desktopPreview')"
                        class="block w-full rounded-xl border border-neutral-300 bg-white p-3 text-sm dark:border-neutral-700 dark:bg-neutral-950 dark:text-white"
                    >

                    <p class="mt-2 text-xs text-neutral-400">
                        Recommended: 1600 × 650
                    </p>


                    <div class="my-3 flex items-center gap-3">

                        <div class="h-px flex-1 bg-neutral-200 dark:bg-neutral-700"></div>

                        <span class="text-xs text-neutral-400">
                            OR URL
                        </span>

                        <div class="h-px flex-1 bg-neutral-200 dark:bg-neutral-700"></div>

                    </div>


                    <input
                        type="url"
                        name="image_url"
                        placeholder="https://..."
                        class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 text-sm outline-none dark:border-neutral-700 dark:bg-neutral-950 dark:text-white"
                    >


                    <div class="mt-4 overflow-hidden rounded-xl border border-neutral-200 bg-neutral-100 dark:border-neutral-700 dark:bg-neutral-800">

                        <img
                            id="desktopPreview"
                            src="{{ $banner->image_url ?: '' }}"
                            class="{{ $banner->image_url ? '' : 'hidden' }} h-40 w-full object-cover"
                        >

                        <div
                            id="desktopPlaceholder"
                            class="{{ $banner->image_url ? 'hidden' : '' }} flex h-40 items-center justify-center text-sm text-neutral-400"
                        >
                            Desktop Preview
                        </div>

                    </div>

                </div>


                {{-- Mobile --}}
                <div>

                    <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">
                        Mobile Banner
                    </label>

                    <input
                        type="file"
                        name="mobile_image"
                        accept="image/png,image/jpeg,image/webp"
                        onchange="previewImage(this, 'mobilePreview')"
                        class="block w-full rounded-xl border border-neutral-300 bg-white p-3 text-sm dark:border-neutral-700 dark:bg-neutral-950 dark:text-white"
                    >

                    <p class="mt-2 text-xs text-neutral-400">
                        Recommended: 1080 × 1350
                    </p>


                    <div class="my-3 flex items-center gap-3">

                        <div class="h-px flex-1 bg-neutral-200 dark:bg-neutral-700"></div>

                        <span class="text-xs text-neutral-400">
                            OR URL
                        </span>

                        <div class="h-px flex-1 bg-neutral-200 dark:bg-neutral-700"></div>

                    </div>


                    <input
                        type="url"
                        name="mobile_image_url"
                        placeholder="https://..."
                        class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 text-sm outline-none dark:border-neutral-700 dark:bg-neutral-950 dark:text-white"
                    >


                    <div class="mx-auto mt-4 max-w-[220px] overflow-hidden rounded-xl border border-neutral-200 bg-neutral-100 dark:border-neutral-700 dark:bg-neutral-800">

                        <img
                            id="mobilePreview"
                            src="{{ $banner->mobile_image_url ?: '' }}"
                            class="{{ $banner->mobile_image_url ? '' : 'hidden' }} aspect-[4/5] w-full object-cover"
                        >

                        <div
                            class="{{ $banner->mobile_image_url ? 'hidden' : '' }} flex aspect-[4/5] items-center justify-center text-sm text-neutral-400"
                        >
                            Mobile Preview
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- Right Sidebar --}}
    <div class="space-y-6">

        {{-- Publishing --}}
        <div class="rounded-2xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">

            <h2 class="text-lg font-semibold text-neutral-900 dark:text-white">
                Publishing
            </h2>


            <div class="mt-5 space-y-5">

                {{-- Status --}}
                <label class="flex cursor-pointer items-center justify-between rounded-xl border border-neutral-200 p-4 dark:border-neutral-700">

                    <div>
                        <div class="font-medium text-neutral-900 dark:text-white">
                            Active
                        </div>

                        <div class="text-xs text-neutral-500">
                            Show this banner on website
                        </div>
                    </div>


                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        @checked(
                            old(
                                'is_active',
                                $banner->exists
                                    ? $banner->is_active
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
                            $banner->sort_order ?? 0
                        ) }}"
                        class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 text-sm outline-none dark:border-neutral-700 dark:bg-neutral-950 dark:text-white"
                    >

                </div>


                {{-- Start --}}
                <div>

                    <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">
                        Start Date
                    </label>

                    <input
                        type="datetime-local"
                        name="starts_at"
                        value="{{ old(
                            'starts_at',
                            $banner->starts_at
                                ? $banner->starts_at->format('Y-m-d\TH:i')
                                : ''
                        ) }}"
                        class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 text-sm outline-none dark:border-neutral-700 dark:bg-neutral-950 dark:text-white"
                    >

                </div>


                {{-- End --}}
                <div>

                    <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">
                        End Date
                    </label>

                    <input
                        type="datetime-local"
                        name="ends_at"
                        value="{{ old(
                            'ends_at',
                            $banner->ends_at
                                ? $banner->ends_at->format('Y-m-d\TH:i')
                                : ''
                        ) }}"
                        class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 text-sm outline-none dark:border-neutral-700 dark:bg-neutral-950 dark:text-white"
                    >

                </div>

            </div>

        </div>


        {{-- Submit --}}
        <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">

            <button
                type="submit"
                class="w-full rounded-xl bg-black px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-neutral-800 dark:bg-white dark:text-black"
            >
                {{ $editing
                    ? 'Update Banner'
                    : 'Create Banner'
                }}
            </button>


            <a
                href="{{ route(
                    'banners.index',
                    request()->route('current_team')
                ) }}"
                class="mt-3 flex w-full items-center justify-center rounded-xl border border-neutral-200 px-5 py-3 text-sm font-medium text-neutral-600 hover:bg-neutral-50 dark:border-neutral-700 dark:text-neutral-300 dark:hover:bg-neutral-800"
            >
                Cancel
            </a>

        </div>

    </div>

</div>


<script>
    function previewImage(input, previewId) {

        if (!input.files || !input.files[0]) {
            return;
        }

        const preview =
            document.getElementById(previewId);

        const reader =
            new FileReader();

        reader.onload = function (e) {

            preview.src =
                e.target.result;

            preview.classList.remove(
                'hidden'
            );

            const placeholder =
                preview.nextElementSibling;

            if (placeholder) {
                placeholder.classList.add(
                    'hidden'
                );
            }
        };

        reader.readAsDataURL(
            input.files[0]
        );
    }
</script>
