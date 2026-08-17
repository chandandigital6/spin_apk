<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class GameController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Index
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = Game::query();

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {
            $search = trim(
                $request->search
            );

            $query->where(
                function ($q) use ($search) {
                    $q->where(
                        'name',
                        'like',
                        "%{$search}%"
                    )
                    ->orWhere(
                        'slug',
                        'like',
                        "%{$search}%"
                    )
                    ->orWhere(
                        'category',
                        'like',
                        "%{$search}%"
                    )
                    ->orWhere(
                        'developer',
                        'like',
                        "%{$search}%"
                    )
                    ->orWhere(
                        'referral_code',
                        'like',
                        "%{$search}%"
                    );
                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Status
        |--------------------------------------------------------------------------
        */

        if (
            $request->status === 'active'
        ) {
            $query->where(
                'is_active',
                true
            );
        }

        if (
            $request->status === 'inactive'
        ) {
            $query->where(
                'is_active',
                false
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Distribution
        |--------------------------------------------------------------------------
        */

        if (
            in_array(
                $request->distribution_type,
                ['play_store', 'apk']
            )
        ) {
            $query->where(
                'distribution_type',
                $request->distribution_type
            );
        }

        $games = $query
            ->orderBy('sort_order')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        $stats = [
            'total' => Game::count(),

            'active' => Game::where(
                'is_active',
                true
            )->count(),

            'featured' => Game::where(
                'is_featured',
                true
            )->count(),

            'play_store' => Game::where(
                'distribution_type',
                'play_store'
            )->count(),

            'apk' => Game::where(
                'distribution_type',
                'apk'
            )->count(),
        ];

        return view(
            'games.index',
            compact(
                'games',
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
        $game = new Game([
            'distribution_type' => 'apk',
            'is_active' => true,
            'is_featured' => false,
            'sort_order' => 0,
        ]);

        return view(
            'games.create',
            compact('game')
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
            $this->validateGame(
                $request
            );

        /*
        |--------------------------------------------------------------------------
        | Unique Slug
        |--------------------------------------------------------------------------
        */

        $validated['slug'] =
            $this->makeUniqueSlug(
                $request->slug
                    ?: $request->name
            );

        /*
        |--------------------------------------------------------------------------
        | Icon
        |--------------------------------------------------------------------------
        */

        if (
            $request->hasFile('icon')
        ) {
            $validated['icon'] =
                $request
                    ->file('icon')
                    ->store(
                        'games/icons',
                        'public'
                    );
        }

        /*
        |--------------------------------------------------------------------------
        | Distribution
        |--------------------------------------------------------------------------
        */

        if (
            $validated['distribution_type']
            === 'play_store'
        ) {
            $validated['apk_path'] = null;
            $validated['apk_size_bytes'] = null;
        }

        if (
            $validated['distribution_type']
            === 'apk'
        ) {
            $apkFile =
                $request->file('apk_file');

            /*
             * File size BEFORE storing.
             */
            $validated['apk_size_bytes'] =
                $apkFile->getSize();

            $validated['apk_path'] =
                $apkFile->store(
                    'games/apks',
                    'public'
                );

            $validated['play_store_url'] =
                null;
        }

        /*
        |--------------------------------------------------------------------------
        | Checkboxes
        |--------------------------------------------------------------------------
        */

        $validated['is_active'] =
            $request->boolean(
                'is_active'
            );

        $validated['is_featured'] =
            $request->boolean(
                'is_featured'
            );

        unset(
            $validated['apk_file']
        );

        Game::create($validated);

        return redirect()
            ->route('admin.games.index')
            ->with(
                'success',
                'Game created successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Edit
    |--------------------------------------------------------------------------
    */

    public function edit(Game $game)
    {
        return view(
            'games.edit',
            compact('game')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Game $game
    ) {
        $validated =
            $this->validateGame(
                $request,
                $game
            );

        /*
        |--------------------------------------------------------------------------
        | Slug
        |--------------------------------------------------------------------------
        */

        $validated['slug'] =
            $this->makeUniqueSlug(
                $request->slug
                    ?: $request->name,
                $game->id
            );

        /*
        |--------------------------------------------------------------------------
        | Icon
        |--------------------------------------------------------------------------
        */

        if (
            $request->hasFile('icon')
        ) {
            $this->deleteLocalFile(
                $game->icon
            );

            $validated['icon'] =
                $request
                    ->file('icon')
                    ->store(
                        'games/icons',
                        'public'
                    );
        } else {
            $validated['icon'] =
                $game->icon;
        }

        /*
        |--------------------------------------------------------------------------
        | PLAY STORE
        |--------------------------------------------------------------------------
        */

        if (
            $validated['distribution_type']
            === 'play_store'
        ) {
            /*
             * Old APK remove because
             * Play Store selected.
             */

            $this->deleteLocalFile(
                $game->apk_path
            );

            $validated['apk_path'] = null;

            $validated['apk_size_bytes'] =
                null;
        }

        /*
        |--------------------------------------------------------------------------
        | APK UPLOAD
        |--------------------------------------------------------------------------
        */

        if (
            $validated['distribution_type']
            === 'apk'
        ) {
            $validated['play_store_url'] =
                null;

            if (
                $request->hasFile('apk_file')
            ) {
                $this->deleteLocalFile(
                    $game->apk_path
                );

                $apkFile =
                    $request->file(
                        'apk_file'
                    );

                /*
                 * Automatic size calculation
                 */
                $validated['apk_size_bytes'] =
                    $apkFile->getSize();

                $validated['apk_path'] =
                    $apkFile->store(
                        'games/apks',
                        'public'
                    );
            } else {
                /*
                 * Existing APK preserve.
                 */
                $validated['apk_path'] =
                    $game->apk_path;

                $validated['apk_size_bytes'] =
                    $game->apk_size_bytes;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Checkboxes
        |--------------------------------------------------------------------------
        */

        $validated['is_active'] =
            $request->boolean(
                'is_active'
            );

        $validated['is_featured'] =
            $request->boolean(
                'is_featured'
            );

        unset(
            $validated['apk_file']
        );

        $game->update($validated);

        return redirect()
            ->route('admin.games.index')
            ->with(
                'success',
                'Game updated successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Duplicate
    |--------------------------------------------------------------------------
    */

    public function duplicate(Game $game)
    {
        $newGame = $game->replicate();

        $newGame->name =
            $game->name . ' Copy';

        $newGame->slug =
            $this->makeUniqueSlug(
                $game->name . '-copy'
            );

        $newGame->is_active = false;
        $newGame->is_featured = false;

        $newGame->sort_order =
            (Game::max('sort_order') ?? 0)
            + 1;

        /*
         * Same APK/icon path remains.
         * Physical duplicate file nahi banega.
         */

        $newGame->save();

        return redirect()
            ->route(
                'admin.games.edit',
                $newGame
            )
            ->with(
                'success',
                'Game duplicated successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Toggle Status
    |--------------------------------------------------------------------------
    */

    public function toggleStatus(
        Game $game
    ) {
        $game->update([
            'is_active' =>
                !$game->is_active,
        ]);

        return back()->with(
            'success',
            'Game status updated successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Destroy
    |--------------------------------------------------------------------------
    */

    public function destroy(
        Game $game
    ) {
        $this->deleteLocalFile(
            $game->icon
        );

        $this->deleteLocalFile(
            $game->apk_path
        );

        $game->delete();

        return redirect()
            ->route('admin.games.index')
            ->with(
                'success',
                'Game deleted successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

    private function validateGame(
        Request $request,
        ?Game $game = null
    ): array {
        $rules = [
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'slug' => [
                'nullable',
                'string',
                'max:255',
            ],

            'category' => [
                'nullable',
                'string',
                'max:100',
            ],

            'tag' => [
                'nullable',
                'string',
                'max:100',
            ],

            'version' => [
                'nullable',
                'string',
                'max:100',
            ],

            'developer' => [
                'nullable',
                'string',
                'max:255',
            ],

            'min_android' => [
                'nullable',
                'string',
                'max:100',
            ],

            'short_description' => [
                'nullable',
                'string',
                'max:500',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'icon' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'distribution_type' => [
                'required',
                Rule::in([
                    'play_store',
                    'apk',
                ]),
            ],

            'play_store_url' => [
                'nullable',
                'url',
                'max:2000',
            ],

            /*
             * 500 MB max example.
             * Increase according to server.
             */

            'apk_file' => [
                'nullable',
                'file',
                'extensions:apk',
                'max:512000',
            ],

            'downloads' => [
                'nullable',
                'string',
                'max:100',
            ],

            'people_earning' => [
                'nullable',
                'string',
                'max:100',
            ],

            'rating' => [
                'nullable',
                'numeric',
                'min:0',
                'max:5',
            ],

            'referral_code' => [
                'nullable',
                'string',
                'max:100',
            ],

            'referral_bonus' => [
                'nullable',
                'string',
                'max:255',
            ],

            'signup_bonus_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'signup_bonus_label' => [
                'nullable',
                'string',
                'max:255',
            ],

            'sort_order' => [
                'required',
                'integer',
                'min:0',
            ],

            'published_at' => [
                'nullable',
                'date',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],

            'is_featured' => [
                'nullable',
                'boolean',
            ],
        ];

        $validated =
            $request->validate($rules);

        /*
        |--------------------------------------------------------------------------
        | Custom Distribution Validation
        |--------------------------------------------------------------------------
        */

        if (
            $request->distribution_type
            === 'play_store'
            &&
            !$request->filled(
                'play_store_url'
            )
        ) {
            abort(
                redirect()
                    ->back()
                    ->withInput()
                    ->withErrors([
                        'play_store_url' =>
                            'Play Store URL is required.',
                    ])
            );
        }

        if (
            $request->distribution_type
            === 'apk'
        ) {
            $hasExistingApk =
                $game &&
                !empty($game->apk_path);

            if (
                !$request->hasFile(
                    'apk_file'
                )
                &&
                !$hasExistingApk
            ) {
                abort(
                    redirect()
                        ->back()
                        ->withInput()
                        ->withErrors([
                            'apk_file' =>
                                'Please upload an APK file.',
                        ])
                );
            }
        }

        return $validated;
    }

    /*
    |--------------------------------------------------------------------------
    | Unique Slug
    |--------------------------------------------------------------------------
    */

    private function makeUniqueSlug(
        string $value,
        ?int $ignoreId = null
    ): string {
        $baseSlug =
            Str::slug($value);

        if (!$baseSlug) {
            $baseSlug = 'game';
        }

        $slug = $baseSlug;
        $counter = 1;

        while (
            Game::where('slug', $slug)
                ->when(
                    $ignoreId,
                    fn ($q) =>
                    $q->where(
                        'id',
                        '!=',
                        $ignoreId
                    )
                )
                ->exists()
        ) {
            $slug =
                $baseSlug .
                '-' .
                $counter;

            $counter++;
        }

        return $slug;
    }

    /*
    |--------------------------------------------------------------------------
    | Delete File
    |--------------------------------------------------------------------------
    */

    private function deleteLocalFile(
        ?string $path
    ): void {
        if (!$path) {
            return;
        }

        if (
            Storage::disk('public')
                ->exists($path)
        ) {
            Storage::disk('public')
                ->delete($path);
        }
    }
}
