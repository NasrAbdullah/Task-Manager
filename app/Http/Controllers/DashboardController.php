<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        abort_unless($user instanceof User, 401);

        $today = now()->toDateString();

        $nextWeek = now()->addDays(7)->toDateString();

        /*
        |--------------------------------------------------------------------------
        | Base task query
        |--------------------------------------------------------------------------
        | Only tasks belonging to the authenticated user's projects.
        */

        $taskQuery = Task::query()
            ->whereHas('project', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            });


        /*
        |--------------------------------------------------------------------------
        | Task statistics
        |--------------------------------------------------------------------------
        */

        $statistics = (clone $taskQuery)
            ->selectRaw('COUNT(*) as total_tasks')
            ->selectRaw(
                'SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as completed_tasks',
                ['completed']
            )
            ->selectRaw(
                'SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as in_progress_tasks',
                ['in_progress']
            )
            ->selectRaw(
                'SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as pending_tasks',
                ['pending']
            )
            ->first();

        $totalTasks = (int) ($statistics->total_tasks ?? 0);
        $completedTasks = (int) ($statistics->completed_tasks ?? 0);
        $inProgressTasks = (int) ($statistics->in_progress_tasks ?? 0);
        $pendingTasks = (int) ($statistics->pending_tasks ?? 0);

        $overdueTasks = (clone $taskQuery)
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', $today)
            ->where('status', '!=', 'completed')
            ->count();

        $overallProgress = $totalTasks > 0
            ? (int) round(($completedTasks / $totalTasks) * 100)
            : 0;


        /*
        |--------------------------------------------------------------------------
        | Project statistics
        |--------------------------------------------------------------------------
        */

        $totalProjects = $user->projects()->count();

        $activeProjects = $user->projects()
            ->where('status', 'active')
            ->count();

        $completedProjects = $user->projects()
            ->where('status', 'completed')
            ->count();

        $projects = $user->projects()
            ->withCount('tasks')
            ->withCount([
                'tasks as completed_tasks_count' => function ($query) {
                    $query->where('status', 'completed');
                },
            ])
            ->latest()
            ->take(4)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Tasks due today
        |--------------------------------------------------------------------------
        */

        $dueTodayTasks = (clone $taskQuery)
            ->whereDate('due_date', $today)
            ->with('project')
            ->orderByRaw("
                CASE priority
                    WHEN 'high' THEN 1
                    WHEN 'medium' THEN 2
                    WHEN 'low' THEN 3
                    ELSE 4
                END
            ")
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Upcoming tasks (next seven days)
        |--------------------------------------------------------------------------
        */

        $upcomingTasks = (clone $taskQuery)
            ->whereNotNull('due_date')
            ->whereDate('due_date', '>', $today)
            ->whereDate('due_date', '<=', $nextWeek)
            ->where('status', '!=', 'completed')
            ->with('project')
            ->orderBy('due_date')
            ->take(5)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Recently updated tasks
        |--------------------------------------------------------------------------
        | This is not an activity log. It shows the latest updated tasks.
        */

        $recentTasks = (clone $taskQuery)
            ->with('project')
            ->orderByDesc('updated_at')
            ->take(5)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Weekly task creation chart
        |--------------------------------------------------------------------------
        | Counts tasks by creation date, not completed tasks.
        */

        $chartStart = now()->subDays(6)->startOfDay();

        $weeklyCounts = (clone $taskQuery)
            ->where('created_at', '>=', $chartStart)
            ->selectRaw('DATE(created_at) as task_day, COUNT(*) as total')
            ->groupBy('task_day')
            ->pluck('total', 'task_day');

        $weekdayNames = [
            0 => 'الأحد',
            1 => 'الإثنين',
            2 => 'الثلاثاء',
            3 => 'الأربعاء',
            4 => 'الخميس',
            5 => 'الجمعة',
            6 => 'السبت',
        ];

        $weeklyActivity = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->startOfDay()->subDays($i);

            $dateKey = $date->toDateString();

            $weeklyActivity[] = [
                'label' => $weekdayNames[$date->dayOfWeek],
                'date' => $dateKey,
                'count' => (int) ($weeklyCounts[$dateKey] ?? 0),
            ];
        }

        $maxWeeklyTasks = max(
            array_column($weeklyActivity, 'count') ?: [0]
        );


        return view('pages.dashboard', compact(
            'user',
            'today',
            'totalTasks',
            'completedTasks',
            'inProgressTasks',
            'pendingTasks',
            'overdueTasks',
            'overallProgress',
            'totalProjects',
            'activeProjects',
            'completedProjects',
            'projects',
            'dueTodayTasks',
            'upcomingTasks',
            'recentTasks',
            'weeklyActivity',
            'maxWeeklyTasks'
        ));
    }
}
