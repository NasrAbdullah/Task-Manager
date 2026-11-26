<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class CalendarController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        abort_unless($user instanceof User, 401);

        $validated = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
        ]);

        // Choose the requested month or the current month.
        $month = isset($validated['month'])
            ? Carbon::createFromFormat('!Y-m', $validated['month'])
            : now()->startOfMonth();

        $month->startOfMonth();

        $startDate = $month->toDateString();
        $endDate = $month->copy()->endOfMonth()->toDateString();

        // Only tasks belonging to the authenticated user's projects.
        $tasks = Task::query()
            ->whereNotNull('due_date')
            ->whereBetween('due_date', [$startDate, $endDate])
            ->whereHas('project', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->with('project')
            ->orderBy('due_date')
            ->orderBy('priority')
            ->get();

        // Group tasks by their due date.
        $tasksByDate = $tasks->groupBy(
            fn (Task $task) => $task->due_date->format('Y-m-d')
        );

        // Calendar starts on Saturday.
        $leadingDays = ((int) $month->dayOfWeek + 1) % 7;

        $calendarCells = array_fill(0, $leadingDays, null);

        for ($day = 1; $day <= $month->daysInMonth; $day++) {
            $calendarCells[] = $month->copy()->day($day);
        }

        // Complete the last calendar row.
        $remainingCells = count($calendarCells) % 7;

        if ($remainingCells !== 0) {
            $calendarCells = array_merge(
                $calendarCells,
                array_fill(0, 7 - $remainingCells, null)
            );
        }

        $monthNames = [
            1 => 'يناير',
            2 => 'فبراير',
            3 => 'مارس',
            4 => 'أبريل',
            5 => 'مايو',
            6 => 'يونيو',
            7 => 'يوليو',
            8 => 'أغسطس',
            9 => 'سبتمبر',
            10 => 'أكتوبر',
            11 => 'نوفمبر',
            12 => 'ديسمبر',
        ];

        $monthLabel = $monthNames[(int) $month->format('n')]
            . ' ' . $month->format('Y');

        $today = now()->toDateString();

        $overdueCount = $tasks->filter(
            fn (Task $task) =>
                $task->due_date->toDateString() < $today
                && $task->status !== 'completed'
        )->count();

        $completedCount = $tasks->where('status', 'completed')->count();

        $todayTasks = $tasks->filter(
            fn (Task $task) => $task->due_date->toDateString() === $today
        );

        $previousMonth = $month->copy()->subMonth()->format('Y-m');
        $nextMonth = $month->copy()->addMonth()->format('Y-m');

        return view('pages.calendar.index', compact(
            'month',
            'monthLabel',
            'calendarCells',
            'tasks',
            'tasksByDate',
            'overdueCount',
            'completedCount',
            'todayTasks',
            'previousMonth',
            'nextMonth',
            'today'
        ));
    }
}
