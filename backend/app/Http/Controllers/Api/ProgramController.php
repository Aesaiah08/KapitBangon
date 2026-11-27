<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProgramRequest;
use App\Http\Resources\ProgramResource;
use App\Models\Program;
use App\Services\CmsContentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProgramController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = min(max((int) $request->integer('per_page', 9), 1), 50);
        $status = $request->string('status')->toString();

        $programs = Program::query()
            ->with('author')
            ->published()
            ->when(in_array($status, ['active', 'planned', 'completed', 'paused'], true), fn ($q) => $q->where('program_status', $status))
            ->search($request->string('search'), ['title', 'description', 'objectives'])
            ->latest('updated_at')
            ->paginate($perPage);

        return ProgramResource::collection($programs);
    }

    public function adminIndex(Request $request): AnonymousResourceCollection
    {
        $perPage = min(max((int) $request->integer('per_page', 15), 1), 50);
        $status = $request->string('status')->toString();

        $programs = Program::query()
            ->with('author')
            ->when(in_array($status, ['active', 'planned', 'completed', 'paused'], true), fn ($q) => $q->where('program_status', $status))
            ->search($request->string('search'), ['title', 'description', 'objectives'])
            ->latest('updated_at')
            ->paginate($perPage);

        return ProgramResource::collection($programs);
    }

    public function show(int $id): ProgramResource
    {
        $program = Program::query()
            ->with('author')
            ->published()
            ->findOrFail($id);

        return new ProgramResource($program);
    }

    public function store(ProgramRequest $request, CmsContentService $cms): JsonResponse
    {
        $program = $cms->saveProgram(null, $request->validated(), $request->file('featured_image'), $request->user());

        return (new ProgramResource($program))
            ->response()
            ->setStatusCode(201);
    }

    public function update(ProgramRequest $request, int $id, CmsContentService $cms): ProgramResource
    {
        $program = Program::query()->findOrFail($id);
        $updated = $cms->saveProgram($program, $request->validated(), $request->file('featured_image'), $request->user());

        return new ProgramResource($updated);
    }

    public function destroy(int $id, CmsContentService $cms): JsonResponse
    {
        $program = Program::query()->findOrFail($id);
        $cms->deleteProgram($program);

        return response()->json(['message' => 'Program deleted successfully.']);
    }
}
