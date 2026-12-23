<?php

namespace App\Http\Controllers\Auth\Concerns;

use App\Models\User;
use App\Services\GroupService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Throwable;

/**
 * Muvaffaqiyatli autentifikatsiyadan (parol bilan kirish, ro'yxatdan o'tish
 * yoki Google orqali kirish) keyingi umumiy yo'naltirish mantiqi —
 * RegisteredUserController va AuthenticatedSessionControllerda bir xil kod
 * ikki marta takrorlangan edi, shu yerga chiqarildi (GoogleAuthController
 * ham shundan foydalanadi).
 */
trait RedirectsAfterAuthentication
{
    protected function redirectAfterAuthentication(Request $request, User $user): RedirectResponse
    {
        // OTM hisobi — faqat "OTMlar uchun" bo'limiga tegishli.
        if ($user->isUniversityUser()) {
            return redirect()->route('universities.index');
        }

        // Roli yo'q hisob avval rolini tanlaydi — aks holda o'qituvchi kabinetiga tushib qolardi.
        // Guruh taklifi sessiyada qoladi va rol tanlangach qabul qilinadi.
        if ($user->needsRole()) {
            return redirect()->route('role.choose');
        }

        // Guruh taklif havolasi orqali kelgan bo'lsa — kirishi/ro'yxatdan
        // o'tishi bilanoq shu guruhga qo'shib, to'g'ridan-to'g'ri guruh
        // sahifasiga yuboramiz.
        if ($code = $request->session()->pull('pending_group_invite')) {
            try {
                $group = app(GroupService::class)->acceptInviteCode($code, $user);

                return redirect()->route('groups.show', $group);
            } catch (Throwable) {
                // Taklif eskirgan/topilmagan bo'lsa — odatdagi yo'nalishga davom etamiz.
            }
        }

        $default = route($user->homeRouteName(), absolute: false);

        return redirect()->intended($default);
    }
}
