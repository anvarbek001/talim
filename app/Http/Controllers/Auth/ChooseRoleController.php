<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Auth\Concerns\RedirectsAfterAuthentication;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Tizimga kirgan, lekin roli yo'q hisob (eski yoki chala ro'yxatdan o'tgan)
 * shu yerda o'quvchi yoki o'qituvchi rolini tanlaydi.
 */
class ChooseRoleController extends Controller
{
    use RedirectsAfterAuthentication;

    public function show(Request $request): View|RedirectResponse
    {
        if (! $request->user()->needsRole()) {
            return redirect()->route($request->user()->homeRouteName());
        }

        return view('auth.google-choose-role', [
            'action' => route('role.store'),
            'email' => $request->user()->email,
        ]);
    }

    /**
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'role' => ['required', 'string', 'in:student,teacher'],
        ]);

        $user = $request->user();

        if ($user->needsRole()) {
            $user->assignRole($request->string('role')->value());
        }

        return $this->redirectAfterAuthentication($request, $user);
    }
}
