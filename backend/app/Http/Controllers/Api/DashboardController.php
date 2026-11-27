<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CmsContentService;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(CmsContentService $cms): JsonResponse
    {
        return response()->json([
            'data' => $cms->dashboardSummary(),
        ]);
    }
}
