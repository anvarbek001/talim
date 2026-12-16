<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Ommaviy huquqiy hujjatlar: ommaviy oferta, maxfiylik siyosati va
 * foydalanish shartlari. Rekvizitlar config/legal.php dan olinadi.
 */
class LegalController extends Controller
{
    public function offer(): View
    {
        return view('legal.offer');
    }

    public function privacy(): View
    {
        return view('legal.privacy');
    }

    public function terms(): View
    {
        return view('legal.terms');
    }
}
