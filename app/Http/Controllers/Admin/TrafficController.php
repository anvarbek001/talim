<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Controller;
use App\Services\TrafficReportService;
use App\Support\GroupPage;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrafficController extends Controller
{
    public function __invoke(Request $request, TrafficReportService $traffic): View
    {
        $days = $request->integer('days', 7);
        $days = array_key_exists($days, TrafficReportService::PERIODS) ? $days : 7;

        $summary = $traffic->summary($days, TrafficReportService::TABLE_LIMIT);
        foreach (['sources' => 'manba', 'landings' => 'kirish', 'exits' => 'chiqish'] as $table => $pageName) {
            $summary[$table] = GroupPage::make(collect($summary[$table]), $pageName, AdminController::PER_PAGE);
        }

        return view('admin.traffic.index', [
            'days' => $days,
            'periods' => TrafficReportService::PERIODS,
            'summary' => $summary,
            'platforms' => $traffic->platforms($days),
            'connected' => [
                'Google Analytics' => filled(config('services.analytics.google_id')),
                'Yandex Metrika' => filled(config('services.analytics.yandex_id')),
                'Google Search Console' => filled(config('seo.google_verification')),
                'Yandex Webmaster' => filled(config('seo.yandex_verification')),
            ],
        ]);
    }
}
