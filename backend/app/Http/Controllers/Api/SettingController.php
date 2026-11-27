<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingUpdateRequest;
use App\Models\Setting;
use App\Services\CmsContentService;
use Illuminate\Http\JsonResponse;

class SettingController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => Setting::keyValueMap(),
        ]);
    }

    public function update(SettingUpdateRequest $request, CmsContentService $cms): JsonResponse
    {
        $updated = $cms->updateSettings($request->validated(), $request->file('logo'), $request->user());

        return response()->json([
            'message' => 'Settings updated successfully.',
            'data' => $updated,
        ]);
    }
}
