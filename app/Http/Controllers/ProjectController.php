<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /**
     * Display the authenticated user's projects.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        abort_unless($user instanceof User, 401);

        $projects = $user->projects()
            ->withCount('tasks')
            ->withCount([
                'tasks as completed_tasks_count' => function ($query) {
                    $query->where('status', 'completed');
                },
            ])
            ->latest()
            ->get();

        return view('pages.projects.index', compact('projects'));
    }


    /**
     * Show the create project page.
     */
    public function create(): View
    {
        return view('pages.projects.create');
    }


    /**
     * Store a new project.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user instanceof User, 401);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'status' => [
                'required',
                Rule::in(['active', 'on_hold', 'completed']),
            ],
        ]);

        $user->projects()->create($validated);

        return redirect()
            ->route('projects.index')
            ->with('success', 'تم إنشاء المشروع بنجاح!');
    }


    /**
     * Display one project with its tasks.
     */
    public function show(Request $request, int $project): View
    {
        $user = $request->user();

        abort_unless($user instanceof User, 401);

        $project = $user->projects()
            ->with(['tasks.categories'])
            ->withCount([
                'tasks',
                'tasks as completed_tasks_count' => function ($query) {
                    $query->where('status', 'completed');
                },
            ])
            ->findOrFail($project);

        $tasks = $project->tasks
            ->sortByDesc('created_at')
            ->values();

        return view('pages.projects.show', compact('project', 'tasks'));
    }


    /**
     * Show the edit project form.
     */
    public function edit(Request $request, int $project): View
    {
        $user = $request->user();

        abort_unless($user instanceof User, 401);

        $project = $user->projects()->findOrFail($project);

        return view('pages.projects.edit', compact('project'));
    }


    /**
     * Update an existing project.
     */
    public function update(Request $request, int $project): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user instanceof User, 401);

        $project = $user->projects()->findOrFail($project);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'status' => [
                'required',
                Rule::in(['active', 'on_hold', 'completed']),
            ],
        ]);

        $project->update($validated);

        return redirect()
            ->route('projects.show', $project->id)
            ->with('success', 'تم تحديث المشروع بنجاح!');
    }
}
