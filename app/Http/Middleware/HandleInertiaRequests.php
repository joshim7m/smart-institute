<?php

namespace App\Http\Middleware;

use App\Models\Institute;
use App\Models\SocialLinkSetting;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        $user = $request->user();

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'name' => $user->name,
                    'phone' => $user->phone,
                    'user_type' => $user->user_type,
                    'is_active' => $user->is_active,
                    'phone_verified_at' => $user->phone_verified_at?->toDateTimeString(),
                    'roles' => $user->getRoleNames(),
                    'permissions' => $user->getAllPermissions()->pluck('name'),
                    'photo' => $user->userDetail?->photo,
                ] : null,
            ],
            'permissions' => $user ? $user->getAllPermissions()->pluck('name') : [],
            'flash' => [
                'success' => session('success'),
                'error' => session('error'),
                'status' => session('status'),
            ],
            'institute' => Institute::with('detail')->first(),
            'socialLinks' => SocialLinkSetting::all(),
        ];
    }
}
