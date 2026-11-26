
@extends('layouts.app')

@section('title', 'التقويم | TASKFLOW')

@section('content')

@php
    $weekDays = [
        'السبت',
        'الأحد',
        'الإثنين',
        'الثلاثاء',
        'الأربعاء',
        'الخميس',
        'الجمعة',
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
                    TIME & SCHEDULE
                </p>

            </div>

            <h1 class="text-3xl font-black tracking-tight">
                تقويم إنجازك
                <span class="text-brand">.</span>
            </h1>

            <p class="mt-2 max-w-xl text-sm leading-7 text-app-muted">
                رتّب مواعيد تسليم مهامك، وتابع ما أنجزته وما ينتظرك.
            </p>

        </div>


        <a href="{{ route('tasks.create') }}"
           class="inline-flex items-center justify-center gap-2
                  rounded-xl bg-brand px-5 py-3.5 text-sm
                  font-bold text-white brand-shadow transition
                  hover:brightness-110">

            <i class="fa-solid fa-plus"></i>
            مهمة جديدة

        </a>

    </section>


    {{-- ==========================================
         02. SUMMARY CARDS
    =========================================== --}}

    <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">


        <article class="surface-card flex items-center gap-4 p-5">

            <div class="icon-tile">
                <i class="fa-solid fa-calendar-days text-lg"></i>
            </div>

            <div>
                <p class="text-xs text-app-muted">
                    مواعيد هذا الشهر
                </p>

                <p class="mt-1 text-2xl font-black">
                    {{ $tasks->count() }}
                </p>
            </div>

        </article>


        <article class="surface-card flex items-center gap-4 p-5">

            <div class="icon-tile bg-emerald-500/10 text-emerald-500">
                <i class="fa-solid fa-circle-check text-lg"></i>
            </div>

            <div>
                <p class="text-xs text-app-muted">
                    مواعيد مكتملة
                </p>

                <p class="mt-1 text-2xl font-black">
                    {{ $completedCount }}
                </p>
            </div>

        </article>


        <article class="surface-card flex items-center gap-4 p-5">

            <div class="icon-tile bg-rose-500/10 text-rose-500">
                <i class="fa-solid fa-clock text-lg"></i>
            </div>

            <div>
                <p class="text-xs text-app-muted">
                    مواعيد متأخرة
                </p>

                <p class="mt-1 text-2xl font-black">
                    {{ $overdueCount }}
                </p>
            </div>

        </article>

    </section>


    {{-- ==========================================
         03. CALENDAR WORKSPACE
    =========================================== --}}

    <section class="surface-card overflow-hidden">


        {{-- Calendar header --}}
        <div class="flex flex-col justify-between gap-4
                    border-b border-app-border p-5 sm:flex-row
                    sm:items-center sm:p-6">

            <div>

                <p class="section-label">
                    MONTHLY CALENDAR
                </p>

                <h2 class="mt-2 text-2xl font-black">
                    {{ $monthLabel }}
                </h2>

            </div>


            <div class="flex flex-wrap items-center gap-2">

                <a href="{{ route('calendar.index', ['month' => $previousMonth]) }}"
                   aria-label="الشهر السابق"
                   class="flex h-11 w-11 items-center justify-center
                          rounded-xl border border-app-border
                          text-app-muted transition hover:border-brand
                          hover:text-brand">

                    <i class="fa-solid fa-chevron-right"></i>

                </a>


                <a href="{{ route('calendar.index') }}"
                   class="flex h-11 items-center justify-center
                          rounded-xl border border-app-border
                          px-4 text-xs font-bold text-app-muted
                          transition hover:border-brand hover:text-brand">

                    اليوم

                </a>


                <a href="{{ route('calendar.index', ['month' => $nextMonth]) }}"
                   aria-label="الشهر التالي"
                   class="flex h-11 w-11 items-center justify-center
                          rounded-xl border border-app-border
                          text-app-muted transition hover:border-brand
                          hover:text-brand">

                    <i class="fa-solid fa-chevron-left"></i>

                </a>

            </div>

        </div>


        {{-- Legend --}}
        <div class="flex flex-wrap items-center gap-4
                    border-b border-app-border px-5 py-4 sm:px-6">

            <span class="flex items-center gap-2 text-[10px] text-app-muted">
                <span class="h-2.5 w-2.5 rounded-full bg-brand"></span>
                قيد الانتظار
            </span>

            <span class="flex items-center gap-2 text-[10px] text-app-muted">
                <span class="h-2.5 w-2.5 rounded-full bg-sky-500"></span>
                قيد التنفيذ
            </span>

            <span class="flex items-center gap-2 text-[10px] text-app-muted">
                <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                مكتملة
            </span>

            <span class="flex items-center gap-2 text-[10px] text-app-muted">
                <span class="h-2.5 w-2.5 rounded-full bg-rose-500"></span>
                متأخرة
            </span>

        </div>


        {{-- Calendar grid --}}
        <div class="p-2 sm:p-5">

            <div class="grid grid-cols-7 gap-1 sm:gap-2">


                {{-- Week days --}}
                @foreach($weekDays as $weekDay)

                    <div class="flex min-h-11 items-center
                                justify-center rounded-lg bg-app-bg
                                text-[9px] font-bold text-app-muted
                                sm:text-xs">

                        {{ $weekDay }}

                    </div>

                @endforeach


                {{-- Dates --}}
                @foreach($calendarCells as $date)

                    @if($date === null)

                        <div class="min-h-[90px] rounded-lg
                                    bg-app-bg/30 sm:min-h-[145px]">
                        </div>

                    @else

                        @php
                            $dateKey = $date->format('Y-m-d');

                            $dayTasks = $tasksByDate->get(
                                $dateKey,
                                collect()
                            );

                            $isToday = $dateKey === $today;
                        @endphp


                        <div
                            class="min-h-[100px] overflow-hidden rounded-lg
                                   border p-1.5 transition sm:min-h-[145px]
                                   sm:p-3
                                   {{ $isToday
                                        ? 'border-brand bg-brand-soft/40'
                                        : 'border-app-border bg-app-surface hover:bg-app-bg' }}">

                            {{-- Date number --}}
                            <div class="mb-2 flex items-center justify-between
                                        gap-1">

                                <span
                                    class="flex h-7 w-7 items-center justify-center
                                           rounded-lg text-[10px] font-bold sm:text-xs
                                           {{ $isToday
                                                ? 'bg-brand text-white'
                                                : 'text-app-muted' }}">

                                    {{ $date->day }}

                                </span>


                                @if($dayTasks->isNotEmpty())

                                    <span class="text-[9px] font-bold text-brand">
                                        {{ $dayTasks->count() }}
                                    </span>

                                @endif

                            </div>


                            {{-- Tasks --}}
                            <div class="space-y-1">

                                @foreach($dayTasks->take(2) as $task)

                                    @php
                                        $isOverdue =
                                            $task->due_date->toDateString() < $today
                                            && $task->status !== 'completed';

                                        $taskColor = match(true) {
                                            $isOverdue => 'bg-rose-500/10 text-rose-500',
                                            $task->status === 'completed' => 'bg-emerald-500/10 text-emerald-500',
                                            $task->status === 'in_progress' => 'bg-sky-500/10 text-sky-500',
                                            default => 'bg-brand-soft text-brand',
                                        };
                                    @endphp


                                    <a href="{{ route('tasks.edit', $task->id) }}"
                                       title="{{ $task->title }} — {{ $task->project->name }}"
                                       class="block rounded-md px-1.5 py-1
                                              text-[8px] font-semibold
                                              transition hover:brightness-95
                                              sm:px-2 sm:text-[10px]
                                              {{ $taskColor }}">

                                        <span class="hidden sm:inline">

                                            {{ \Illuminate\Support\Str::limit($task->title, 20) }}

                                        </span>

                                        <span class="sm:hidden">

                                            <i class="fa-solid fa-circle text-[6px]"></i>

                                            {{ \Illuminate\Support\Str::limit($task->title, 8) }}

                                        </span>

                                    </a>

                                @endforeach


                                @if($dayTasks->count() > 2)

                                    <p class="px-1 text-[8px] font-bold
                                              text-app-muted sm:text-[10px]">

                                        + {{ $dayTasks->count() - 2 }} أخرى

                                    </p>

                                @endif

                            </div>

                        </div>

                    @endif

                @endforeach


            </div>

        </div>

    </section>


    {{-- ==========================================
         04. MONTHLY AGENDA
    =========================================== --}}

    <section class="surface-card overflow-hidden">

        <div class="border-b border-app-border p-5 sm:p-6">

            <p class="section-label">
                MONTHLY AGENDA
            </p>

            <h2 class="mt-2 text-lg font-black">
                مواعيد الشهر
            </h2>

            <p class="mt-1 text-xs text-app-muted">
                جميع المهام التي لها موعد تسليم خلال {{ $monthLabel }}.
            </p>

        </div>


        <div class="p-5 sm:p-6">

            @forelse($tasks as $task)

                @php
                    $isOverdue =
                        $task->due_date->toDateString() < $today
                        && $task->status !== 'completed';

                    $taskStatusClass = match($task->status) {
                        'completed' => 'bg-emerald-500/10 text-emerald-500',
                        'in_progress' => 'bg-sky-500/10 text-sky-500',
                        default => 'bg-amber-500/10 text-amber-500',
                    };
                @endphp


                <a href="{{ route('tasks.edit', $task->id) }}"
                   class="flex items-center gap-3 border-b
                          border-app-border py-4 last:border-0
                          transition hover:bg-app-bg/60">

                    <div class="flex h-12 w-12 shrink-0 flex-col
                                items-center justify-center rounded-xl
                                {{ $isOverdue
                                    ? 'bg-rose-500/10 text-rose-500'
                                    : 'bg-brand-soft text-brand' }}">

                        <span class="text-lg font-black leading-none">
                            {{ $task->due_date->day }}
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


                    <div class="flex shrink-0 flex-col items-end gap-2">

                        <span class="rounded-lg px-2.5 py-1.5
                                     text-[9px] font-bold
                                     {{ $isOverdue ? 'bg-rose-500/10 text-rose-500' : $taskStatusClass }}">

                            @if($isOverdue)
                                متأخرة
                            @elseif($task->status === 'completed')
                                مكتملة
                            @elseif($task->status === 'in_progress')
                                قيد التنفيذ
                            @else
                                قيد الانتظار
                            @endif

                        </span>

                        <i class="fa-solid fa-arrow-left text-[10px] text-app-muted"></i>

                    </div>

                </a>


            @empty

                <div class="py-12 text-center">

                    <div class="icon-tile mx-auto h-16 w-16 rounded-2xl">

                        <i class="fa-regular fa-calendar-xmark text-2xl"></i>

                    </div>

                    <h3 class="mt-5 font-black">
                        لا توجد مواعيد في هذا الشهر
                    </h3>

                    <p class="mt-2 text-xs leading-6 text-app-muted">
                        أضف موعد تسليم لمهمة وستظهر هنا تلقائيًا.
                    </p>

                    <a href="{{ route('tasks.create') }}"
                       class="mt-5 inline-flex items-center gap-2
                              rounded-xl bg-brand px-5 py-3
                              text-xs font-bold text-white">

                        <i class="fa-solid fa-plus"></i>
                        إنشاء مهمة بموعد تسليم

                    </a>

                </div>

            @endforelse

        </div>

    </section>


    {{-- ==========================================
         05. FOOTER
    =========================================== --}}

    <footer class="flex flex-col items-center justify-between
                   gap-2 border-t border-app-border py-5
                   text-center text-[11px] text-app-muted
                   sm:flex-row">

        <p>
            TASKFLOW — وقتك جزء من إنجازك.
        </p>

        <p>
            CALENDAR & SCHEDULING
        </p>

    </footer>

</div>

@endsection
