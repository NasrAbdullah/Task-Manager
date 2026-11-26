<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TaskController extends Controller
{
    /**
     * Get a task owned by the authenticated user.
     */
    private function findUserTask(User $user, int $task): Task
    {
        return Task::query()
            ->whereHas('project', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->with(['project', 'categories'])
            ->findOrFail($task);
    }


    /**
     * Display all tasks belonging to the current user.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        abort_unless($user instanceof User, 401);

        $tasks = Task::query()
            ->whereHas('project', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->with(['project', 'categories'])
            ->latest()
            ->get();

        $projects = $user->projects()->orderBy('name')->get();

        $categories = $user->categories()->orderBy('name')->get();

        return view('pages.tasks.index', compact(
            'tasks',
            'projects',
            'categories'
        ));
    }


    /**
     * Show the create task form.
     */
    public function create(Request $request): View
    {
        $user = $request->user();

        abort_unless($user instanceof User, 401);

        $projects = $user->projects()->orderBy('name')->get();

        $categories = $user->categories()->orderBy('name')->get();

        $selectedProject = $request->filled('project')
            ? $user->projects()->find($request->integer('project'))
            : null;

        return view('pages.tasks.create', [
            'projects' => $projects,
            'categories' => $categories,
            'authenticated' => true,
            'selectedProject' => $selectedProject,
            'due_date' => $validated['due_date'] ?? null,
        ]);
    }


    /**
     * Store a new task.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user instanceof User, 401);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],

            'project_id' => [
                'required',
                'integer',
                Rule::exists('projects', 'id')
                    ->where(fn ($query) => $query->where('user_id', $user->id)),
            ],

            'priority' => [
                'required',
                Rule::in(['low', 'medium', 'high']),
            ],

            'status' => [
                'required',
                Rule::in(['pending', 'in_progress', 'completed']),
            ],

            'categories' => ['nullable', 'array'],

            'categories.*' => [
                'integer',
                Rule::exists('categories', 'id')
                    ->where(fn ($query) => $query->where('user_id', $user->id)),
            ],
            'due_date' => [
                'nullable',
                'date',
            ],
        ]);

        $task = DB::transaction(function () use ($validated) {
            $task = Task::create([
                'project_id' => $validated['project_id'],
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'priority' => $validated['priority'],
                'status' => $validated['status'],
            ]);

            $task->categories()->sync($validated['categories'] ?? []);

            return $task;
        });

        return redirect()
            ->route('projects.show', $task->project_id)
            ->with('success', 'تم إنشاء المهمة بنجاح!');
    }


    /**
     * Show the edit task form.
     */
    public function edit(Request $request, int $task): View
    {
        $user = $request->user();

        abort_unless($user instanceof User, 401);

        $task = $this->findUserTask($user, $task);

        $projects = $user->projects()->orderBy('name')->get();

        $categories = $user->categories()->orderBy('name')->get();

        return view('pages.tasks.edit', compact(
            'task',
            'projects',
            'categories'
        ));
    }


    /**
     * Update an existing task.
     */
    public function update(Request $request, int $task): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user instanceof User, 401);

        $task = $this->findUserTask($user, $task);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],

            'project_id' => [
                'required',
                'integer',
                Rule::exists('projects', 'id')
                    ->where(fn ($query) => $query->where('user_id', $user->id)),
            ],

            'priority' => [
                'required',
                Rule::in(['low', 'medium', 'high']),
            ],

            'status' => [
                'required',
                Rule::in(['pending', 'in_progress', 'completed']),
            ],

            'categories' => ['nullable', 'array'],

            'categories.*' => [
                'integer',
                Rule::exists('categories', 'id')
                    ->where(fn ($query) => $query->where('user_id', $user->id)),
            ],
            'due_date' => [
                'nullable',
                'date',
            ],
        ]);

        DB::transaction(function () use ($task, $validated) {
            $task->update([
                'project_id' => $validated['project_id'],
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'priority' => $validated['priority'],
                'status' => $validated['status'],
                'due_date' => $validated['due_date'] ?? null,
            ]);

            $task->categories()->sync($validated['categories'] ?? []);
        });

        return redirect()
            ->route('projects.show', $task->project_id)
            ->with('success', 'تم تحديث المهمة بنجاح!');
    }
}
