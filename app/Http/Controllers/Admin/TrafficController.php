<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\TrafficReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrafficController extends Controller
{
    public function __invoke(Request $request, TrafficReportService $traffic): View
    {
        $days = $request->integer('days', 7);
        $days = array_key_exists($days, TrafficReportService::PERIODS) ? $days : 7;

        return view('admin.traffic.index', [
            'days' => $days,
            'periods' => TrafficReportService::PERIODS,
            'summary' => $traffic->summary($days),
            'connected' => [
                'Google Analytics' => filled(config('services.analytics.google_id')),
                'Yandex Metrika' => filled(config('services.analytics.yandex_id')),
                'Google Search Console' => filled(config('seo.google_verification')),
                'Yandex Webmaster' => filled(config('seo.yandex_verification')),
            ],
        ]);
    }
}
