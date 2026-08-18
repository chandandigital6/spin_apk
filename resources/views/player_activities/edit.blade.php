<x-layouts::app :title="__('Edit Player Activity')">

    <div class="flex flex-col gap-6">

        <div>
            <h1 class="text-2xl font-bold text-neutral-900 dark:text-white">
                Edit Player Activity
            </h1>

            <p class="text-sm text-neutral-500 dark:text-neutral-400">
                Update {{ $activity->player_name }} activity.
            </p>
        </div>


        <form
            method="POST"
            action="{{ route(
                'admin.player-activities.update',
                $activity
            ) }}"
        >

            @csrf
            @method('PUT')

            @include(
                'player_activities._form'
            )

        </form>

    </div>

</x-layouts::app>
