<x-layouts::app :title="__('Create Player Activity')">

    <div class="flex flex-col gap-6">

        <div>
            <h1 class="text-2xl font-bold text-neutral-900 dark:text-white">
                Create Player Activity
            </h1>

            <p class="text-sm text-neutral-500 dark:text-neutral-400">
                Add a new activity item for the website ticker.
            </p>
        </div>


        <form
            method="POST"
            action="{{ route(
                'admin.player-activities.store'
            ) }}"
        >

            @csrf

            @include(
                'player_activities._form'
            )

        </form>

    </div>

</x-layouts::app>
