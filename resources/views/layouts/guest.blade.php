
<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'TASKFLOW')</title>

    <script>
        try {
            document.documentElement.dataset.theme =
                localStorage.getItem('taskflow-theme') || 'dark';
        } catch (error) {}
    </script>

    <link rel="stylesheet"
          href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen">

    <main class="flex min-h-screen items-center justify-center
                 bg-app-bg p-3 sm:p-6 lg:p-8">

        <div class="flex min-h-[680px] w-full max-w-6xl
                    overflow-hidden rounded-[30px]
                    border border-app-border bg-app-surface
                    shadow-2xl">

            {{-- Form side --}}
            <section class="flex w-full items-center justify-center
                            px-6 py-12 sm:px-12 lg:w-1/2 lg:px-14">

                <div class="w-full max-w-md">

                    <a href="{{ route('login') }}"
                       class="mb-10 inline-flex items-center gap-3">

                        <div class="brand-gradient brand-shadow flex h-11 w-11
                                    items-center justify-center rounded-2xl">

                            <i class="fa-solid fa-bolt text-lg text-white"></i>

                        </div>

                        <span class="text-xl font-black tracking-tight">
                            TASK<span class="text-brand">FLOW</span>
                        </span>

                    </a>

                    @yield('auth-content')

                </div>

            </section>


            {{-- Brand side --}}
            <aside class="relative hidden w-1/2 overflow-hidden
                          bg-[#24213D] p-12 text-white lg:flex
                          lg:flex-col lg:justify-between">

                <div class="pointer-events-none absolute -left-28 -top-28
                            h-96 w-96 rounded-full bg-[#8173F2]/20 blur-3xl">
                </div>

                <div class="pointer-events-none absolute -bottom-28 -right-20
                            h-96 w-96 rounded-full bg-[#6658E8]/20 blur-3xl">
                </div>

                <div class="pointer-events-none absolute inset-0 opacity-[0.07]"
                     style="background-image: radial-gradient(#FFFFFF 1px, transparent 1px);
                            background-size: 22px 22px;">
                </div>

                <div class="relative">

                    <span class="rounded-full border border-white/15
                                 bg-white/10 px-4 py-2 text-[10px]
                                 font-bold tracking-[2px] text-[#C8C0FF]">
                        YOUR PRODUCTIVITY SPACE
                    </span>

                </div>


                <div class="relative">

                    <div class="mb-8 flex h-20 w-20 items-center
                                justify-center rounded-[26px]
                                border border-white/10 bg-white/10">

                        <i class="fa-solid fa-bolt text-4xl text-[#B6ACFF]"></i>

                    </div>

                    <h2 class="max-w-md text-4xl font-black leading-[1.6]">
                        أفكارك تستحق
                        <br>
                        أن تتحول إلى
                        <span class="text-[#A99CF5]">إنجاز.</span>
                    </h2>

                    <p class="mt-5 max-w-md text-sm leading-8 text-white/60">
                        مساحة واحدة تجمع مهامك ومشاريعك وأهدافك.
                        خطط بوضوح، واعمل بتركيز، وتابع تقدمك بثقة.
                    </p>


                    <div class="mt-10 grid grid-cols-2 gap-3">

                        <div class="rounded-2xl border border-white/10
                                    bg-white/[0.06] p-4">

                            <i class="fa-solid fa-bullseye text-[#A99CF5]"></i>

                            <p class="mt-3 text-sm font-bold">
                                وضوح الأهداف
                            </p>

                            <p class="mt-1 text-[10px] text-white/45">
                                FOCUS ON WHAT MATTERS
                            </p>

                        </div>

                        <div class="rounded-2xl border border-white/10
                                    bg-white/[0.06] p-4">

                            <i class="fa-solid fa-chart-line text-[#A99CF5]"></i>

                            <p class="mt-3 text-sm font-bold">
                                متابعة التقدم
                            </p>

                            <p class="mt-1 text-[10px] text-white/45">
                                TRACK YOUR GROWTH
                            </p>

                        </div>

                    </div>

                </div>


                <div class="relative flex items-center justify-between
                            border-t border-white/10 pt-5">

                    <span class="text-[10px] font-semibold tracking-[2px]
                                 text-white/40">
                        TASKFLOW
                    </span>

                    <span class="text-[10px] text-white/40">
                        WORK SMARTER. ACHIEVE MORE.
                    </span>

                </div>

            </aside>

        </div>

    </main>

</body>
</html>
