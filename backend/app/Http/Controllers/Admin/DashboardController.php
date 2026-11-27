<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\CmsContentService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(CmsContentService $cms): View
    {
        $summary = $cms->dashboardSummary();

        return view('admin.dashboard', [
            'counts' => $summary['counts'],
            'recentUpdates' => $summary['recent_updates'],
        ]);
    }
}
