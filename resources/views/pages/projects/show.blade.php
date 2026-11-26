
@extends('layouts.app')

@section('title', $project->name . ' | TASKFLOW')

@section('content')

@php
    $total = (int) $project->tasks_count;
    $completed = (int) $project->completed_tasks_count;

    $progress = $total > 0
        ? (int) round(($completed / $total) * 100)
        : 0;

    $pendingCount = $tasks->where('status', 'pending')->count();
    $progressCount = $tasks->where('status', 'in_progress')->count();

    $projectStatuses = [
        'active' => [
            'label' => 'نشط',
            'class' => 'bg-emerald-500/10 text-emerald-500',
            'icon' => 'fa-circle-play',
        ],
        'on_hold' => [
            'label' => 'متوقف مؤقتًا',
            'class' => 'bg-amber-500/10 text-amber-500',
            'icon' => 'fa-pause',
        ],
        'completed' => [
            'label' => 'مكتمل',
            'class' => 'bg-sky-500/10 text-sky-500',
            'icon' => 'fa-circle-check',
        ],
    ];

    $taskStatuses = [
        'pending' => [
            'label' => 'قيد الانتظار',
            'class' => 'bg-amber-500/10 text-amber-500',
            'icon' => 'fa-hourglass-half',
        ],
        'in_progress' => [
            'label' => 'قيد التنفيذ',
            'class' => 'bg-sky-500/10 text-sky-500',
            'icon' => 'fa-spinner',
        ],
        'completed' => [
            'label' => 'مكتملة',
            'class' => 'bg-emerald-500/10 text-emerald-500',
            'icon' => 'fa-circle-check',
        ],
    ];

    $priorities = [
        'high' => [
            'label' => 'عالية',
            'class' => 'bg-rose-500/10 text-rose-500',
        ],
        'medium' => [
            'label' => 'متوسطة',
            'class' => 'bg-amber-500/10 text-amber-500',
        ],
        'low' => [
            'label' => 'منخفضة',
            'class' => 'bg-sky-500/10 text-sky-500',
        ],
    ];

    $projectStatus = $projectStatuses[$project->status] ?? [
        'label' => $project->status,
        'class' => 'bg-app-bg text-app-muted',
        'icon' => 'fa-circle',
    ];
@endphp


