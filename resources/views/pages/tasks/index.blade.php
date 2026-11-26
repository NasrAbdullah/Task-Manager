
@extends('layouts.app')

@section('title', 'إدارة المهام | TASKFLOW')
@if(session('success'))
    <div class="flex items-center gap-3 rounded-xl
                border border-emerald-500/20 bg-emerald-500/10
                p-4 text-sm text-emerald-500">

        <i class="fa-solid fa-circle-check"></i>
        {{ session('success') }}

    </div>
@endif
@section('content')

@php
    $totalTasks = $tasks->count();

    $completedCount = $tasks->where('status', 'completed')->count();

    $progressCount = $tasks->where('status', 'in_progress')->count();

    $pendingCount = $tasks->where('status', 'pending')->count();

    $statusOptions = [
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

    $priorityOptions = [
        'high' => [
            'label' => 'عالية',
            'class' => 'text-rose-500 bg-rose-500/10',
        ],
        'medium' => [
            'label' => 'متوسطة',
            'class' => 'text-amber-500 bg-amber-500/10',
        ],
        'low' => [
            'label' => 'منخفضة',
            'class' => 'text-sky-500 bg-sky-500/10',
        ],
    ];
@endphp


<div class="mx-auto max-w-[1600px] space-y-7">

    {{-- Page heading --}}
    <section class="flex flex-col justify-between gap-5 lg:flex-row lg:items-end">

        <div>
            <div class="mb-3 flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-brand"></span>
                <p class="section-label">TASK MANAGEMENT</p>
            </div>

            <h1 class="text-3xl font-black tracking-tight">
                إدارة المهام
                <span class="text-brand">.</span>
            </h1>

            <p class="mt-2 max-w-xl text-sm leading-7 text-app-muted">
                خطط بذكاء، رتّب أولوياتك، وتابع كل خطوة حتى إتمامها.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">

            <div class="rounded-xl border border-app-border bg-app-surface px-4 py-3">
                <p class="text-[10px] font-semibold text-app-muted">إجمالي المهام</p>
                <p class="mt-1 text-lg font-black">{{ $totalTasks }}</p>
            </div>

           <a href="{{ route('tasks.create') }}"
                class="inline-flex items-center gap-2 rounded-xl
                        bg-brand px-5 py-3.5 text-sm font-bold
                        text-white brand-shadow transition hover:brightness-110">

                    <i class="fa-solid fa-plus"></i>
                    مهمة جديدة

            </a>

        </div>

    </section>


    {{-- Summary --}}
    <section class="grid grid-cols-2 gap-3 xl:grid-cols-4">

        <div class="surface-card p-4 sm:p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs text-app-muted">كل المهام</span>
                <span class="icon-tile h-10 w-10 rounded-xl">
                    <i class="fa-solid fa-layer-group"></i>
                </span>
            </div>
            <p class="mt-4 text-2xl font-black">{{ $totalTasks }}</p>
            <p class="mt-1 text-[11px] text-app-muted">جميع مهامك المسجلة</p>
        </div>

        <div class="surface-card p-4 sm:p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs text-app-muted">قيد التنفيذ</span>
                <span class="icon-tile h-10 w-10 rounded-xl bg-sky-500/10 text-sky-500">
                    <i class="fa-solid fa-spinner"></i>
                </span>
            </div>
            <p class="mt-4 text-2xl font-black">{{ $progressCount }}</p>
            <p class="mt-1 text-[11px] text-app-muted">مهام تعمل عليها الآن</p>
        </div>

        <div class="surface-card p-4 sm:p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs text-app-muted">قيد الانتظار</span>
                <span class="icon-tile h-10 w-10 rounded-xl bg-amber-500/10 text-amber-500">
                    <i class="fa-solid fa-hourglass-half"></i>
                </span>
            </div>
            <p class="mt-4 text-2xl font-black">{{ $pendingCount }}</p>
            <p class="mt-1 text-[11px] text-app-muted">بانتظار البدء</p>
        </div>

        <div class="surface-card p-4 sm:p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs text-app-muted">مكتملة</span>
                <span class="icon-tile h-10 w-10 rounded-xl bg-emerald-500/10 text-emerald-500">
                    <i class="fa-solid fa-circle-check"></i>
                </span>
            </div>
            <p class="mt-4 text-2xl font-black">{{ $completedCount }}</p>
            <p class="mt-1 text-[11px] text-app-muted">تم إنجازها بنجاح</p>
        </div>

    </section>


    {{-- Main task workspace --}}
    <section class="surface-card overflow-hidden">

        {{-- Toolbar --}}
        <div class="border-b border-app-border p-5 sm:p-6">

            <div class="flex flex-col justify-between gap-4 xl:flex-row xl:items-center">

                <div>
                    <p class="section-label">YOUR WORK QUEUE</p>
                    <h2 class="mt-2 text-lg font-black">كل المهام</h2>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row">

                    {{-- Search --}}
                    <label class="relative min-w-0 sm:w-72">

                        <i class="fa-solid fa-magnifying-glass
                                  absolute right-4 top-1/2 -translate-y-1/2
                                  text-sm text-app-muted"></i>

                        <input
                            id="taskSearch"
                            type="search"
                            placeholder="ابحث عن مهمة أو مشروع..."
                            class="h-11 w-full rounded-xl border border-app-border
                                   bg-app-bg pr-11 pl-4 text-sm outline-none
                                   transition placeholder:text-app-muted
                                   focus:border-brand focus:ring-4 focus:ring-brand/10">

                    </label>


                    {{-- Priority filter --}}
                    <select
                        id="taskPriorityFilter"
                        class="h-11 rounded-xl border border-app-border
                               bg-app-bg px-4 text-sm text-app-text
                               outline-none focus:border-brand">

                        <option value="all">كل الأولويات</option>
                        <option value="high">أولوية عالية</option>
                        <option value="medium">أولوية متوسطة</option>
                        <option value="low">أولوية منخفضة</option>

                    </select>

                </div>

            </div>


            {{-- Status filters --}}
            <div class="mt-6 flex flex-wrap items-center gap-2">

                <button type="button" data-task-filter="all"
                        class="task-filter-button rounded-xl bg-brand px-4 py-2.5
                               text-xs font-bold text-white">
                    الكل
                    <span class="mr-1 opacity-70">{{ $totalTasks }}</span>
                </button>

                <button type="button" data-task-filter="pending"
                        class="task-filter-button rounded-xl border border-app-border
                               px-4 py-2.5 text-xs font-semibold text-app-muted
                               transition hover:border-brand hover:text-brand">
                    قيد الانتظار
                    <span class="mr-1">{{ $pendingCount }}</span>
                </button>

                <button type="button" data-task-filter="in_progress"
                        class="task-filter-button rounded-xl border border-app-border
                               px-4 py-2.5 text-xs font-semibold text-app-muted
                               transition hover:border-brand hover:text-brand">
                    قيد التنفيذ
                    <span class="mr-1">{{ $progressCount }}</span>
                </button>

                <button type="button" data-task-filter="completed"
                        class="task-filter-button rounded-xl border border-app-border
                               px-4 py-2.5 text-xs font-semibold text-app-muted
                               transition hover:border-brand hover:text-brand">
                    مكتملة
                    <span class="mr-1">{{ $completedCount }}</span>
                </button>

            </div>

        </div>


        {{-- Task list --}}
        <div class="p-5 sm:p-6">

            <div class="mb-4 flex items-center justify-between gap-3">

                <p class="text-xs text-app-muted">
                    عرض
                    <span id="taskVisibleCount" class="font-bold text-app-text">
                        {{ $totalTasks }}
                    </span>
                    مهمة
                </p>

                <button id="clearTaskFilters" type="button"
                        class="text-xs font-semibold text-brand hover:underline">
                    مسح عوامل التصفية
                </button>

            </div>


            <div id="taskList" class="grid grid-cols-1 gap-3 2xl:grid-cols-2">

                @forelse($tasks as $task)

                    @php
                        $status = $statusOptions[$task->status] ?? [
                            'label' => str_replace('_', ' ', $task->status),
                            'class' => 'bg-app-bg text-app-muted',
                            'icon' => 'fa-circle',
                        ];

                        $priority = $priorityOptions[$task->priority] ?? [
                            'label' => $task->priority,
                            'class' => 'bg-app-bg text-app-muted',
                        ];

                        $searchText = $task->title . ' ' .
                            ($task->description ?? '') . ' ' .
                            ($task->project?->name ?? '');
                    @endphp

                    <article
                        data-task-card
                        data-task-status="{{ $task->status }}"
                        data-task-priority="{{ $task->priority }}"
                        data-task-search="{{ \Illuminate\Support\Str::lower($searchText) }}"
                        class="interactive-card rounded-2xl border border-app-border
                               bg-app-surface p-4 sm:p-5">

                        <div class="flex items-start gap-3">

                            <div class="icon-tile h-11 w-11 rounded-xl">
                                <i class="fa-solid fa-list-check"></i>
                            </div>

                            <div class="min-w-0 flex-1">

                                <div class="flex flex-wrap items-center gap-2">

                                    <h3 class="text-sm font-bold">
                                        {{ $task->title }}
                                    </h3>

                                    <span class="rounded-lg px-2.5 py-1
                                                 text-[10px] font-bold {{ $status['class'] }}">
                                        <i class="fa-solid {{ $status['icon'] }} ml-1"></i>
                                        {{ $status['label'] }}
                                    </span>

                                </div>

                                <p class="mt-2 text-xs leading-6 text-app-muted">
                                    {{ $task->description
                                        ? \Illuminate\Support\Str::limit($task->description, 130)
                                        : 'لا يوجد وصف لهذه المهمة.' }}
                                </p>

                            </div>

                        </div>


                        <div class="mt-5 flex flex-wrap items-center justify-between gap-3">

                            <div class="flex flex-wrap items-center gap-2">

                                <span class="rounded-lg px-2.5 py-1.5
                                             text-[10px] font-bold {{ $priority['class'] }}">
                                    <i class="fa-solid fa-flag ml-1"></i>
                                    {{ $priority['label'] }}
                                </span>

                                @if($task->project)
                                    <span class="flex items-center gap-1.5 text-[10px] text-app-muted">
                                        <i class="fa-regular fa-folder-open"></i>
                                        {{ $task->project->name }}
                                    </span>
                                @endif

                            </div>

                            <span class="text-[10px] text-app-muted">
                                <i class="fa-regular fa-clock ml-1"></i>
                                {{ $task->created_at?->format('Y/m/d') }}
                            </span>
                            <a href="{{ route('tasks.edit', $task->id) }}"
                                    class="inline-flex items-center gap-2 rounded-lg
                                    border border-app-border px-3 py-2
                                    text-[10px] font-bold text-app-muted
                                    transition hover:border-brand hover:text-brand">

                                <i class="fa-solid fa-pen-to-square"></i>
                                تعديل المهمة

                            </a>

                        </div>


                        @if($task->categories->isNotEmpty())
                            <div class="mt-4 flex flex-wrap gap-2 border-t border-app-border pt-3">

                                @foreach($task->categories as $category)
                                    <span class="rounded-lg border border-app-border
                                                 bg-app-bg px-2.5 py-1 text-[10px]
                                                 text-app-muted">
                                        # {{ $category->name }}
                                    </span>
                                @endforeach

                            </div>
                        @endif

                    </article>

                @empty

                    <div class="col-span-full rounded-2xl border border-dashed
                                border-app-border bg-app-bg/60 px-5 py-14 text-center">

                        <div class="icon-tile mx-auto h-16 w-16 rounded-2xl">
                            <i class="fa-solid fa-clipboard-list text-2xl"></i>
                        </div>

                        <h3 class="mt-5 text-lg font-black">
                            مساحة مهامك تنتظرك
                        </h3>

                        <p class="mx-auto mt-2 max-w-md text-sm leading-7 text-app-muted">
                            لا توجد مهام لعرضها حاليًا. عندما تضيف مهامك إلى مشاريعك
                            ستظهر هنا مع حالتها وأولويتها وتصنيفاتها.
                        </p>

                        <p class="mt-5 text-xs font-semibold text-brand">
                            خطوتك القادمة تبدأ بمهمة واحدة.
                        </p>

                    </div>

                @endforelse

            </div>


            <div id="noFilteredTasks"
                 class="mt-4 hidden rounded-2xl border border-dashed
                        border-app-border px-5 py-10 text-center">

                <i class="fa-solid fa-filter-circle-xmark text-2xl text-app-muted"></i>

                <p class="mt-3 text-sm font-bold">
                    لم نعثر على مهام مطابقة
                </p>

                <p class="mt-1 text-xs text-app-muted">
                    جرّب تغيير البحث أو عوامل التصفية.
                </p>

            </div>

        </div>

    </section>

</div>

@endsection
