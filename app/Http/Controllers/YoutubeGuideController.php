<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Video dars uchun YouTube sozlamasi bo'yicha qadamma-qadam yo'riqnoma (saytning o'zida).
 */
class YoutubeGuideController extends Controller
{
    public function __invoke(Request $request): View
    {
        return view('guides.youtube', [
            'isTeacher' => $request->user()->hasRole('teacher'),
        ]);
    }
}
