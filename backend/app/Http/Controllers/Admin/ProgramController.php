<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProgramRequest;
use App\Models\Program;
use App\Services\CmsContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $search = $request->string('search')->toString();

        $programs = Program::query()
            ->with('author')
            ->when(in_array($status, ['active', 'planned', 'completed', 'paused'], true), fn ($q) => $q->where('program_status', $status))
            ->search($search, ['title', 'description', 'objectives'])
            ->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.programs.index', compact('programs', 'status', 'search'));
    }

    public function create(): View
    {
        return view('admin.programs.form', [
            'program' => new Program(['program_status' => 'active', 'is_published' => true]),
        ]);
    }

    public function store(ProgramRequest $request, CmsContentService $cms): RedirectResponse
    {
        $cms->saveProgram(null, $request->validated(), $request->file('featured_image'), $request->user());

        return redirect()->route('admin.programs.index')->with('success', 'Program created successfully.');
    }

    public function edit(Program $program): View
    {
        return view('admin.programs.form', compact('program'));
    }

    public function update(ProgramRequest $request, Program $program, CmsContentService $cms): RedirectResponse
    {
        $cms->saveProgram($program, $request->validated(), $request->file('featured_image'), $request->user());

        return redirect()->route('admin.programs.index')->with('success', 'Program updated successfully.');
    }

    public function destroy(Program $program, CmsContentService $cms): RedirectResponse
    {
        $cms->deleteProgram($program);

        return redirect()->route('admin.programs.index')->with('success', 'Program deleted.');
    }
}
