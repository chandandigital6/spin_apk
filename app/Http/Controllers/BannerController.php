<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BannerController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Index
    |--------------------------------------------------------------------------
    */

    public function index(Request $request, $current_team = null)
    {
        $query = Banner::query();

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('subtitle', 'like', "%{$search}%")
                    ->orWhere('badge', 'like', "%{$search}%");
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Status Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            }

            if ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $banners = $query
            ->orderBy('sort_order')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total' => Banner::count(),

            'active' => Banner::where(
                'is_active',
                true
            )->count(),

            'inactive' => Banner::where(
                'is_active',
                false
            )->count(),

            'scheduled' => Banner::where(
                'starts_at',
                '>',
                now()
            )->count(),
        ];

        return view('banners.index', compact(
            'banners',
            'stats'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Create
    |--------------------------------------------------------------------------
    */

    public function create($current_team = null)
    {
        $banner = new Banner();

        return view('banners.create', compact(
            'banner'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Store
    |--------------------------------------------------------------------------
    */

    public function store(
        Request $request,
        $current_team = null
    ) {
        $validated = $this->validateBanner($request);

        /*
        |--------------------------------------------------------------------------
        | Desktop Image
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('image')) {
            $validated['image'] = $request
                ->file('image')
                ->store(
                    'banners/desktop',
                    'public'
                );
        } elseif ($request->filled('image_url')) {
            $validated['image'] = trim(
                $request->image_url
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Mobile Image
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('mobile_image')) {
            $validated['mobile_image'] = $request
                ->file('mobile_image')
                ->store(
                    'banners/mobile',
                    'public'
                );
        } elseif ($request->filled('mobile_image_url')) {
            $validated['mobile_image'] = trim(
                $request->mobile_image_url
            );
        }

        $validated['is_active'] = $request->boolean(
            'is_active'
        );

        unset(
            $validated['image_url'],
            $validated['mobile_image_url']
        );

        Banner::create($validated);

        return redirect()
            ->route(
                'banners.index',
                $this->routeTeamParameter($current_team)
            )
            ->with(
                'success',
                'Banner created successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Edit
    |--------------------------------------------------------------------------
    */

    public function edit(
        $current_team,
        Banner $banner
    ) {
        return view('banners.edit', compact(
            'banner'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Update
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        $current_team,
        Banner $banner
    ) {
        $validated = $this->validateBanner(
            $request
        );

        /*
        |--------------------------------------------------------------------------
        | Desktop Image
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('image')) {

            $this->deleteLocalImage(
                $banner->image
            );

            $validated['image'] = $request
                ->file('image')
                ->store(
                    'banners/desktop',
                    'public'
                );
        } elseif ($request->filled('image_url')) {

            $this->deleteLocalImage(
                $banner->image
            );

            $validated['image'] = trim(
                $request->image_url
            );
        } else {

            $validated['image'] =
                $banner->image;
        }

        /*
        |--------------------------------------------------------------------------
        | Mobile Image
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('mobile_image')) {

            $this->deleteLocalImage(
                $banner->mobile_image
            );

            $validated['mobile_image'] = $request
                ->file('mobile_image')
                ->store(
                    'banners/mobile',
                    'public'
                );
        } elseif (
            $request->filled(
                'mobile_image_url'
            )
        ) {

            $this->deleteLocalImage(
                $banner->mobile_image
            );

            $validated['mobile_image'] = trim(
                $request->mobile_image_url
            );
        } else {

            $validated['mobile_image'] =
                $banner->mobile_image;
        }

        $validated['is_active'] = $request->boolean(
            'is_active'
        );

        unset(
            $validated['image_url'],
            $validated['mobile_image_url']
        );

        $banner->update($validated);

        return redirect()
            ->route(
                'banners.index',
                $this->routeTeamParameter($current_team)
            )
            ->with(
                'success',
                'Banner updated successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Duplicate
    |--------------------------------------------------------------------------
    */

    public function duplicate(
        $current_team,
        Banner $banner
    ) {
        $newBanner = $banner->replicate();

        $newBanner->title =
            $banner->title . ' - Copy';

        $newBanner->is_active = false;

        $newBanner->sort_order =
            Banner::max('sort_order') + 1;

        /*
         * Images same path use karenge.
         * Physical image duplicate karne ki
         * zarurat nahi hai.
         */

        $newBanner->save();

        return redirect()
            ->route(
                'banners.edit',
                [
                    $current_team,
                    $newBanner,
                ]
            )
            ->with(
                'success',
                'Banner duplicated successfully. Edit and activate it when ready.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Destroy
    |--------------------------------------------------------------------------
    */

    public function destroy(
        $current_team,
        Banner $banner
    ) {
        $this->deleteLocalImage(
            $banner->image
        );

        /*
         * Mobile aur desktop image same ho
         * sakti hai, isliye compare.
         */

        if (
            $banner->mobile_image &&
            $banner->mobile_image !==
            $banner->image
        ) {
            $this->deleteLocalImage(
                $banner->mobile_image
            );
        }

        $banner->delete();

        return redirect()
            ->route(
                'banners.index',
                $this->routeTeamParameter($current_team)
            )
            ->with(
                'success',
                'Banner deleted successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Toggle Status
    |--------------------------------------------------------------------------
    */

    public function toggleStatus(
        $current_team,
        Banner $banner
    ) {
        $banner->update([
            'is_active' =>
            !$banner->is_active,
        ]);

        return back()->with(
            'success',
            'Banner status updated successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

    private function validateBanner(
        Request $request
    ): array {
        return $request->validate([
            'badge' => [
                'nullable',
                'string',
                'max:50',
            ],

            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'subtitle' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'image_url' => [
                'nullable',
                'url',
                'max:2000',
            ],

            'mobile_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'mobile_image_url' => [
                'nullable',
                'url',
                'max:2000',
            ],

            'url' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'button_text' => [
                'nullable',
                'string',
                'max:100',
            ],

            'sort_order' => [
                'required',
                'integer',
                'min:0',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],

            'starts_at' => [
                'nullable',
                'date',
            ],

            'ends_at' => [
                'nullable',
                'date',
                'after_or_equal:starts_at',
            ],
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Local Image
    |--------------------------------------------------------------------------
    */

    private function deleteLocalImage(
        ?string $path
    ): void {
        if (!$path) {
            return;
        }

        if (
            str_starts_with(
                $path,
                'http://'
            ) ||
            str_starts_with(
                $path,
                'https://'
            )
        ) {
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

    private function routeTeamParameter(
        $currentTeam
    ): array {
        if (!$currentTeam) {
            return [];
        }

        return [$currentTeam];
    }
}
