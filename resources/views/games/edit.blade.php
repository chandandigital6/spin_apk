<x-layouts::app :title="__('Edit Game')">

    <div class="flex flex-col gap-6">

        <div>
            <h1 class="text-2xl font-bold dark:text-white">
                Edit Game
            </h1>

            <p class="text-sm text-neutral-500">
                Update {{ $game->name }}.
            </p>
        </div>


        <form
            action="{{ route(
                'admin.games.update',
                $game
            ) }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf
            @method('PUT')

            @include('games._form')

        </form>

    </div>

</x-layouts::app>
