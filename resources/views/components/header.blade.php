
<header class="sticky top-0 z-30 border-b border-app-border
               bg-app-surface/90 backdrop-blur-xl">

    <div class="flex min-h-[84px] items-center justify-between gap-4 px-5 md:px-8">

        {{-- Left section: Menu + Page title --}}
        <div class="flex min-w-0 items-center gap-4">

            <button
                id="sidebarToggle"
                type="button"
                aria-label="فتح القائمة"
                aria-expanded="false"
                class="flex h-11 w-11 shrink-0 items-center justify-center
                       rounded-xl border border-app-border text-app-text
                       transition hover:border-brand hover:text-brand lg:hidden">

                <i class="fa-solid fa-bars-staggered text-lg"></i>

            </button>

            <div class="min-w-0">

                <div class="mb-1 flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full bg-app-success"></span>

                    <p class="text-[10px] font-bold tracking-[1.5px] text-app-muted">
                        YOUR WORKSPACE
                    </p>
                </div>

               <h2 class="truncate text-lg font-black tracking-tight md:text-xl">
                    @if(request()->routeIs('tasks.*'))
                        إدارة المهام
                    @elseif(request()->routeIs('projects.*'))
                        المشاريع
                    @elseif(request()->routeIs('calendar.*'))
                        التقويم
                    @else
                        لوحة التحكم
                    @endif
                </h2>

                <p class="mt-1 hidden text-xs text-app-muted sm:block">
                    كل شيء يبدأ بخطوة منظمة.
                </p>

            </div>

        </div>


        {{-- Center: Search --}}
        <div class="hidden min-w-0 max-w-md flex-1 px-6 lg:block">

            <label class="relative block">

                <i class="fa-solid fa-magnifying-glass
                          absolute right-4 top-1/2 -translate-y-1/2
                          text-sm text-app-muted"></i>

                <input
                    type="search"
                    placeholder="ابحث عن مهمة أو مشروع..."
                    aria-label="البحث"
                    class="h-12 w-full rounded-2xl border border-app-border
                           bg-app-bg pr-11 pl-16 text-sm text-app-text
                           outline-none transition placeholder:text-app-muted
                           focus:border-brand focus:ring-4 focus:ring-brand/10">

                <span class="absolute left-3 top-1/2 -translate-y-1/2
                             rounded-lg border border-app-border
                             px-2 py-1 text-[10px] text-app-muted">
                    SEARCH
                </span>

            </label>

        </div>


        {{-- Right section: Actions --}}
        <div class="flex shrink-0 items-center gap-2 sm:gap-3">

            {{-- Notifications --}}
            <div id="notificationsWrapper" class="relative">

                <button
                    id="notificationsToggle"
                    type="button"
                    aria-label="الإشعارات"
                    aria-expanded="false"
                    aria-controls="notificationsPanel"
                    class="relative flex h-11 w-11 items-center justify-center
                           rounded-xl border border-app-border
                           text-app-muted transition
                           hover:border-brand hover:text-brand">

                    <i class="fa-regular fa-bell text-lg"></i>

                    <span class="absolute right-2.5 top-2.5 h-2 w-2
                                 rounded-full border-2 border-app-surface
                                 bg-app-danger"></span>

                </button>


                {{-- Notifications panel --}}
                <div
                    id="notificationsPanel"
                    class="absolute left-0 top-full z-50 mt-3 hidden
                           w-[min(340px,calc(100vw-2rem))]
                           overflow-hidden rounded-2xl
                           border border-app-border bg-app-surface
                           shadow-2xl">

                    <div class="flex items-center justify-between
                                border-b border-app-border p-4">

                        <h3 class="font-bold">الإشعارات</h3>

                        <span class="rounded-lg bg-brand-soft px-2 py-1
                                     text-[10px] font-bold text-brand">
                            NOTIFICATIONS
                        </span>

                    </div>

                    <div class="flex flex-col items-center
                                px-5 py-9 text-center">

                        <div class="icon-tile mb-3 h-14 w-14 rounded-2xl">
                            <i class="fa-regular fa-bell-slash text-xl"></i>
                        </div>

                        <p class="text-sm font-bold">
                            لا توجد إشعارات جديدة
                        </p>

                        <p class="mt-2 text-xs text-app-muted">
                            سنخبرك هنا عندما يكون هناك شيء جديد.
                        </p>

                    </div>

                </div>

            </div>


            {{-- Theme --}}
            <button
                id="themeToggle"
                type="button"
                aria-label="تفعيل الوضع الفاتح"
                title="تغيير المظهر"
                class="flex h-11 w-11 items-center justify-center
                       rounded-xl border border-app-border
                       bg-app-bg text-brand transition
                       hover:border-brand hover:shadow-md">

                <i class="fa-solid fa-sun text-lg"></i>

            </button>


            {{-- Divider --}}
            <div class="mx-1 hidden h-9 w-px bg-app-border sm:block"></div>


            {{-- Profile --}}
            
            {{-- Authenticated user profile --}}
            <div class="flex items-center gap-3">

                <div class="hidden text-left sm:block">

                    <p class="max-w-36 truncate text-sm font-bold">
                        {{ request()->user()->name }}
                    </p>

                    <p class="mt-1 max-w-36 truncate text-[10px] text-app-muted">
                        {{ request()->user()->email }}
                    </p>

                </div>

                <div class="brand-gradient brand-shadow flex h-11 w-11
                            items-center justify-center rounded-2xl
                            text-lg font-black text-white">

                    <i class="fa-regular fa-user"></i>

                </div>

            </div>

            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}">

                @csrf

                <button
                    type="submit"
                    title="تسجيل الخروج"
                    aria-label="تسجيل الخروج"
                    class="flex h-11 w-11 items-center justify-center
                        rounded-xl border border-app-border
                        text-app-muted transition
                        hover:border-rose-500/40 hover:bg-rose-500/10
                        hover:text-rose-500">

                    <i class="fa-solid fa-right-from-bracket"></i>

                </button>

            </form>


        </div>

    </div>

</header>
