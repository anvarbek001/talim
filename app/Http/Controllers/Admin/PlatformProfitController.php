<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Controller;
use App\Services\AdminStatisticsService;
use App\Services\PlatformProfitService;
use App\Services\StudentPaymentService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlatformProfitController extends Controller
{
    public function __invoke(Request $request, PlatformProfitService $profit, AdminStatisticsService $statistics): View
    {
        $period = $request->query('davr');
        $period = is_string($period) && isset(PlatformProfitService::PERIODS[$period]) ? $period : 'oy';
        $since = $profit->since($period);

        return view('admin.profit.index', [
            'period' => $period,
            'periods' => PlatformProfitService::PERIODS,
            'totals' => $profit->totals($since),
            'byType' => $profit->byType($since),
            'months' => $statistics->monthlyRevenue(12)->reverse()->values(),
            'sales' => $profit->latestSales($since, AdminController::PER_PAGE),
            'typeLabels' => StudentPaymentService::TYPE_LABELS,
        ]);
    }
}
