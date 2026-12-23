<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Auth\Concerns\RedirectsAfterAuthentication;
use App\Http\Controllers\Controller;
use App\Models\University;
use App\Models\User;
use App\Rules\PlainEmailAddress;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    use RedirectsAfterAuthentication;

    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    public function registerUniversity(): View
    {
        $universities = University::all();

        return view('auth.registerUniversity', compact('universities'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email:rfc,filter', new PlainEmailAddress, 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'string', 'in:student,teacher'],
        ]);

        // Hisob va rol birga saqlanadi — rolsiz "chala" hisob qolib ketmasin.
        $user = DB::transaction(function () use ($request): User {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // Ro'yxatdan o'tgan tilda kabinet ham ochilsin (qarang: SetUserLocale).
            $user->forceFill(['locale' => app()->getLocale()])->save();
            $user->assignRole($request->string('role')->value());

            return $user;
        });

        event(new Registered($user));
        Auth::login($user);

        return $this->redirectAfterAuthentication($request, $user);
    }

    public function storeUniversity(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email:rfc,filter', new PlainEmailAddress, 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            // OTM tanlanmasa hisob rolsiz oddiy platforma hisobiga aylanib qolardi.
            'university_id' => ['required', 'integer', 'exists:universities,id'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'university_id' => $request->integer('university_id'),
        ]);

        $user->forceFill(['locale' => app()->getLocale()])->save();

        event(new Registered($user));
        Auth::login($user);

        return redirect()->route('universities.index');
    }
}
