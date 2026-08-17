<x-layouts::app :title="__('Create Game')">

    <div class="flex flex-col gap-6">

        <div>
            <h1 class="text-2xl font-bold dark:text-white">
                Create Game
            </h1>

            <p class="text-sm text-neutral-500">
                Add a new APK or Play Store game.
            </p>
        </div>


        <form
            action="{{ route('admin.games.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf

            @include('games._form')

        </form>

    </div>

</x-layouts::app>
