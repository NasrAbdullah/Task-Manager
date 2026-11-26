
@extends('layouts.app')

@section('title', 'لوحة التحكم | TASKFLOW')

@section('content')

@php
    $hour = now()->hour;

    $greeting = match (true) {
        $hour < 12 => 'صباح الخير',
        $hour < 18 => 'مساء الخير',
        default => 'مساء النور',
    };

    $taskStatuses = [
        'pending' => [
            'label' => 'قيد الانتظار',
            'class' => 'bg-amber-500/10 text-amber-500',
        ],
        'in_progress' => [
            'label' => 'قيد التنفيذ',
            'class' => 'bg-sky-500/10 text-sky-500',
        ],
        'completed' => [
            'label' => 'مكتملة',
            'class' => 'bg-emerald-500/10 text-emerald-500',
        ],
    ];
@endphp


<div class="mx-auto max-w-[1600px] space-y-7">


    {{-- ==========================================
         01. DASHBOARD HEADER
    =========================================== --}}

    <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">

        <div>

            <p class="section-label mb-3">
                YOUR PERSONAL WORKSPACE
            </p>

            <h1 class="text-2xl font-black tracking-tight sm:text-3xl">

                {{ $greeting }}،

                <span class="text-brand">
                    {{ $user->name }}
                </span>

                <span class="text-brand">.</span>

            </h1>

            <p class="mt-2 text-sm text-app-muted">
                إليك ملخص أعمالك ومهامك ومشاريعك حتى هذه اللحظة.
            </p>

        </div>


        <div class="flex items-center gap-2 rounded-xl
                    border border-app-border bg-app-surface
                    px-4 py-3 text-xs text-app-muted">

            <i class="fa-regular fa-calendar text-brand"></i>

            {{ now()->format('Y/m/d') }}

        </div>

    </section>


    {{-- ==========================================
         02. HERO
    =========================================== --}}

    <section class="relative overflow-hidden rounded-[28px]
                    bg-[#24213D] p-6 text-white sm:p-8 lg:p-10">

        <div class="pointer-events-none absolute -left-24 -top-28
                    h-80 w-80 rounded-full bg-[#8173F2]/20 blur-3xl">
        </div>

        <div class="pointer-events-none absolute -bottom-36 right-1/3
                    h-72 w-72 rounded-full bg-[#6658E8]/20 blur-3xl">
        </div>

        <div class="pointer-events-none absolute inset-0 opacity-[0.07]"
             style="background-image: radial-gradient(#FFFFFF 1px, transparent 1px);
                    background-size: 22px 22px;">
        </div>


        <div class="relative grid items-center gap-8 lg:grid-cols-[1fr_260px]">

            <div>

                <div class="mb-5 inline-flex items-center gap-2
                            rounded-full border border-white/15
                            bg-white/10 px-3 py-2">

                    <span class="h-2 w-2 rounded-full bg-[#A99CF5]"></span>

                    <span class="text-[10px] font-bold tracking-[1.5px]
                                 text-[#D8D2FF]">
                        YOUR PROGRESS OVERVIEW
                    </span>

                </div>


                <h2 class="max-w-2xl text-3xl font-black leading-[1.6]
                           tracking-tight sm:text-4xl">

                    كل خطوة تنجزها
                    <br class="hidden sm:block">

                    تقربك من
                    <span class="text-[#A99CF5]">هدفك.</span>

                </h2>


                <p class="mt-4 max-w-xl text-sm leading-7 text-white/65">
                    لديك {{ $totalTasks }} مهمة مسجلة عبر
                    {{ $totalProjects }} مشروع.
                    تابع تقدمك واستمر في تحويل خططك إلى نتائج.
                </p>


                <div class="mt-7 flex flex-wrap gap-3">

                    <a href="{{ route('tasks.index') }}"
                       class="inline-flex items-center gap-2 rounded-xl
                              bg-white/5 px-5 py-3.5 text-sm font-bold
                              text-[#292543] transition hover:bg-white/10">

                        <i class="fa-solid fa-list-check"></i>

                        استعراض المهام

                    </a>


                    <a href="{{ route('projects.create') }}"
                       class="inline-flex items-center gap-2 rounded-xl
                              border border-white/20 bg-white/5
                              px-5 py-3.5 text-sm font-semibold
                              text-white transition hover:bg-white/10">

                        <i class="fa-solid fa-plus"></i>

                        مشروع جديد

                    </a>

                </div>

            </div>


            {{-- Real progress circle --}}
            <div class="flex flex-col items-center justify-center
                        rounded-[24px] border border-white/10
                        bg-white/[0.07] p-6 backdrop-blur-sm">

                <p class="text-xs font-bold tracking-widest text-white/65">
                    OVERALL COMPLETION
                </p>


                <div class="my-6 flex h-40 w-40 items-center
                            justify-center rounded-full p-[10px]"
                     style="background: conic-gradient(#A99CF5 {{ $overallProgress * 3.6 }}deg, rgba(255,255,255,.13) 0deg);">

                    <div class="flex h-full w-full flex-col items-center
                                justify-center rounded-full bg-[#24213D]">

                        <span class="text-4xl font-black">
                            {{ $overallProgress }}<span class="text-xl text-[#A99CF5]">%</span>
                        </span>

                        <span class="mt-1 text-[10px] text-white/50">
                            TASK COMPLETION
                        </span>

                    </div>

                </div>


                <div class="flex w-full items-center justify-between gap-3
                            border-t border-white/10 pt-4">

                    <span class="text-xs text-white/55">
                        المهام المكتملة
                    </span>

                    <span class="text-sm font-black text-[#BEB5FF]">
                        {{ $completedTasks }} / {{ $totalTasks }}
                    </span>

                </div>

            </div>

        </div>

    </section>


    {{-- ==========================================
         03. REAL STATISTICS
    =========================================== --}}

    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">


        {{-- Total --}}
        <article class="surface-card interactive-card p-5">

            <div class="flex items-start justify-between">

                <div class="icon-tile">
                    <i class="fa-solid fa-layer-group text-lg"></i>
                </div>

                <span class="rounded-lg bg-brand-soft px-2.5 py-1
                             text-[10px] font-bold text-brand">
                    ALL TASKS
                </span>

            </div>

            <p class="mt-5 text-sm text-app-muted">
                إجمالي المهام
            </p>

            <p class="mt-1 text-3xl font-black">
                {{ $totalTasks }}
            </p>

            <p class="mt-2 text-[11px] text-app-muted">
                جميع المهام المسجلة في مشاريعك
            </p>

        </article>


        {{-- Completed --}}
        <article class="surface-card interactive-card p-5">

            <div class="flex items-start justify-between">

                <div class="icon-tile bg-emerald-500/10 text-emerald-500">
                    <i class="fa-solid fa-circle-check text-lg"></i>
                </div>

                <span class="rounded-lg bg-emerald-500/10 px-2.5 py-1
                             text-[10px] font-bold text-emerald-500">
                    COMPLETED
                </span>

            </div>

            <p class="mt-5 text-sm text-app-muted">
                المهام المكتملة
            </p>

            <p class="mt-1 text-3xl font-black">
                {{ $completedTasks }}
            </p>

            <p class="mt-2 text-[11px] text-app-muted">
                {{ $overallProgress }}% من إجمالي المهام
            </p>

        </article>


        {{-- In progress --}}
        <article class="surface-card interactive-card p-5">

            <div class="flex items-start justify-between">

                <div class="icon-tile bg-sky-500/10 text-sky-500">
                    <i class="fa-solid fa-spinner text-lg"></i>
                </div>

                <span class="rounded-lg bg-sky-500/10 px-2.5 py-1
                             text-[10px] font-bold text-sky-500">
                    IN PROGRESS
                </span>

            </div>

            <p class="mt-5 text-sm text-app-muted">
                قيد التنفيذ
            </p>

            <p class="mt-1 text-3xl font-black">
                {{ $inProgressTasks }}
            </p>

            <p class="mt-2 text-[11px] text-app-muted">
                مهام تعمل عليها حاليًا
            </p>

        </article>


        {{-- Overdue --}}
        <article class="surface-card interactive-card p-5">

            <div class="flex items-start justify-between">

                <div class="icon-tile bg-rose-500/10 text-rose-500">
                    <i class="fa-solid fa-clock text-lg"></i>
                </div>

                <span class="rounded-lg bg-rose-500/10 px-2.5 py-1
                             text-[10px] font-bold text-rose-500">
                    OVERDUE
                </span>

            </div>

            <p class="mt-5 text-sm text-app-muted">
                المهام المتأخرة
            </p>

            <p class="mt-1 text-3xl font-black">
                {{ $overdueTasks }}
            </p>

            <p class="mt-2 text-[11px] text-app-muted">
                مواعيد تسليم مضت ولم تكتمل
            </p>

        </article>


    </section>


    {{-- ==========================================
         04. WEEKLY TASK CREATION CHART
    =========================================== --}}

    <section class="grid grid-cols-1 gap-5 xl:grid-cols-3">


        <article class="surface-card p-5 sm:p-6 xl:col-span-2">

            <div class="flex flex-wrap items-start justify-between gap-3">

                <div>

                    <p class="section-label">
                        WEEKLY TASK ACTIVITY
                    </p>

                    <h2 class="mt-2 text-lg font-black">
                        نشاط إضافة المهام
                    </h2>

                    <p class="mt-1 text-xs text-app-muted">
                        عدد المهام التي أُنشئت خلال آخر سبعة أيام.
                    </p>

                </div>


                <span class="rounded-xl border border-app-border
                             bg-app-bg px-3 py-2 text-[10px]
                             font-semibold text-app-muted">

                    آخر 7 أيام

                </span>

            </div>


            <div class="mt-7">

                <div class="mb-5 flex items-end gap-3">

                    <h3 class="text-3xl font-black">
                        {{ array_sum(array_column($weeklyActivity, 'count')) }}
                    </h3>

                    <span class="pb-1 text-xs text-app-muted">
                        مهمة أُنشئت خلال الفترة
                    </span>

                </div>


                <div class="grid grid-cols-7 gap-2 sm:gap-4">

                    @foreach($weeklyActivity as $day)

                        @php
                            $barHeight = $maxWeeklyTasks > 0
                                ? max(7, (int) round(
                                    ($day['count'] / $maxWeeklyTasks) * 100
                                ))
                                : 7;

                            $isToday = $day['date'] === $today;
                        @endphp


                        <div class="flex flex-col items-center">

                            <div class="flex h-40 w-full items-end
                                        justify-center rounded-xl bg-app-bg
                                        p-1 sm:p-2">

                                <div class="flex w-full items-center
                                            justify-center rounded-lg
                                            transition-all duration-700
                                            {{ $isToday
                                                ? 'brand-gradient'
                                                : 'bg-brand/50' }}"
                                     style="height: {{ $barHeight }}%">

                                </div>

                            </div>


                            <p class="mt-3 text-[9px] font-semibold
                                      sm:text-[10px]
                                      {{ $isToday ? 'text-brand' : 'text-app-muted' }}">

                                {{ $day['label'] }}

                            </p>

                            <p class="mt-1 text-[10px] font-black">
                                {{ $day['count'] }}
                            </p>

                        </div>

                    @endforeach

                </div>

            </div>

        </article>


        {{-- Project summary --}}
        <article class="surface-card p-5 sm:p-6">

            <div class="flex items-start justify-between">

                <div>

                    <p class="section-label">
                        PROJECT PORTFOLIO
                    </p>

                    <h2 class="mt-2 text-lg font-black">
                        مشاريعك
                    </h2>

                </div>

                <a href="{{ route('projects.index') }}"
                   class="text-xs font-bold text-brand hover:underline">
                    عرض الكل
                </a>

            </div>


            <div class="mt-6 grid grid-cols-2 gap-3">

                <div class="rounded-xl bg-app-bg p-3">

                    <p class="text-[10px] text-app-muted">
                        إجمالي المشاريع
                    </p>

                    <p class="mt-2 text-2xl font-black">
                        {{ $totalProjects }}
                    </p>

                </div>


                <div class="rounded-xl bg-app-bg p-3">

                    <p class="text-[10px] text-app-muted">
                        المشاريع النشطة
                    </p>

                    <p class="mt-2 text-2xl font-black text-emerald-500">
                        {{ $activeProjects }}
                    </p>

                </div>

            </div>


            <div class="mt-6">

                <p class="mb-4 text-xs font-bold">
                    أحدث المشاريع
                </p>


                @forelse($projects as $project)

                    @php
                        $projectTotal = (int) $project->tasks_count;

                        $projectCompleted = (int) $project->completed_tasks_count;

                        $projectProgress = $projectTotal > 0
                            ? (int) round(
                                ($projectCompleted / $projectTotal) * 100
                            )
                            : 0;
                    @endphp


                    <a href="{{ route('projects.show', $project->id) }}"
                       class="mb-4 block rounded-xl border
                              border-app-border p-3 transition
                              hover:border-brand">

                        <div class="flex items-center justify-between gap-2">

                            <p class="truncate text-xs font-bold">
                                {{ $project->name }}
                            </p>

                            <span class="shrink-0 text-[10px] font-black text-brand">
                                {{ $projectProgress }}%
                            </span>

                        </div>


                        <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-app-bg">

                            <div class="h-full rounded-full bg-brand"
                                 style="width: {{ $projectProgress }}%">
                            </div>

                        </div>


                        <p class="mt-2 text-[9px] text-app-muted">
                            {{ $projectCompleted }} من {{ $projectTotal }} مهمة مكتملة
                        </p>

                    </a>


                @empty

                    <div class="rounded-xl border border-dashed
                                border-app-border p-5 text-center">

                        <i class="fa-regular fa-folder-open text-xl text-app-muted"></i>

                        <p class="mt-3 text-xs text-app-muted">
                            لا توجد مشاريع حتى الآن.
                        </p>

                        <a href="{{ route('projects.create') }}"
                           class="mt-3 inline-block text-xs font-bold text-brand">
                            إنشاء مشروع
                        </a>

                    </div>

                @endforelse

            </div>


            <div class="mt-4 flex items-center justify-between
                        border-t border-app-border pt-4">

                <span class="text-[10px] text-app-muted">
                    المشاريع المكتملة
                </span>

                <span class="text-sm font-black">
                    {{ $completedProjects }}
                </span>

            </div>

        </article>

    </section>


    {{-- ==========================================
         05. TODAY + UPCOMING TASKS
    =========================================== --}}

    <section class="grid grid-cols-1 gap-5 xl:grid-cols-2">


        {{-- Due today --}}
        <article class="surface-card overflow-hidden">

            <div class="flex items-center justify-between gap-3
                        border-b border-app-border p-5">

                <div>

                    <p class="section-label">
                        TODAY'S SCHEDULE
                    </p>

                    <h2 class="mt-2 text-lg font-black">
                        مهام اليوم
                    </h2>

                </div>


                <span class="rounded-xl bg-brand-soft px-3 py-2
                             text-xs font-bold text-brand">

                    {{ $dueTodayTasks->count() }} مهام

                </span>

            </div>


            <div class="p-5">

                @forelse($dueTodayTasks as $task)

                    @php
                        $status = $taskStatuses[$task->status] ?? [
                            'label' => $task->status,
                            'class' => 'bg-app-bg text-app-muted',
                        ];
                    @endphp


                    <a href="{{ route('tasks.edit', $task->id) }}"
                       class="flex items-center gap-3 border-b
                              border-app-border py-4 last:border-0
                              transition hover:bg-app-bg/60">


                        <div class="icon-tile h-10 w-10 rounded-xl">

                            <i class="fa-solid fa-list-check"></i>

                        </div>


                        <div class="min-w-0 flex-1">

                            <h3 class="truncate text-sm font-bold">
                                {{ $task->title }}
                            </h3>

                            <p class="mt-1 truncate text-[10px] text-app-muted">
                                {{ $task->project->name }}
                            </p>

                        </div>


                        <span class="shrink-0 rounded-lg px-2.5 py-1.5
                                     text-[9px] font-bold {{ $status['class'] }}">

                            {{ $status['label'] }}

                        </span>

                    </a>


                @empty

                    <div class="py-9 text-center">

                        <div class="icon-tile mx-auto h-14 w-14 rounded-2xl">

                            <i class="fa-regular fa-calendar-check text-xl"></i>

                        </div>

                        <p class="mt-4 text-sm font-bold">
                            لا توجد مهام بموعد اليوم
                        </p>

                        <p class="mt-2 text-xs text-app-muted">
                            لا يوجد موعد تسليم مسجل لهذا اليوم.
                        </p>

                    </div>

                @endforelse

            </div>


            <div class="border-t border-app-border p-4">

                <a href="{{ route('calendar.index') }}"
                   class="flex items-center justify-center gap-2
                          text-xs font-bold text-brand hover:underline">

                    فتح التقويم

                    <i class="fa-solid fa-arrow-left"></i>

                </a>

            </div>

        </article>


        {{-- Upcoming --}}
        <article class="surface-card overflow-hidden">

            <div class="flex items-center justify-between gap-3
                        border-b border-app-border p-5">

                <div>

                    <p class="section-label">
                        UPCOMING DEADLINES
                    </p>

                    <h2 class="mt-2 text-lg font-black">
                        المواعيد القادمة
                    </h2>

                </div>


                <span class="rounded-xl bg-sky-500/10 px-3 py-2
                             text-xs font-bold text-sky-500">

                    7 أيام

                </span>

            </div>


            <div class="p-5">

                @forelse($upcomingTasks as $task)

                    <a href="{{ route('tasks.edit', $task->id) }}"
                       class="flex items-center gap-3 border-b
                              border-app-border py-4 last:border-0
                              transition hover:bg-app-bg/60">


                        <div class="flex h-11 w-11 shrink-0 flex-col
                                    items-center justify-center rounded-xl
                                    bg-brand-soft text-brand">

                            <span class="text-lg font-black leading-none">
                                {{ $task->due_date->format('d') }}
                            </span>

                            <span class="mt-1 text-[8px] font-bold">
                                {{ $task->due_date->format('m/Y') }}
                            </span>

                        </div>


                        <div class="min-w-0 flex-1">

                            <h3 class="truncate text-sm font-bold">
                                {{ $task->title }}
                            </h3>

                            <p class="mt-1 truncate text-[10px] text-app-muted">
                                {{ $task->project->name }}
                            </p>

                        </div>


                        <i class="fa-solid fa-arrow-left text-xs text-app-muted"></i>

                    </a>


                @empty

                    <div class="py-9 text-center">

                        <div class="icon-tile mx-auto h-14 w-14 rounded-2xl">

                            <i class="fa-regular fa-calendar text-xl"></i>

                        </div>

                        <p class="mt-4 text-sm font-bold">
                            لا توجد مواعيد قادمة
                        </p>

                        <p class="mt-2 text-xs text-app-muted">
                            لا توجد مهام غير مكتملة بمواعيد خلال الأيام السبعة القادمة.
                        </p>

                    </div>

                @endforelse

            </div>


            <div class="border-t border-app-border p-4">

                <a href="{{ route('tasks.index') }}"
                   class="flex items-center justify-center gap-2
                          text-xs font-bold text-brand hover:underline">

                    جميع المهام

                    <i class="fa-solid fa-arrow-left"></i>

                </a>

            </div>

        </article>

    </section>


    {{-- ==========================================
         06. RECENTLY UPDATED TASKS
    =========================================== --}}

    <section class="surface-card overflow-hidden">


        <div class="flex items-center justify-between gap-3
                    border-b border-app-border p-5 sm:p-6">

            <div>

                <p class="section-label">
                    RECENTLY UPDATED
                </p>

                <h2 class="mt-2 text-lg font-black">
                    آخر المهام التي تم تحديثها
                </h2>

                <p class="mt-1 text-xs text-app-muted">
                    أحدث المهام التي تم إنشاؤها أو تعديلها.
                </p>

            </div>


            <a href="{{ route('tasks.index') }}"
               class="text-xs font-bold text-brand hover:underline">
                عرض الكل
            </a>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full min-w-[600px] text-right">

                <thead class="bg-app-bg/60">

                    <tr class="text-[10px] font-bold text-app-muted">

                        <th class="px-5 py-4">المهمة</th>

                        <th class="px-5 py-4">المشروع</th>

                        <th class="px-5 py-4">الحالة</th>

                        <th class="px-5 py-4">موعد التسليم</th>

                        <th class="px-5 py-4">آخر تحديث</th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($recentTasks as $task)

                        @php
                            $status = $taskStatuses[$task->status] ?? [
                                'label' => $task->status,
                                'class' => 'bg-app-bg text-app-muted',
                            ];
                        @endphp


                        <tr class="border-t border-app-border
                                   text-xs transition hover:bg-app-bg/50">


                            <td class="px-5 py-4">

                                <a href="{{ route('tasks.edit', $task->id) }}"
                                   class="font-bold hover:text-brand">

                                    {{ $task->title }}

                                </a>

                            </td>


                            <td class="px-5 py-4 text-app-muted">
                                {{ $task->project->name }}
                            </td>


                            <td class="px-5 py-4">

                                <span class="rounded-lg px-2.5 py-1.5
                                             text-[10px] font-bold {{ $status['class'] }}">

                                    {{ $status['label'] }}

                                </span>

                            </td>


                            <td class="px-5 py-4 text-app-muted">

                                @if($task->due_date)

                                    {{ $task->due_date->format('Y/m/d') }}

                                @else

                                    بدون موعد

                                @endif

                            </td>


                            <td class="px-5 py-4 text-app-muted">

                                {{ $task->updated_at->format('Y/m/d H:i') }}

                            </td>


                        </tr>


                    @empty

                        <tr>

                            <td colspan="5" class="px-5 py-12 text-center">

                                <i class="fa-regular fa-clipboard text-2xl
                                          text-app-muted"></i>

                                <p class="mt-3 text-sm font-bold">
                                    لا توجد مهام بعد
                                </p>

                                <p class="mt-2 text-xs text-app-muted">
                                    أنشئ مشروعك الأول ثم أضف إليه المهام.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>


    {{-- ==========================================
         07. FOOTER
    =========================================== --}}

    <footer class="flex flex-col items-center justify-between
                   gap-2 border-t border-app-border py-5
                   text-center text-[11px] text-app-muted sm:flex-row">

        <p>
            TASKFLOW — مساحة عملك، بطريقتك.
        </p>

        <p>
            YOUR WORK. YOUR PROGRESS. YOUR FLOW.
        </p>

    </footer>

</div>

@endsection
