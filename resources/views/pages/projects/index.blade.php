
@extends('layouts.app')

@section('title', 'المشاريع | TASKFLOW')

@section('content')

@php
    $totalProjects = $projects->count();

    $activeCount = $projects->where('status', 'active')->count();

    $pausedCount = $projects->where('status', 'on_hold')->count();

    $completedCount = $projects->where('status', 'completed')->count();

    $totalTasks = $projects->sum('tasks_count');

    $totalCompletedTasks = $projects->sum('completed_tasks_count');

    $overallProgress = $totalTasks > 0
        ? round(($totalCompletedTasks / $totalTasks) * 100)
        : 0;

    $statusOptions = [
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
@endphp


<div class="mx-auto max-w-[1600px] space-y-7">


    {{-- ==========================================
         01. PAGE HEADER
    =========================================== --}}

    <section class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">

        <div>

            <div class="mb-3 flex items-center gap-2">

                <span class="h-2 w-2 rounded-full bg-brand"></span>

                <p class="section-label">
                    PROJECT MANAGEMENT
                </p>

            </div>

            <h1 class="text-3xl font-black tracking-tight">
                مساحة مشاريعك
                <span class="text-brand">.</span>
            </h1>

            <p class="mt-2 max-w-xl text-sm leading-7 text-app-muted">
                اجمع أفكارك في مشاريع واضحة، وتابع تفاصيلها وتقدمها
                من مكان واحد.
            </p>

        </div>


        <a href="{{ route('projects.create') }}"
           class="inline-flex items-center justify-center gap-2
                  rounded-xl bg-brand px-5 py-3.5
                  text-sm font-bold text-white brand-shadow
                  transition hover:brightness-110">

            <i class="fa-solid fa-plus"></i>

            مشروع جديد

        </a>

    </section>


    {{-- ==========================================
         02. SUCCESS MESSAGE
    =========================================== --}}

    @if(session('success'))

        <div class="flex items-center gap-3 rounded-2xl
                    border border-emerald-500/20 bg-emerald-500/10 p-4
                    text-sm text-emerald-500">

            <i class="fa-solid fa-circle-check text-lg"></i>

            {{ session('success') }}

        </div>

    @endif


    {{-- ==========================================
         03. PROJECT OVERVIEW
    =========================================== --}}

    <section class="relative overflow-hidden rounded-[26px]
                    bg-[#24213D] p-6 text-white sm:p-8">

        <div class="pointer-events-none absolute -left-20 -top-28
                    h-72 w-72 rounded-full bg-[#8173F2]/20 blur-3xl">
        </div>

        <div class="pointer-events-none absolute -bottom-40 right-1/3
                    h-80 w-80 rounded-full bg-[#6658E8]/15 blur-3xl">
        </div>

        <div class="relative grid items-center gap-8 lg:grid-cols-2">

            <div>

                <span class="text-[10px] font-bold tracking-[2px]
                             text-[#BEB5FF]">
                    YOUR PROJECT SPACE
                </span>

                <h2 class="mt-4 text-2xl font-black leading-relaxed sm:text-3xl">
                    حوّل رؤيتك إلى
                    <span class="text-[#A99CF5]">مشاريع.</span>
                </h2>

                <p class="mt-3 max-w-lg text-sm leading-7 text-white/60">
                    كل مشروع هو مساحة لتنظيم المهام وتتبع العمل
                    وقياس النتائج. ابدأ بمشروعك التالي وامنحه مكانه هنا.
                </p>

                <a href="{{ route('projects.create') }}"
                   class="mt-6 inline-flex items-center gap-2
                          rounded-xl bg-white px-5 py-3
                          text-xs font-bold text-[#292543]
                          transition hover:bg-[#EDEBFF]">

                    <i class="fa-solid fa-plus"></i>

                    أنشئ مشروعك الأول أو التالي

                </a>

            </div>


            {{-- Overall stats --}}
            <div class="grid grid-cols-2 gap-3">

                <div class="rounded-2xl border border-white/10
                            bg-white/[0.07] p-5">

                    <div class="flex items-center justify-between">

                        <p class="text-xs text-white/60">
                            جميع المشاريع
                        </p>

                        <i class="fa-solid fa-folder text-[#B6ACFF]"></i>

                    </div>

                    <p class="mt-5 text-3xl font-black">
                        {{ $totalProjects }}
                    </p>

                </div>


                <div class="rounded-2xl border border-white/10
                            bg-white/[0.07] p-5">

                    <div class="flex items-center justify-between">

                        <p class="text-xs text-white/60">
                            المشاريع النشطة
                        </p>

                        <i class="fa-solid fa-bolt text-[#B6ACFF]"></i>

                    </div>

                    <p class="mt-5 text-3xl font-black">
                        {{ $activeCount }}
                    </p>

                </div>


                <div class="rounded-2xl border border-white/10
                            bg-white/[0.07] p-5">

                    <div class="flex items-center justify-between">

                        <p class="text-xs text-white/60">
                            إجمالي المهام
                        </p>

                        <i class="fa-solid fa-list-check text-[#B6ACFF]"></i>

                    </div>

                    <p class="mt-5 text-3xl font-black">
                        {{ $totalTasks }}
                    </p>

                </div>


                <div class="rounded-2xl border border-white/10
                            bg-white/[0.07] p-5">

                    <div class="flex items-center justify-between">

                        <p class="text-xs text-white/60">
                            معدل الإنجاز
                        </p>

                        <i class="fa-solid fa-chart-line text-[#B6ACFF]"></i>

                    </div>

                    <p class="mt-5 text-3xl font-black">
                        {{ $overallProgress }}%
                    </p>

                </div>

            </div>

        </div>

    </section>


    {{-- ==========================================
         04. STATUS SUMMARY
    =========================================== --}}

    <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">


        <div class="surface-card flex items-center gap-4 p-5">

            <div class="icon-tile h-12 w-12 rounded-2xl
                        bg-emerald-500/10 text-emerald-500">

                <i class="fa-solid fa-circle-play text-xl"></i>

            </div>

            <div>

                <p class="text-xs text-app-muted">
                    مشاريع نشطة
                </p>

                <p class="mt-1 text-2xl font-black">
                    {{ $activeCount }}
                </p>

            </div>

        </div>


        <div class="surface-card flex items-center gap-4 p-5">

            <div class="icon-tile h-12 w-12 rounded-2xl
                        bg-amber-500/10 text-amber-500">

                <i class="fa-solid fa-pause text-xl"></i>

            </div>

            <div>

                <p class="text-xs text-app-muted">
                    متوقفة مؤقتًا
                </p>

                <p class="mt-1 text-2xl font-black">
                    {{ $pausedCount }}
                </p>

            </div>

        </div>


        <div class="surface-card flex items-center gap-4 p-5">

            <div class="icon-tile h-12 w-12 rounded-2xl
                        bg-sky-500/10 text-sky-500">

                <i class="fa-solid fa-circle-check text-xl"></i>

            </div>

            <div>

                <p class="text-xs text-app-muted">
                    مشاريع مكتملة
                </p>

                <p class="mt-1 text-2xl font-black">
                    {{ $completedCount }}
                </p>

            </div>

        </div>

    </section>


    {{-- ==========================================
         05. PROJECT WORKSPACE
    =========================================== --}}

    <section class="surface-card overflow-hidden">


        {{-- Toolbar --}}
        <div class="border-b border-app-border p-5 sm:p-6">

            <div class="flex flex-col justify-between gap-4 lg:flex-row
                        lg:items-center">

                <div>

                    <p class="section-label">
                        YOUR PORTFOLIO
                    </p>

                    <h2 class="mt-2 text-lg font-black">
                        جميع المشاريع
                    </h2>

                    <p class="mt-1 text-xs text-app-muted">
                        استعرض مشاريعك وتابع تقدم كل واحد منها.
                    </p>

                </div>


                <label class="relative block w-full lg:max-w-sm">

                    <i class="fa-solid fa-magnifying-glass
                              absolute right-4 top-1/2
                              -translate-y-1/2 text-sm text-app-muted">
                    </i>

                    <input
                        id="projectSearch"
                        type="search"
                        placeholder="ابحث عن مشروع..."
                        class="h-12 w-full rounded-xl border
                               border-app-border bg-app-bg
                               pr-11 pl-4 text-sm text-app-text
                               outline-none transition
                               placeholder:text-app-muted
                               focus:border-brand focus:ring-4
                               focus:ring-brand/10">

                </label>

            </div>


            {{-- Filters --}}
            <div class="mt-6 flex flex-wrap items-center gap-2">

                <button type="button"
                        data-project-filter="all"
                        class="project-filter-button rounded-xl
                               bg-brand px-4 py-2.5 text-xs
                               font-bold text-white">

                    الكل

                    <span class="mr-1 opacity-70">
                        {{ $totalProjects }}
                    </span>

                </button>


                <button type="button"
                        data-project-filter="active"
                        class="project-filter-button rounded-xl
                               border border-app-border px-4 py-2.5
                               text-xs font-semibold text-app-muted
                               transition hover:border-brand hover:text-brand">

                    النشطة

                    <span class="mr-1">
                        {{ $activeCount }}
                    </span>

                </button>


                <button type="button"
                        data-project-filter="on_hold"
                        class="project-filter-button rounded-xl
                               border border-app-border px-4 py-2.5
                               text-xs font-semibold text-app-muted
                               transition hover:border-brand hover:text-brand">

                    متوقفة

                    <span class="mr-1">
                        {{ $pausedCount }}
                    </span>

                </button>


                <button type="button"
                        data-project-filter="completed"
                        class="project-filter-button rounded-xl
                               border border-app-border px-4 py-2.5
                               text-xs font-semibold text-app-muted
                               transition hover:border-brand hover:text-brand">

                    مكتملة

                    <span class="mr-1">
                        {{ $completedCount }}
                    </span>

                </button>

            </div>

        </div>


        {{-- Projects grid --}}
        <div class="p-5 sm:p-6">

            <div class="mb-5 flex items-center justify-between gap-3">

                <p class="text-xs text-app-muted">
                    <span id="projectVisibleCount"
                          class="font-bold text-app-text">
                        {{ $totalProjects }}
                    </span>

                    مشروع
                </p>

                <button id="clearProjectFilters"
                        type="button"
                        class="text-xs font-semibold text-brand hover:underline">

                    مسح عوامل التصفية

                </button>

            </div>


            <div id="projectGrid"
                 class="grid grid-cols-1 gap-4 md:grid-cols-2 2xl:grid-cols-3">


                @forelse($projects as $project)

                    @php
                        $total = (int) $project->tasks_count;

                        $completed = (int) $project->completed_tasks_count;

                        $progress = $total > 0
                            ? (int) round(($completed / $total) * 100)
                            : 0;

                        $status = $statusOptions[$project->status] ?? [
                            'label' => $project->status,
                            'class' => 'bg-app-bg text-app-muted',
                            'icon' => 'fa-circle',
                        ];

                        $searchText = \Illuminate\Support\Str::lower(
                            $project->name . ' ' . ($project->description ?? '')
                        );
                    @endphp


                    <article
                        data-project-card
                        data-project-status="{{ $project->status }}"
                        data-project-search="{{ $searchText }}"
                        class="interactive-card group relative overflow-hidden
                               rounded-2xl border border-app-border
                               bg-app-surface p-5 sm:p-6">


                        {{-- Top accent --}}
                        <div class="absolute right-0 top-0 h-1 w-full
                                    bg-gradient-to-l from-brand
                                    via-[#A99CF5] to-transparent">
                        </div>


                        {{-- Card top --}}
                        <div class="flex items-start justify-between gap-3">

                            <div class="icon-tile h-12 w-12 rounded-2xl">
                                <i class="fa-solid fa-folder-open text-xl"></i>
                            </div>


                            <span class="inline-flex items-center gap-1.5
                                         rounded-lg px-3 py-1.5
                                         text-[10px] font-bold {{ $status['class'] }}">

                                <i class="fa-solid {{ $status['icon'] }}"></i>

                                {{ $status['label'] }}

                            </span>

                        </div>


                        {{-- Name and description --}}
                        <div class="mt-5 min-h-[100px]">

                                <h3 class="text-lg font-black leading-8 transition group-hover:text-brand">

                                <a href="{{ route('projects.show', $project->id) }}"
                                class="hover:text-brand">

                                    {{ $project->name }}

                                </a>

                                </h3>

                            <p class="mt-2 text-xs leading-7 text-app-muted">

                                {{ $project->description
                                    ? \Illuminate\Support\Str::limit($project->description, 115)
                                    : 'لا يوجد وصف مضاف لهذا المشروع.' }}

                            </p>

                        </div>


                        {{-- Tasks data --}}
                        <div class="mt-5 grid grid-cols-2 gap-3">

                            <div class="rounded-xl bg-app-bg p-3">

                                <p class="text-[10px] text-app-muted">
                                    إجمالي المهام
                                </p>

                                <p class="mt-1 text-lg font-black">
                                    {{ $total }}
                                </p>

                            </div>


                            <div class="rounded-xl bg-app-bg p-3">

                                <p class="text-[10px] text-app-muted">
                                    المهام المكتملة
                                </p>

                                <p class="mt-1 text-lg font-black">
                                    {{ $completed }}
                                </p>

                            </div>

                        </div>


                        {{-- Progress --}}
                        <div class="mt-5">

                            <div class="mb-3 flex items-center justify-between">

                                <span class="text-xs font-semibold">
                                    نسبة الإنجاز
                                </span>

                                <span class="text-sm font-black text-brand">
                                    {{ $progress }}%
                                </span>

                            </div>


                            <div class="h-2 overflow-hidden rounded-full bg-app-bg">

                                <div
                                    class="h-full rounded-full bg-brand transition-all duration-700"
                                    style="width: {{ $progress }}%">
                                </div>

                            </div>


                            @if($total === 0)

                                <p class="mt-2 text-[10px] text-app-muted">
                                    أضف أول مهمة لبدء قياس تقدم المشروع.
                                </p>

                            @else

                                <p class="mt-2 text-[10px] text-app-muted">
                                    {{ $completed }} من {{ $total }} مهمة مكتملة
                                </p>

                            @endif

                        </div>


                        {{-- Card footer --}}
                        <div class="flex items-center gap-3">
                            
                            <a href="{{ route('projects.show', $project->id) }}"
                                class="text-[10px] font-bold text-brand hover:underline">
                                فتح المشروع
                                <i class="fa-solid fa-arrow-left mr-1"></i>
                            </a>
                            
                            <a href="{{ route('projects.edit', $project->id) }}"
                                aria-label="تعديل المشروع"
                                title="تعديل المشروع"
                                class="flex h-9 w-9 items-center justify-center
                                rounded-xl border border-app-border
                                text-app-muted transition hover:border-brand
                                hover:bg-brand-soft hover:text-brand">
                                
                                <i class="fa-solid fa-pen-to-square"></i>
                                
                            </a>
                            <span class="text-[10px] text-app-muted">
                                <i class="fa-regular fa-calendar ml-1"></i>
                                أُنشئ في {{ $project->created_at->format('Y/m/d') }}
                            </span>

                        </div>

                    </article>


                @empty

                    <div class="col-span-full rounded-3xl
                                border border-dashed border-app-border
                                bg-app-bg/50 px-5 py-16 text-center">

                        <div class="icon-tile mx-auto h-20 w-20 rounded-3xl">

                            <i class="fa-solid fa-folder-plus text-3xl"></i>

                        </div>

                        <h3 class="mt-6 text-xl font-black">
                            حان وقت مشروعك الأول!
                        </h3>

                        <p class="mx-auto mt-3 max-w-md text-sm
                                  leading-7 text-app-muted">

                            لا توجد مشاريع في مساحتك حتى الآن.
                            ابدأ بإنشاء مشروعك الأول، ثم أضف إليه المهام
                            وتابع الإنجاز خطوة بخطوة.

                        </p>

                        <a href="{{ route('projects.create') }}"
                           class="mt-7 inline-flex items-center gap-2
                                  rounded-xl bg-brand px-6 py-3.5
                                  text-sm font-bold text-white
                                  brand-shadow transition hover:brightness-110">

                            <i class="fa-solid fa-plus"></i>

                            إنشاء أول مشروع

                        </a>

                    </div>

                @endforelse


            </div>


            {{-- No search matches --}}
            <div id="noFilteredProjects"
                 class="mt-5 hidden rounded-2xl border
                        border-dashed border-app-border
                        px-5 py-12 text-center">

                <i class="fa-solid fa-magnifying-glass
                          text-2xl text-app-muted"></i>

                <p class="mt-3 text-sm font-bold">
                    لا توجد مشاريع مطابقة
                </p>

                <p class="mt-1 text-xs text-app-muted">
                    جرّب البحث بكلمات أخرى أو غيّر حالة التصفية.
                </p>

            </div>

        </div>

    </section>


    {{-- Footer --}}
    <footer class="flex flex-col items-center justify-between gap-2
                   border-t border-app-border py-5 text-center
                   text-[11px] text-app-muted sm:flex-row">

        <p>
            TASKFLOW — نظّم مشاريعك، واصنع نتائجك.
        </p>

        <p>
            PROJECT MANAGEMENT SPACE
        </p>

    </footer>


</div>

@endsection
