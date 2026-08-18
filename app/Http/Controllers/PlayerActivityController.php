<?php

namespace App\Http\Controllers;

use App\Models\PlayerActivity;
use Illuminate\Http\Request;


class PlayerActivityController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Index
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query =
            PlayerActivity::query();

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {
            $search =
                trim($request->search);

            $query->where(
                function ($q) use ($search) {
                    $q->where(
                        'player_name',
                        'like',
                        "%{$search}%"
                    )
                    ->orWhere(
                        'city',
                        'like',
                        "%{$search}%"
                    )
                    ->orWhere(
                        'label',
                        'like',
                        "%{$search}%"
                    );
                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Status Filter
        |--------------------------------------------------------------------------
        */

        if (
            $request->status ===
            'active'
        ) {
            $query->where(
                'is_active',
                true
            );
        }

        if (
            $request->status ===
            'inactive'
        ) {
            $query->where(
                'is_active',
                false
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Online Filter
        |--------------------------------------------------------------------------
        */

        if (
            $request->online ===
            'online'
        ) {
            $query->where(
                'is_online',
                true
            );
        }

        if (
            $request->online ===
            'offline'
        ) {
            $query->where(
                'is_online',
                false
            );
        }

        $activities =
            $query
                ->orderBy('sort_order')
                ->latest('id')
                ->paginate(20)
                ->withQueryString();

        $stats = [
            'total' =>
                PlayerActivity::count(),

            'active' =>
                PlayerActivity::where(
                    'is_active',
                    true
                )->count(),

            'inactive' =>
                PlayerActivity::where(
                    'is_active',
                    false
                )->count(),

            'online' =>
                PlayerActivity::where(
                    'is_online',
                    true
                )->count(),
        ];

        return view(
            'player_activities.index',
            compact(
                'activities',
                'stats'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Create
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $activity =
            new PlayerActivity([
                'is_active' => true,
                'is_online' => true,
                'label' => 'Demo activity',
                'status_text' => 'Online',
                'sort_order' => 0,
            ]);

        return view(
            'player_activities.create',
            compact('activity')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Store
    |--------------------------------------------------------------------------
    */

    public function store(
        Request $request
    ) {
        $validated =
            $this->validateActivity(
                $request
            );

        $validated['is_active'] =
            $request->boolean(
                'is_active'
            );

        $validated['is_online'] =
            $request->boolean(
                'is_online'
            );

        PlayerActivity::create(
            $validated
        );

        return redirect()
            ->route(
                'admin.player-activities.index'
            )
            ->with(
                'success',
                'Player activity created successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Edit
    |--------------------------------------------------------------------------
    */

    public function edit(
        PlayerActivity $playerActivity
    ) {
        $activity =
            $playerActivity;

        return view(
            'player_activities.edit',
            compact('activity')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        PlayerActivity $playerActivity
    ) {
        $validated =
            $this->validateActivity(
                $request
            );

        $validated['is_active'] =
            $request->boolean(
                'is_active'
            );

        $validated['is_online'] =
            $request->boolean(
                'is_online'
            );

        $playerActivity->update(
            $validated
        );

        return redirect()
            ->route(
                'admin.player-activities.index'
            )
            ->with(
                'success',
                'Player activity updated successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Duplicate
    |--------------------------------------------------------------------------
    */

    public function duplicate(
        PlayerActivity $playerActivity
    ) {
        $copy =
            $playerActivity->replicate();

        $copy->player_name =
            $playerActivity->player_name
            . ' Copy';

        $copy->is_active = false;

        $copy->sort_order =
            (
                PlayerActivity::max(
                    'sort_order'
                ) ?? 0
            ) + 1;

        $copy->save();

        return redirect()
            ->route(
                'admin.player-activities.edit',
                $copy
            )
            ->with(
                'success',
                'Activity duplicated successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Toggle Status
    |--------------------------------------------------------------------------
    */

    public function toggleStatus(
        PlayerActivity $playerActivity
    ) {
        $playerActivity->update([
            'is_active' =>
                !$playerActivity->is_active,
        ]);

        return back()->with(
            'success',
            'Activity status updated.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Toggle Online
    |--------------------------------------------------------------------------
    */

    public function toggleOnline(
        PlayerActivity $playerActivity
    ) {
        $playerActivity->update([
            'is_online' =>
                !$playerActivity->is_online,
        ]);

        return back()->with(
            'success',
            'Online status updated.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Delete
    |--------------------------------------------------------------------------
    */

    public function destroy(
        PlayerActivity $playerActivity
    ) {
        $playerActivity->delete();

        return redirect()
            ->route(
                'admin.player-activities.index'
            )
            ->with(
                'success',
                'Player activity deleted successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

    private function validateActivity(
        Request $request
    ): array {
        return $request->validate([
            'player_name' => [
                'required',
                'string',
                'max:255',
            ],

            'city' => [
                'nullable',
                'string',
                'max:150',
            ],

            'amount' => [
                'required',
                'numeric',
                'min:0',
            ],

            'label' => [
                'nullable',
                'string',
                'max:255',
            ],

            'status_text' => [
                'nullable',
                'string',
                'max:100',
            ],

            'sort_order' => [
                'required',
                'integer',
                'min:0',
            ],

            'occurred_at' => [
                'nullable',
                'date',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],

            'is_online' => [
                'nullable',
                'boolean',
            ],
        ]);
    }
}