<div class="mx-auto max-w-[1600px] space-y-7">

    {{-- ==========================================
         01. BREADCRUMB
    =========================================== --}}

    <div class="flex items-center gap-2 text-xs">

        <a href="{{ route('projects.index') }}"
           class="text-app-muted transition hover:text-brand">
            المشاريع
        </a>

        <i class="fa-solid fa-chevron-left text-[9px] text-app-muted"></i>

        <span class="max-w-[220px] truncate font-semibold text-brand">
            {{ $project->name }}
        </span>

    </div>


    {{-- ==========================================
         02. PROJECT HERO
    =========================================== --}}

    <section class="relative overflow-hidden rounded-[28px]
                    bg-[#24213D] p-6 text-white sm:p-8 lg:p-10">

        <div class="pointer-events-none absolute -left-24 -top-24
                    h-80 w-80 rounded-full bg-[#8173F2]/20 blur-3xl">
        </div>

        <div class="pointer-events-none absolute -bottom-40 right-1/3
                    h-80 w-80 rounded-full bg-[#6658E8]/15 blur-3xl">
        </div>

        <div class="relative">

            <div class="flex flex-wrap items-start justify-between gap-5">

                <div class="flex min-w-0 items-start gap-4">

                    <div class="flex h-14 w-14 shrink-0 items-center
                                justify-center rounded-2xl
                                border border-white/10 bg-white/10">

                        <i class="fa-solid fa-folder-open text-2xl text-[#C1B8FF]"></i>

                    </div>

                    <div class="min-w-0">

                        <div class="mb-3 flex flex-wrap items-center gap-2">

                            <span class="text-[10px] font-bold tracking-[2px]
                                         text-[#BEB5FF]">
                                PROJECT OVERVIEW
                            </span>

                            <span class="rounded-lg px-3 py-1 text-[10px]
                                         font-bold {{ $projectStatus['class'] }}">

                                <i class="fa-solid {{ $projectStatus['icon'] }} ml-1"></i>

                                {{ $projectStatus['label'] }}

                            </span>

                        </div>


                        <h1 class="break-words text-2xl font-black leading-relaxed
                                   sm:text-3xl lg:text-4xl">

                            {{ $project->name }}

                        </h1>


                        <p class="mt-3 max-w-2xl text-sm leading-7 text-white/60">

                            {{ $project->description ?: 'لا يوجد وصف مضاف لهذا المشروع.' }}

                        </p>

                    </div>

                </div>


                <div class="flex flex-wrap gap-3">

                    <a href="{{ route('tasks.create', ['project' => $project->id]) }}"
                             class="inline-flex items-center gap-2 rounded-xl
                             bg-white/10 px-5 py-3.5 text-xs font-bold
                            text-[#292543] hover:bg-white/20">

                        <i class="fa-solid fa-plus"></i>
                        إضافة مهمة

                    </a>

                    <a href="{{ route('projects.edit', $project->id) }}"
                    class="inline-flex items-center gap-2 rounded-xl
                            border border-white/20 bg-white/10
                            px-5 py-3.5 text-xs font-bold text-white
                            hover:bg-white/20">

                        <i class="fa-solid fa-pen-to-square"></i>
                        تعديل المشروع

                    </a>

                </div>

            </div>


            <div class="mt-9 grid grid-cols-1 gap-5 border-t
                        border-white/10 pt-7 sm:grid-cols-3">

                <div>

                    <p class="text-xs text-white/50">
                        تاريخ إنشاء المشروع
                    </p>

                    <p class="mt-2 text-sm font-bold">
                        <i class="fa-regular fa-calendar ml-1 text-[#B6ACFF]"></i>
                        {{ $project->created_at->format('Y/m/d') }}
                    </p>

                </div>


                <div>

                    <p class="text-xs text-white/50">
                        إجمالي المهام
                    </p>

                    <p class="mt-2 text-2xl font-black">
                        {{ $total }}
                    </p>

                </div>


                <div>

                    <div class="mb-3 flex items-center justify-between">

                        <p class="text-xs text-white/50">
                            إنجاز المشروع
                        </p>

                        <span class="text-lg font-black text-[#B6ACFF]">
                            {{ $progress }}%
                        </span>

                    </div>

                    <div class="h-2 overflow-hidden rounded-full bg-white/10">

                        <div class="h-full rounded-full bg-[#A99CF5]"
                             style="width: {{ $progress }}%">
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- ==========================================
         03. PROJECT STATISTICS
    =========================================== --}}

    <section class="grid grid-cols-2 gap-3 xl:grid-cols-4">


        <article class="surface-card p-5">

            <div class="icon-tile">
                <i class="fa-solid fa-layer-group text-lg"></i>
            </div>

            <p class="mt-5 text-xs text-app-muted">
                جميع المهام
            </p>

            <p class="mt-1 text-3xl font-black">
                {{ $total }}
            </p>

        </article>


        <article class="surface-card p-5">

            <div class="icon-tile bg-amber-500/10 text-amber-500">
                <i class="fa-solid fa-hourglass-half text-lg"></i>
            </div>

            <p class="mt-5 text-xs text-app-muted">
                قيد الانتظار
            </p>

            <p class="mt-1 text-3xl font-black">
                {{ $pendingCount }}
            </p>

        </article>


        <article class="surface-card p-5">

            <div class="icon-tile bg-sky-500/10 text-sky-500">
                <i class="fa-solid fa-spinner text-lg"></i>
            </div>

            <p class="mt-5 text-xs text-app-muted">
                قيد التنفيذ
            </p>

            <p class="mt-1 text-3xl font-black">
                {{ $progressCount }}
            </p>

        </article>


        <article class="surface-card p-5">

            <div class="icon-tile bg-emerald-500/10 text-emerald-500">
                <i class="fa-solid fa-circle-check text-lg"></i>
            </div>

            <p class="mt-5 text-xs text-app-muted">
                مكتملة
            </p>

            <p class="mt-1 text-3xl font-black">
                {{ $completed }}
            </p>

        </article>

    </section>


    {{-- ==========================================
         04. TASK WORKSPACE
    =========================================== --}}

    <section class="surface-card overflow-hidden">


        {{-- Toolbar --}}
        <div class="border-b border-app-border p-5 sm:p-6">

            <div class="flex flex-col justify-between gap-4 xl:flex-row xl:items-center">

                <div>

                    <p class="section-label">
                        PROJECT TASKS
                    </p>

                    <h2 class="mt-2 text-xl font-black">
                        مهام المشروع
                    </h2>

                    <p class="mt-1 text-xs text-app-muted">
                        جميع المهام المرتبطة بهذا المشروع.
                    </p>

                </div>


                <div class="flex flex-col gap-3 sm:flex-row">

                    <label class="relative sm:w-64">

                        <i class="fa-solid fa-magnifying-glass
                                  absolute right-4 top-1/2
                                  -translate-y-1/2 text-app-muted">
                        </i>

                        <input
                            id="taskSearch"
                            type="search"
                            placeholder="ابحث في مهام المشروع..."
                            class="h-11 w-full rounded-xl border
                                   border-app-border bg-app-bg
                                   pr-10 pl-3 text-xs outline-none
                                   focus:border-brand">

                    </label>


                    <select
                        id="taskPriorityFilter"
                        class="h-11 rounded-xl border border-app-border
                               bg-app-bg px-3 text-xs text-app-text outline-none
                               focus:border-brand">

                        <option value="all">كل الأولويات</option>
                        <option value="high">عالية</option>
                        <option value="medium">متوسطة</option>
                        <option value="low">منخفضة</option>

                    </select>

                </div>

            </div>


            <div class="mt-5 flex flex-wrap gap-2">

                <button type="button"
                        data-task-filter="all"
                        class="task-filter-button rounded-xl bg-brand
                               px-4 py-2.5 text-xs font-bold text-white">
                    الكل
                </button>

                <button type="button"
                        data-task-filter="pending"
                        class="task-filter-button rounded-xl border
                               border-app-border px-4 py-2.5
                               text-xs font-semibold text-app-muted">
                    قيد الانتظار
                </button>

                <button type="button"
                        data-task-filter="in_progress"
                        class="task-filter-button rounded-xl border
                               border-app-border px-4 py-2.5
                               text-xs font-semibold text-app-muted">
                    قيد التنفيذ
                </button>

                <button type="button"
                        data-task-filter="completed"
                        class="task-filter-button rounded-xl border
                               border-app-border px-4 py-2.5
                               text-xs font-semibold text-app-muted">
                    مكتملة
                </button>

            </div>

        </div>


        {{-- List --}}
        <div class="p-5 sm:p-6">

            <div class="mb-4 flex items-center justify-between">

                <p class="text-xs text-app-muted">

                    عدد المهام:

                    <span id="taskVisibleCount"
                          class="font-bold text-app-text">
                        {{ $total }}
                    </span>

                </p>

                <button id="clearTaskFilters"
                        type="button"
                        class="text-xs font-bold text-brand hover:underline">

                    إعادة ضبط الفلاتر

                </button>

            </div>


            <div id="taskList" class="space-y-3">

                @forelse($tasks as $task)

                    @php
                        $status = $taskStatuses[$task->status] ?? [
                            'label' => $task->status,
                            'class' => 'bg-app-bg text-app-muted',
                            'icon' => 'fa-circle',
                        ];

                        $priority = $priorities[$task->priority] ?? [
                            'label' => $task->priority,
                            'class' => 'bg-app-bg text-app-muted',
                        ];

                        $searchText = \Illuminate\Support\Str::lower(
                            $task->title . ' ' . ($task->description ?? '')
                        );
                    @endphp


                    <article
                        data-task-card
                        data-task-status="{{ $task->status }}"
                        data-task-priority="{{ $task->priority }}"
                        data-task-search="{{ $searchText }}"
                        class="interactive-card rounded-2xl
                               border border-app-border bg-app-surface p-4 sm:p-5">


                        <div class="flex flex-wrap items-start justify-between gap-4">

                            <div class="flex min-w-0 items-start gap-3">

                                <div class="icon-tile h-11 w-11 rounded-xl">

                                    <i class="fa-solid fa-list-check"></i>

                                </div>


                                <div class="min-w-0">

                                    <h3 class="break-words text-sm font-bold">
                                        {{ $task->title }}
                                    </h3>

                                    <p class="mt-2 text-xs leading-6 text-app-muted">

                                        {{ $task->description
                                            ? \Illuminate\Support\Str::limit($task->description, 140)
                                            : 'لا يوجد وصف لهذه المهمة.' }}

                                    </p>

                                </div>

                            </div>


                            <span class="shrink-0 rounded-lg px-3 py-1.5
                                         text-[10px] font-bold {{ $status['class'] }}">

                                <i class="fa-solid {{ $status['icon'] }} ml-1"></i>

                                {{ $status['label'] }}

                            </span>

                        </div>


                        <div class="mt-5 flex flex-wrap items-center
                                    justify-between gap-3 border-t
                                    border-app-border pt-4">

                            <div class="flex flex-wrap items-center gap-2">

                                <span class="rounded-lg px-3 py-1.5
                                             text-[10px] font-bold {{ $priority['class'] }}">

                                    <i class="fa-solid fa-flag ml-1"></i>

                                    {{ $priority['label'] }}

                                </span>


                                @foreach($task->categories as $category)

                                    <span class="rounded-lg border
                                                 border-app-border bg-app-bg
                                                 px-3 py-1.5 text-[10px]
                                                 text-app-muted">

                                        # {{ $category->name }}

                                    </span>

                                @endforeach

                            </div>


                            <span class="text-[10px] text-app-muted">

                                <i class="fa-regular fa-calendar ml-1"></i>

                                {{ $task->created_at->format('Y/m/d') }}

                            </span>

                        </div>

                    </article>


                @empty

                    <div class="rounded-2xl border border-dashed
                                border-app-border bg-app-bg/50
                                px-5 py-14 text-center">

                        <div class="icon-tile mx-auto h-16 w-16 rounded-2xl">

                            <i class="fa-solid fa-list-check text-2xl"></i>

                        </div>

                        <h3 class="mt-5 text-lg font-black">
                            مشروعك جاهز لأول مهمة!
                        </h3>

                        <p class="mt-2 text-sm leading-7 text-app-muted">
                            لم تضف أي مهام لهذا المشروع بعد.
                            ابدأ الآن وقسّم أهداف المشروع إلى خطوات واضحة.
                        </p>

                        <a href="{{ route('tasks.create', ['project' => $project->id]) }}"
                           class="mt-6 inline-flex items-center gap-2
                                  rounded-xl bg-brand px-5 py-3.5
                                  text-xs font-bold text-white
                                  brand-shadow transition hover:brightness-110">

                            <i class="fa-solid fa-plus"></i>

                            إضافة أول مهمة

                        </a>

                    </div>

                @endforelse

            </div>


            <div id="noFilteredTasks"
                 class="mt-5 hidden rounded-2xl border
                        border-dashed border-app-border
                        px-5 py-10 text-center">

                <i class="fa-solid fa-filter-circle-xmark
                          text-2xl text-app-muted"></i>

                <p class="mt-3 text-sm font-bold">
                    لا توجد مهام مطابقة
                </p>

                <p class="mt-1 text-xs text-app-muted">
                    غيّر البحث أو الفلاتر وحاول مجددًا.
                </p>

            </div>

        </div>

    </section>


    {{-- ==========================================
         05. FOOTER
    =========================================== --}}

    <div class="flex flex-wrap items-center justify-between gap-3
                border-t border-app-border py-5">

        <a href="{{ route('projects.index') }}"
           class="flex items-center gap-2 text-xs font-bold
                  text-app-muted transition hover:text-brand">

            <i class="fa-solid fa-arrow-right"></i>

            العودة إلى المشاريع

        </a>


        <span class="text-[10px] text-app-muted">
            TASKFLOW · PROJECT WORKSPACE
        </span>

    </div>

</div>

@endsection
