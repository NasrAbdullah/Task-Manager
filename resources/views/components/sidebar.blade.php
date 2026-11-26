
<aside
    id="sidebar"
    class="fixed inset-y-0 right-0 z-50 flex w-[280px]
           translate-x-full flex-col border-l border-app-border
           bg-app-sidebar transition-transform duration-300
           lg:sticky lg:top-0 lg:h-screen lg:translate-x-0">

    {{-- Brand --}}
    <div class="flex h-24 shrink-0 items-center justify-between px-6">

        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3">

            <div class="brand-gradient brand-shadow flex h-12 w-12
                        items-center justify-center rounded-2xl">

                <i class="fa-solid fa-bolt text-xl text-white"></i>

            </div>

            <div>
                <h1 class="text-xl font-black tracking-tight">
                    Nas<span class="text-brand">Code</span>
                </h1>

                <p class="mt-1 text-[10px] font-semibold
                          tracking-[2px] text-app-muted">
                    PRODUCTIVITY SPACE
                </p>
            </div>

        </a>

        <button
            id="sidebarClose"
            type="button"
            aria-label="إغلاق القائمة"
            class="flex h-9 w-9 items-center justify-center
                   rounded-xl text-app-muted transition
                   hover:bg-app-bg hover:text-app-text lg:hidden">

            <i class="fa-solid fa-xmark text-lg"></i>

        </button>

    </div>


    {{-- Workspace --}}
    <div class="px-5 pb-7">

        <button
            type="button"
            class="flex w-full items-center gap-3 rounded-2xl
                   border border-app-border bg-app-bg p-3
                   text-right transition hover:border-brand/40">

            <div class="icon-tile h-10 w-10 rounded-xl">
                <i class="fa-solid fa-layer-group"></i>
            </div>

            <div class="min-w-0 flex-1">
                <p class="text-[10px] font-semibold text-app-muted">
                    WORKSPACE
                </p>

                <p class="mt-1 truncate text-sm font-bold">
                    مساحة العمل الرئيسية
                </p>
            </div>

            <i class="fa-solid fa-chevron-down text-xs text-app-muted"></i>

        </button>

    </div>


    {{-- Navigation --}}
    <nav class="min-h-0 flex-1 overflow-y-auto px-5">

        <p class="section-label mb-4 px-3">
            WORKSPACE MENU
        </p>

        <div class="space-y-1.5">

            {{-- Dashboard --}}
            <a
                href="{{ route('dashboard') }}"
                @if(request()->routeIs('dashboard')) aria-current="page" @endif
                class="group flex items-center gap-3 rounded-xl px-4 py-3
                transition-all duration-200
                {{ request()->routeIs('dashboard')
                    ? 'bg-brand-soft text-brand font-bold'
                    : 'text-app-muted hover:bg-app-bg hover:text-app-text' }}">

                <i class="fa-solid fa-house w-5 text-center text-base"></i>

                <span class="flex-1 text-sm">لوحة التحكم</span>

                @if(request()->routeIs('dashboard'))
                    <span class="h-1.5 w-1.5 rounded-full bg-brand"></span>
                @endif

            </a>


            {{-- Tasks --}}
            <a href="{{ route('tasks.index') }}"
                class="group flex items-center gap-3 rounded-xl px-4 py-3
                        transition-all duration-200
                        {{ request()->routeIs('tasks.*')
                            ? 'bg-brand-soft text-brand font-bold'
                            : 'text-app-muted hover:bg-app-bg hover:text-app-text' }}">

                    <i class="fa-solid fa-list-check w-5 text-center"></i>
                    <span class="flex-1 text-sm">المهام</span>

            </a>


            {{-- Projects --}}
            <a href="{{ route('projects.index') }}"
                class="group flex items-center gap-3 rounded-xl px-4 py-3
                        transition-all duration-200
                        {{ request()->routeIs('projects.*')
                            ? 'bg-brand-soft text-brand font-bold'
                            : 'text-app-muted hover:bg-app-bg hover:text-app-text' }}">

                    <i class="fa-solid fa-folder-open w-5 text-center"></i>
                    <span class="flex-1 text-sm">المشاريع</span>

            </a>

            {{-- Calendar --}}
                        
            <a href="{{ route('calendar.index') }}"
                    class="group flex items-center gap-3 rounded-xl px-4 py-3
                    transition-all duration-200
                    {{ request()->routeIs('calendar.*')
                            ? 'bg-brand-soft text-brand font-bold'
                            : 'text-app-muted hover:bg-app-bg hover:text-app-text' }}">

                <i class="fa-regular fa-calendar-days w-5 text-center text-base"></i>

                <span class="flex-1 text-sm">التقويم</span>

                @if(request()->routeIs('calendar.*'))
                    <span class="h-1.5 w-1.5 rounded-full bg-brand"></span>
                @endif                                                                  

            </a>


        </div>


        {{-- Insights --}}
        <p class="section-label mb-4 mt-9 px-3">
            INSIGHTS
        </p>

        <div class="space-y-1.5">

            <a
                href="#analytics"
                class="group flex items-center gap-3 rounded-xl px-4 py-3
                       text-app-muted transition hover:bg-app-bg
                       hover:text-app-text">

                <i class="fa-solid fa-chart-pie w-5 text-center text-base"></i>

                <span class="flex-1 text-sm">التحليلات</span>

            </a>

            <a
                href="#activity"
                class="group flex items-center gap-3 rounded-xl px-4 py-3
                       text-app-muted transition hover:bg-app-bg
                       hover:text-app-text">

                <i class="fa-solid fa-clock-rotate-left w-5 text-center text-base"></i>

                <span class="flex-1 text-sm">النشاط الأخير</span>

            </a>

        </div>


        {{-- Preferences --}}
        <p class="section-label mb-4 mt-9 px-3">
            PREFERENCES
        </p>

        <div class="space-y-1.5">

            <a
                href="#settings"
                class="group flex items-center gap-3 rounded-xl px-4 py-3
                       text-app-muted transition hover:bg-app-bg
                       hover:text-app-text">

                <i class="fa-solid fa-sliders w-5 text-center text-base"></i>

                <span class="flex-1 text-sm">الإعدادات</span>

            </a>

        </div>

    </nav>


    {{-- Bottom Card --}}
    <div class="shrink-0 p-5">

        <div class="relative overflow-hidden rounded-2xl
                    bg-[#24213D] p-5 text-white">

            <div class="absolute -left-8 -top-8 h-28 w-28
                        rounded-full bg-[#8173F2]/20 blur-2xl">
            </div>

            <div class="relative">

                <div class="mb-4 flex h-10 w-10 items-center
                            justify-center rounded-xl bg-white/10">

                    <i class="fa-solid fa-wand-magic-sparkles text-lg"></i>

                </div>

                <h3 class="text-sm font-bold">
                    أنجز أكثر كل يوم
                </h3>

                <p class="mt-2 text-xs leading-6 text-white/65">
                    رتّب أفكارك، تابع مهامك، واجعل أهدافك أقرب.
                </p>

                <div class="mt-4 flex items-center justify-between
                            text-xs font-semibold">

                    <span class="text-[#C5BCFF]">
                        YOUR NEXT LEVEL
                    </span>

                    <i class="fa-solid fa-arrow-left text-[#C5BCFF]"></i>

                </div>

            </div>

        </div>

        <p class="mt-4 text-center text-[10px] text-app-muted">
            TASKFLOW © 2026 · ALL RIGHTS RESERVED
        </p>

    </div>

</aside>
