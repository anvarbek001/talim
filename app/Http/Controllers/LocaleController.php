<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetPublicLocale;
use App\Support\Localized;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Kabinetdagi til almashtirgich (UZ/RU): tanlov sessiyaga va kirgan
 * foydalanuvchining profiliga (users.locale) yoziladi.
 */
class LocaleController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'locale' => ['required', Rule::in(Localized::LOCALES)],
        ]);

        $request->session()->put(SetPublicLocale::SESSION_KEY, $validated['locale']);
        $request->user()?->forceFill(['locale' => $validated['locale']])->save();

        return back();
    }
}
