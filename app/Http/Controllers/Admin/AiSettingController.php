<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;

/**
 * Admin → sun'iy intellektni hamma uchun yoqish yoki o'chirish.
 * O'chiq bo'lganda ham SI Premium paketi faol o'qituvchilarga va
 * o'qituvchi obunasi faol o'quvchilarga ochiq qoladi (User::canUseAi).
 */
class AiSettingController extends Controller implements HasMiddleware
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

        Setting::setAiEnabled((bool) $validated['enabled']);

        return back()->with('success', $validated['enabled']
            ? "Sun'iy intellekt hamma uchun yoqildi"
            : "Sun'iy intellekt yopildi — faqat Premium o'qituvchilar va obunachi o'quvchilarga ochiq");
    }
}
