<?php

namespace App\Http\Controllers;

use App\Services\AdminStatisticsService;
use App\Services\TrafficReportService;
use App\Support\GroupPage;
use Illuminate\Routing\Controllers\HasMiddleware;

class AdminController extends Controller implements HasMiddleware
{
    /** Admin jadvallarida bir sahifadagi qatorlar soni. */
    public const PER_PAGE = 10;

    public function __construct(protected AdminStatisticsService $statsServ) {}

    public static function middleware(): array
    {
        return ['auth', 'admin'];
    }

    public function index(TrafficReportService $traffic)
    {
        $overview = $this->statsServ->overview();
        $topBooks = $this->statsServ->topByBooks();
        $topLessons = $this->statsServ->topByLessons();
        $topTests = $this->statsServ->topByTests();
        $teacherRevenue = GroupPage::make($this->statsServ->teacherRevenue(), 'reyting', self::PER_PAGE);
        $monthlyRevenue = $this->statsServ->monthlyRevenue();
        $platforms = $traffic->platforms(30);

        return view('admin.dashboard', compact('overview', 'topBooks', 'topLessons', 'topTests', 'teacherRevenue', 'monthlyRevenue', 'platforms'));
    }
}
