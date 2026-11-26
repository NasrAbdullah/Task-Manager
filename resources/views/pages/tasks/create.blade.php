
@extends('layouts.app')

@section('title', 'إضافة مهمة جديدة | TASKFLOW')

@section('content')

<div class="mx-auto max-w-[1150px] space-y-7">

    {{-- Page heading --}}
    <section class="flex flex-wrap items-center justify-between gap-4">

        <div>
            <div class="mb-3 flex items-center gap-2">
                <a href="{{ route('tasks.index') }}"
                   class="text-xs text-app-muted transition hover:text-brand">
                    المهام
                </a>

                <i class="fa-solid fa-chevron-left text-[9px] text-app-muted"></i>

                <span class="text-xs font-semibold text-brand">
                    مهمة جديدة
                </span>
            </div>

            <h1 class="text-3xl font-black tracking-tight">
                إنشاء مهمة جديدة
                <span class="text-brand">.</span>
            </h1>

            <p class="mt-2 text-sm text-app-muted">
                حوّل أفكارك إلى خطوات واضحة قابلة للإنجاز.
            </p>
        </div>

        <a href="{{ route('tasks.index') }}"
           class="flex h-11 items-center gap-2 rounded-xl
                  border border-app-border bg-app-surface px-4
                  text-xs font-bold text-app-muted transition
                  hover:border-brand hover:text-brand">

            <i class="fa-solid fa-arrow-right"></i>
            العودة للمهام

        </a>

    </section>


    {{-- Flash messages --}}
    @if(session('error'))
        <div class="flex items-center gap-3 rounded-xl
                    border border-rose-500/20 bg-rose-500/10 p-4
                    text-sm text-rose-500">

            <i class="fa-solid fa-circle-exclamation"></i>
            {{ session('error') }}

        </div>
    @endif


    {{-- Authentication notice --}}
    @if(!$authenticated)
        <div class="flex items-start gap-3 rounded-2xl
                    border border-amber-500/20 bg-amber-500/10 p-4">

            <i class="fa-solid fa-lock mt-1 text-amber-500"></i>

            <div>
                <p class="text-sm font-bold text-app-text">
                    يلزم تسجيل الدخول لحفظ المهمة
                </p>

                <p class="mt-1 text-xs leading-6 text-app-muted">
                    يمكنك معاينة النموذج، لكن الحفظ يحتاج إلى مستخدم مسجل
                    ومشاريع مرتبطة بحسابه.
                </p>
            </div>

        </div>
    @elseif($projects->isEmpty())
        <div class="flex items-start gap-3 rounded-2xl
                    border border-amber-500/20 bg-amber-500/10 p-4">

            <i class="fa-solid fa-folder-open mt-1 text-amber-500"></i>

            <div>
                <p class="text-sm font-bold text-app-text">
                    أنشئ مشروعًا أولًا
                </p>

                <p class="mt-1 text-xs leading-6 text-app-muted">
                    كل مهمة في نظامنا يجب أن تكون مرتبطة بمشروع.
                    لا يوجد لديك مشروع متاح حاليًا.
                </p>

            </div>

        </div>
    @endif


    <form
        action="{{ route('tasks.store') }}"
        method="POST"
        class="grid grid-cols-1 items-start gap-5 lg:grid-cols-3">

        @csrf


        {{-- Main form --}}
        <div class="space-y-5 lg:col-span-2">


            {{-- Task information --}}
            <section class="surface-card p-5 sm:p-7">

                <div class="mb-6 flex items-center gap-3">

                    <div class="icon-tile">
                        <i class="fa-solid fa-pen-to-square text-lg"></i>
                    </div>

                    <div>
                        <h2 class="font-black">تفاصيل المهمة</h2>
                        <p class="mt-1 text-xs text-app-muted">
                            اكتب عنوانًا واضحًا يصف ما تريد إنجازه.
                        </p>
                    </div>

                </div>


                {{-- Title --}}
                <div>
                    <label for="title"
                           class="mb-2 block text-sm font-bold">
                        عنوان المهمة
                        <span class="text-rose-500">*</span>
                    </label>

                    <input
                        id="title"
                        name="title"
                        type="text"
                        value="{{ old('title') }}"
                        maxlength="255"
                        required
                        autofocus
                        placeholder="مثال: إنهاء تصميم الصفحة الرئيسية"
                        class="h-13 w-full rounded-xl border border-app-border
                               bg-app-bg px-4 text-sm text-app-text outline-none
                               transition placeholder:text-app-muted
                               focus:border-brand focus:ring-4 focus:ring-brand/10">

                    @error('title')
                        <p class="mt-2 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>


                {{-- Description --}}
                <div class="mt-6">

                    <div class="mb-2 flex items-center justify-between gap-2">

                        <label for="description" class="text-sm font-bold">
                            وصف المهمة
                        </label>

                        <span class="text-[10px] text-app-muted">
                            اختياري
                        </span>

                    </div>

                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        maxlength="5000"
                        placeholder="اكتب تفاصيل المهمة والخطوات أو الملاحظات المهمة..."
                        class="w-full resize-y rounded-xl border border-app-border
                               bg-app-bg p-4 text-sm leading-7 text-app-text
                               outline-none transition placeholder:text-app-muted
                               focus:border-brand focus:ring-4 focus:ring-brand/10">{{ old('description') }}</textarea>

                    @error('description')
                        <p class="mt-2 text-xs text-rose-500">{{ $message }}</p>
                    @enderror

                </div>

            </section>


            {{-- Project and status --}}
            <section class="surface-card p-5 sm:p-7">

                <div class="mb-6 flex items-center gap-3">

                    <div class="icon-tile bg-sky-500/10 text-sky-500">
                        <i class="fa-solid fa-folder-open text-lg"></i>
                    </div>

                    <div>
                        <h2 class="font-black">تنظيم المهمة</h2>
                        <p class="mt-1 text-xs text-app-muted">
                            اربط المهمة بمشروع وحدد وضعها الحالي.
                        </p>
                    </div>

                </div>


                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    {{-- Project --}}
                    <div>

                        <label for="project_id"
                               class="mb-2 block text-sm font-bold">
                            المشروع
                            <span class="text-rose-500">*</span>
                        </label>

                        <select
                            id="project_id"
                            name="project_id"
                            required
                            class="h-12 w-full rounded-xl border border-app-border
                                   bg-app-bg px-3 text-sm text-app-text outline-none
                                   focus:border-brand focus:ring-4 focus:ring-brand/10">

                            <option value="">اختر المشروع</option>

                            @foreach($projects as $project)
                                <option
                                    value="{{ $project->id }}"
                                    @selected(
                                        (string) old('project_id', $selectedProject?->id)
                                        === (string) $project->id
                                    )
                                    {{ $project->name }}

                                </option>
                            @endforeach

                        </select>

                        @error('project_id')
                            <p class="mt-2 text-xs text-rose-500">{{ $message }}</p>
                        @enderror

                    </div>


                    {{-- Status --}}
                    <div>

                        <label for="status"
                               class="mb-2 block text-sm font-bold">
                            حالة المهمة
                        </label>

                        <select
                            id="status"
                            name="status"
                            class="h-12 w-full rounded-xl border border-app-border
                                   bg-app-bg px-3 text-sm text-app-text outline-none
                                   focus:border-brand focus:ring-4 focus:ring-brand/10">

                            <option value="pending"
                                @selected(old('status', 'pending') === 'pending')>
                                قيد الانتظار
                            </option>

                            <option value="in_progress"
                                @selected(old('status') === 'in_progress')>
                                قيد التنفيذ
                            </option>

                            <option value="completed"
                                @selected(old('status') === 'completed')>
                                مكتملة
                            </option>

                        </select>

                        @error('status')
                            <p class="mt-2 text-xs text-rose-500">{{ $message }}</p>
                        @enderror

                    </div>
                    <div class="mt-5">

                    <label for="due_date" class="mb-2 block text-sm font-bold">
                        موعد التسليم
                        <span class="text-app-muted text-xs font-normal">اختياري</span>
                    </label>

                    <div class="relative">

                        <i class="fa-regular fa-calendar-days absolute right-4
                                top-1/2 -translate-y-1/2 text-brand"></i>

                        <input
                            id="due_date"
                            name="due_date"
                            type="date"
                            value="{{ old('due_date') }}"
                            class="h-12 w-full rounded-xl border border-app-border
                                bg-app-bg px-4 pr-11 text-sm text-app-text
                                outline-none transition focus:border-brand
                                focus:ring-4 focus:ring-brand/10">

                    </div>

                    @error('due_date')
                        <p class="mt-2 text-xs text-rose-500">{{ $message }}</p>
                    @enderror

                </div>

                </div>

            </section>


            {{-- Priority --}}
            <section class="surface-card p-5 sm:p-7">

                <div class="mb-6">

                    <p class="section-label">TASK PRIORITY</p>

                    <h2 class="mt-2 font-black">
                        ما مدى أهمية هذه المهمة؟
                    </h2>

                    <p class="mt-1 text-xs text-app-muted">
                        اختر مستوى الأولوية الذي يناسب المهمة.
                    </p>

                </div>


                <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">


                    {{-- High --}}
                    <label class="cursor-pointer">

                        <input
                            type="radio"
                            name="priority"
                            value="high"
                            class="peer sr-only"
                            @checked(old('priority', 'medium') === 'high')>

                        <div class="rounded-2xl border border-app-border
                                    bg-app-bg p-4 transition
                                    peer-checked:border-rose-500
                                    peer-checked:bg-rose-500/5
                                    hover:border-rose-500/50">

                            <div class="mb-4 flex items-center justify-between">

                                <i class="fa-solid fa-angles-up text-xl text-rose-500"></i>

                                <span class="h-4 w-4 rounded-full border
                                             border-app-border
                                             peer-checked:border-rose-500">
                                </span>

                            </div>

                            <p class="text-sm font-bold">عالية</p>

                            <p class="mt-1 text-[10px] text-app-muted">
                                تحتاج اهتمامًا سريعًا
                            </p>

                        </div>

                    </label>


                    {{-- Medium --}}
                    <label class="cursor-pointer">

                        <input
                            type="radio"
                            name="priority"
                            value="medium"
                            class="peer sr-only"
                            @checked(old('priority', 'medium') === 'medium')>

                        <div class="rounded-2xl border border-app-border
                                    bg-app-bg p-4 transition
                                    peer-checked:border-amber-500
                                    peer-checked:bg-amber-500/5
                                    hover:border-amber-500/50">

                            <div class="mb-4 flex items-center justify-between">

                                <i class="fa-solid fa-equals text-xl text-amber-500"></i>

                                <span class="h-4 w-4 rounded-full border
                                             border-app-border">
                                </span>

                            </div>

                            <p class="text-sm font-bold">متوسطة</p>

                            <p class="mt-1 text-[10px] text-app-muted">
                                أولوية اعتيادية
                            </p>

                        </div>

                    </label>


                    {{-- Low --}}
                    <label class="cursor-pointer">

                        <input
                            type="radio"
                            name="priority"
                            value="low"
                            class="peer sr-only"
                            @checked(old('priority') === 'low')>

                        <div class="rounded-2xl border border-app-border
                                    bg-app-bg p-4 transition
                                    peer-checked:border-sky-500
                                    peer-checked:bg-sky-500/5
                                    hover:border-sky-500/50">

                            <div class="mb-4 flex items-center justify-between">

                                <i class="fa-solid fa-angles-down text-xl text-sky-500"></i>

                                <span class="h-4 w-4 rounded-full border
                                             border-app-border">
                                </span>

                            </div>

                            <p class="text-sm font-bold">منخفضة</p>

                            <p class="mt-1 text-[10px] text-app-muted">
                                يمكن إنجازها لاحقًا
                            </p>

                        </div>

                    </label>

                </div>


                @error('priority')
                    <p class="mt-3 text-xs text-rose-500">{{ $message }}</p>
                @enderror

            </section>


            {{-- Categories --}}
            <section class="surface-card p-5 sm:p-7">

                <div class="mb-5 flex items-center gap-3">

                    <div class="icon-tile bg-amber-500/10 text-amber-500">
                        <i class="fa-solid fa-tags text-lg"></i>
                    </div>

                    <div>
                        <h2 class="font-black">تصنيفات المهمة</h2>
                        <p class="mt-1 text-xs text-app-muted">
                            يمكنك اختيار أكثر من تصنيف.
                        </p>
                    </div>

                </div>


                @if($categories->isNotEmpty())

                    <div class="flex flex-wrap gap-2">

                        @foreach($categories as $category)

                            <label class="cursor-pointer">

                                <input
                                    type="checkbox"
                                    name="categories[]"
                                    value="{{ $category->id }}"
                                    class="peer sr-only"
                                    @checked(in_array(
                                        (string) $category->id,
                                        array_map('strval', old('categories', []))
                                    ))>

                                <span class="inline-flex items-center gap-2
                                             rounded-xl border border-app-border
                                             bg-app-bg px-4 py-2.5 text-xs
                                             font-semibold text-app-muted
                                             transition peer-checked:border-brand
                                             peer-checked:bg-brand-soft
                                             peer-checked:text-brand
                                             hover:border-brand/50">

                                    <i class="fa-solid fa-tag text-[10px]"></i>

                                    {{ $category->name }}

                                </span>

                            </label>

                        @endforeach

                    </div>

                @else

                    <div class="rounded-xl border border-dashed
                                border-app-border p-5 text-center">

                        <i class="fa-regular fa-folder-open text-xl text-app-muted"></i>

                        <p class="mt-2 text-xs text-app-muted">
                            لا توجد تصنيفات متاحة حاليًا.
                        </p>

                    </div>

                @endif


                @error('categories')
                    <p class="mt-3 text-xs text-rose-500">{{ $message }}</p>
                @enderror

                @error('categories.*')
                    <p class="mt-3 text-xs text-rose-500">{{ $message }}</p>
                @enderror

            </section>


            {{-- Actions --}}
            <div class="flex flex-wrap items-center justify-end gap-3">

                <a href="{{ route('tasks.index') }}"
                   class="rounded-xl border border-app-border
                          px-5 py-3.5 text-sm font-bold
                          text-app-muted transition hover:bg-app-bg">

                    إلغاء

                </a>

                <button
                    type="submit"
                    @disabled(!$authenticated || $projects->isEmpty())
                    class="inline-flex items-center gap-2 rounded-xl
                           bg-brand px-7 py-3.5 text-sm font-bold
                           text-white brand-shadow transition
                           hover:brightness-110
                           disabled:cursor-not-allowed
                           disabled:opacity-50">

                    <i class="fa-solid fa-check"></i>
                    حفظ المهمة

                </button>

            </div>

        </div>


        {{-- Side information --}}
        <aside class="space-y-5 lg:sticky lg:top-28">

            <section class="overflow-hidden rounded-2xl
                            bg-[#24213D] p-6 text-white">

                <div class="mb-5 flex h-12 w-12 items-center
                            justify-center rounded-2xl bg-white/10">

                    <i class="fa-solid fa-wand-magic-sparkles
                              text-xl text-[#B6ACFF]"></i>

                </div>

                <p class="text-[10px] font-bold tracking-[2px] text-[#B6ACFF]">
                    A LITTLE REMINDER
                </p>

                <h3 class="mt-3 text-xl font-black leading-9">
                    مهمة واضحة،
                    <br>
                    إنجاز أقرب.
                </h3>

                <p class="mt-3 text-xs leading-7 text-white/60">
                    اكتب هدفك بدقة، وقسّم الأعمال الكبيرة إلى خطوات صغيرة
                    يسهل تنفيذها ومتابعتها.
                </p>

            </section>


            <section class="surface-card p-5">

                <h3 class="font-black">
                    نصائح لمهمة جيدة
                </h3>

                <div class="mt-5 space-y-4">

                    <div class="flex gap-3">

                        <i class="fa-solid fa-check-circle mt-0.5 text-emerald-500"></i>

                        <p class="text-xs leading-6 text-app-muted">
                            اجعل عنوان المهمة واضحًا ومحددًا.
                        </p>

                    </div>

                    <div class="flex gap-3">

                        <i class="fa-solid fa-check-circle mt-0.5 text-emerald-500"></i>

                        <p class="text-xs leading-6 text-app-muted">
                            أضف وصفًا يوضح النتيجة المطلوبة.
                        </p>

                    </div>

                    <div class="flex gap-3">

                        <i class="fa-solid fa-check-circle mt-0.5 text-emerald-500"></i>

                        <p class="text-xs leading-6 text-app-muted">
                            اختر الأولوية بناءً على الأهمية الفعلية.
                        </p>

                    </div>

                    <div class="flex gap-3">

                        <i class="fa-solid fa-check-circle mt-0.5 text-emerald-500"></i>

                        <p class="text-xs leading-6 text-app-muted">
                            اربط المهمة بالمشروع الصحيح.
                        </p>

                    </div>

                </div>

            </section>


            <div class="rounded-2xl border border-app-border
                        bg-app-surface p-5">

                <div class="flex items-center gap-2 text-brand">

                    <i class="fa-solid fa-shield-halved"></i>

                    <span class="text-xs font-bold">
                        حفظ آمن
                    </span>

                </div>

                <p class="mt-2 text-xs leading-6 text-app-muted">
                    يتحقق النظام من ملكية المشروع والتصنيفات قبل حفظ المهمة.
                </p>

            </div>

        </aside>

    </form>

</div>

@endsection
