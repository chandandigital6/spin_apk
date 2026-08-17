<x-layouts::app :title="__('Edit Banner')">

    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl">

        <div>

            <h1 class="text-2xl font-bold text-neutral-900 dark:text-white">
                Edit Banner
            </h1>

            <p class="text-sm text-neutral-500 dark:text-neutral-400">
                Update banner content, images and publishing settings.
            </p>

        </div>


        <form
            action="{{ route(
                'banners.update',
                [
                    request()->route('current_team'),
                    $banner
                ]
            ) }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf
            @method('PUT')

            @include('banners._form')

        </form>

    </div>

</x-layouts::app>
