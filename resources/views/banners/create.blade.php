<x-layouts::app :title="__('Create Banner')">

    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl">

        <div class="flex items-center justify-between">

            <div>

                <h1 class="text-2xl font-bold text-neutral-900 dark:text-white">
                    Create Banner
                </h1>

                <p class="text-sm text-neutral-500 dark:text-neutral-400">
                    Add new homepage offer or APK promotional banner.
                </p>

            </div>

        </div>


        <form
            action="{{ route(
                'banners.store',
                request()->route('current_team')
            ) }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf

            @include('banners._form')

        </form>

    </div>

</x-layouts::app>
