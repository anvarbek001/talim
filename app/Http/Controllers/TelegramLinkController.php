<?php

namespace App\Http\Controllers;

use App\Services\TelegramLinkService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class TelegramLinkController extends Controller
{
    public function __construct(protected TelegramLinkService $links) {}

    /**
     * Bir martalik havola bilan botni ochadi — bot /start bosilganda hisobni ulaydi.
     */
    public function redirect(): RedirectResponse
    {
        abort_unless($this->links->isAvailable(), 404);

        return redirect()->away($this->links->linkUrl(Auth::user()));
    }

    public function destroy(): RedirectResponse
    {
        $this->links->unlink(Auth::user());

        return back()->with('success', __("Telegram eslatmalari o'chirildi."));
    }
}
