<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;

/**
 * Admin → obunasiz o'qituvchilar uchun guruh soni va jonli dars
 * daqiqalari cheklovini yoqish yoki o'chirish.
 */
class GroupLimitSettingController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['auth', 'admin'];
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'enabled' => ['required', 'boolean'],
        ]);

        Setting::setGroupLimitsEnabled((bool) $validated['enabled']);

        return back()->with('success', $validated['enabled']
            ? 'Guruh va jonli dars cheklovi yoqildi'
            : "Guruh va jonli dars cheklovi o'chirildi");
    }
}
