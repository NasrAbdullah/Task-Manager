
@extends('layouts.app')

@section('title', 'تعديل المهمة | TASKFLOW')

@section('content')

<div class="mx-auto max-w-[1100px] space-y-7">

    {{-- Heading --}}
    <section>

        <div class="mb-3 flex items-center gap-2 text-xs">

            <a href="{{ route('tasks.index') }}"
               class="text-app-muted hover:text-brand">
                المهام
            </a>

            <i class="fa-solid fa-chevron-left text-[9px] text-app-muted"></i>

            <span class="font-semibold text-brand">تعديل المهمة</span>

        </div>

        <p class="section-label mb-2">EDIT TASK</p>

        <h1 class="text-3xl font-black tracking-tight">
            تعديل المهمة
            <span class="text-brand">.</span>
        </h1>

        <p class="mt-2 text-sm text-app-muted">
            حدّث تفاصيل المهمة وأولويتها وحالتها والمشروع المرتبطة به.
        </p>

    </section>


    {{-- Errors --}}
    @if($errors->any())
        <div class="rounded-2xl border border-rose-500/20
                    bg-rose-500/10 p-4 text-sm text-rose-500">

            <p class="font-bold">
                <i class="fa-solid fa-circle-exclamation ml-1"></i>
                يرجى مراجعة البيانات
            </p>

            <ul class="mt-2 list-inside list-disc space-y-1 text-xs">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif


    <form action="{{ route('tasks.update', $task->id) }}"
          method="POST"
          class="grid grid-cols-1 items-start gap-5 lg:grid-cols-3">

        @csrf
        @method('PUT')


        {{-- Main fields --}}
        <div class="space-y-5 lg:col-span-2">


            {{-- Task details --}}
            <section class="surface-card p-5 sm:p-7">

                <div class="mb-6 flex items-center gap-3">

                    <div class="icon-tile">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </div>

                    <div>
                        <h2 class="font-black">تفاصيل المهمة</h2>
                        <p class="mt-1 text-xs text-app-muted">
                            المعلومات الأساسية للمهمة.
                        </p>
                    </div>

                </div>


                <label for="title" class="mb-2 block text-sm font-bold">
                    عنوان المهمة
                    <span class="text-rose-500">*</span>
                </label>

                <input
                    id="title"
                    name="title"
                    type="text"
                    value="{{ old('title', $task->title) }}"
                    maxlength="255"
                    required
                    autofocus
                    class="h-13 w-full rounded-xl border border-app-border
                           bg-app-bg px-4 text-sm text-app-text outline-none
                           transition focus:border-brand focus:ring-4
                           focus:ring-brand/10">


                <label for="description"
                       class="mb-2 mt-6 block text-sm font-bold">
                    وصف المهمة
                </label>

                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    maxlength="5000"
                    placeholder="اكتب تفاصيل المهمة..."
                    class="w-full resize-y rounded-xl border border-app-border
                           bg-app-bg p-4 text-sm leading-7 text-app-text
                           outline-none transition focus:border-brand
                           focus:ring-4 focus:ring-brand/10">{{ old('description', $task->description) }}</textarea>

            </section>


            {{-- Project and status --}}
            <section class="surface-card p-5 sm:p-7">

                <div class="mb-6 flex items-center gap-3">

                    <div class="icon-tile bg-sky-500/10 text-sky-500">
                        <i class="fa-solid fa-folder-open"></i>
                    </div>

                    <div>
                        <h2 class="font-black">تنظيم المهمة</h2>
                        <p class="mt-1 text-xs text-app-muted">
                            يمكنك نقل المهمة إلى مشروع آخر تملكه.
                        </p>
                    </div>

                </div>


                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div>

                        <label for="project_id"
                               class="mb-2 block text-sm font-bold">
                            المشروع
                        </label>

                        <select
                            id="project_id"
                            name="project_id"
                            required
                            class="h-12 w-full rounded-xl border border-app-border
                                   bg-app-bg px-3 text-sm text-app-text outline-none
                                   focus:border-brand focus:ring-4 focus:ring-brand/10">

                            @foreach($projects as $project)

                                <option
                                    value="{{ $project->id }}"
                                    @selected((string) old('project_id', $task->project_id) === (string) $project->id)>

                                    {{ $project->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>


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
                                @selected(old('status', $task->status) === 'pending')>
                                قيد الانتظار
                            </option>

                            <option value="in_progress"
                                @selected(old('status', $task->status) === 'in_progress')>
                                قيد التنفيذ
                            </option>

                            <option value="completed"
                                @selected(old('status', $task->status) === 'completed')>
                                مكتملة
                            </option>

                        </select>

                    </div>

                </div>

            </section>


            {{-- Due date --}}
            <section class="surface-card p-5 sm:p-7">
                <div class="mb-5">
                    <h2 class="font-black">موعد التسليم</h2>
                    <p class="mt-1 text-sm text-app-muted">حدد الموعد النهائي لإنجاز المهمة (اختياري).</p>
                </div>

                <input
                    id="due_date"
                    name="due_date"
                    type="date"
                    value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}"
                    class="h-12 w-full rounded-xl border border-app-border
                           bg-app-bg px-4 text-sm text-app-text outline-none
                           transition focus:border-brand focus:ring-4 focus:ring-brand/10">

                @error('due_date')
                    <p class="mt-2 text-xs text-rose-500">{{ $message }}</p>
                @enderror
            </section>
            {{-- Priority --}}
            <section class="surface-card p-5 sm:p-7">

                <p class="section-label">TASK PRIORITY</p>

                <h2 class="mt-2 font-black">
                    مستوى الأولوية
                </h2>

                <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-3">


                    <label class="cursor-pointer">

                        <input
                            type="radio"
                            name="priority"
                            value="high"
                            class="peer sr-only"
                            @checked(old('priority', $task->priority) === 'high')>

                        <div class="rounded-2xl border border-app-border
                                    bg-app-bg p-4 transition
                                    peer-checked:border-rose-500
                                    peer-checked:bg-rose-500/5">

                            <i class="fa-solid fa-angles-up text-xl text-rose-500"></i>

                            <p class="mt-3 text-sm font-bold">عالية</p>

                            <p class="mt-1 text-[10px] text-app-muted">
                                تحتاج اهتمامًا سريعًا
                            </p>

                        </div>

                    </label>


                    <label class="cursor-pointer">

                        <input
                            type="radio"
                            name="priority"
                            value="medium"
                            class="peer sr-only"
                            @checked(old('priority', $task->priority) === 'medium')>

                        <div class="rounded-2xl border border-app-border
                                    bg-app-bg p-4 transition
                                    peer-checked:border-amber-500
                                    peer-checked:bg-amber-500/5">

                            <i class="fa-solid fa-equals text-xl text-amber-500"></i>

                            <p class="mt-3 text-sm font-bold">متوسطة</p>

                            <p class="mt-1 text-[10px] text-app-muted">
                                أولوية اعتيادية
                            </p>

                        </div>

                    </label>


                    <label class="cursor-pointer">

                        <input
                            type="radio"
                            name="priority"
                            value="low"
                            class="peer sr-only"
                            @checked(old('priority', $task->priority) === 'low')>

                        <div class="rounded-2xl border border-app-border
                                    bg-app-bg p-4 transition
                                    peer-checked:border-sky-500
                                    peer-checked:bg-sky-500/5">

                            <i class="fa-solid fa-angles-down text-xl text-sky-500"></i>

                            <p class="mt-3 text-sm font-bold">منخفضة</p>

                            <p class="mt-1 text-[10px] text-app-muted">
                                يمكن إنجازها لاحقًا
                            </p>

                        </div>

                    </label>

                </div>

            </section>


            {{-- Categories --}}
            <section class="surface-card p-5 sm:p-7">

                <div class="mb-5 flex items-center gap-3">

                    <div class="icon-tile bg-amber-500/10 text-amber-500">
                        <i class="fa-solid fa-tags"></i>
                    </div>

                    <div>
                        <h2 class="font-black">تصنيفات المهمة</h2>
                        <p class="mt-1 text-xs text-app-muted">
                            حدّث التصنيفات المرتبطة بالمهمة.
                        </p>
                    </div>

                </div>


                @php
                    $selectedCategories = array_map(
                        'intval',
                        old('categories', $task->categories->pluck('id')->all())
                    );
                @endphp


                @if($categories->isNotEmpty())

                    <div class="flex flex-wrap gap-2">

                        @foreach($categories as $category)

                            <label class="cursor-pointer">

                                <input
                                    type="checkbox"
                                    name="categories[]"
                                    value="{{ $category->id }}"
                                    class="peer sr-only"
                                    @checked(in_array($category->id, $selectedCategories, true))>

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

                    <p class="rounded-xl border border-dashed
                              border-app-border p-5 text-center
                              text-xs text-app-muted">

                        لا توجد تصنيفات متاحة حاليًا.

                    </p>

                @endif

            </section>


            {{-- Actions --}}
            <div class="flex flex-wrap justify-end gap-3">

                <a href="{{ route('projects.show', $task->project_id) }}"
                   class="rounded-xl border border-app-border
                          px-5 py-3.5 text-sm font-bold
                          text-app-muted transition hover:bg-app-bg">

                    إلغاء

                </a>


                <button
                    type="submit"
                    class="inline-flex items-center gap-2 rounded-xl
                           bg-brand px-7 py-3.5 text-sm font-bold
                           text-white brand-shadow transition
                           hover:brightness-110">

                    <i class="fa-solid fa-floppy-disk"></i>
                    حفظ التعديلات

                </button>

            </div>

        </div>


        {{-- Side information --}}
        <aside class="space-y-5 lg:sticky lg:top-28">

            <div class="surface-card p-5">

                <p class="section-label">TASK INFORMATION</p>

                <div class="mt-5">

                    <p class="text-xs text-app-muted">رقم المهمة</p>

                    <p class="mt-1 text-2xl font-black">
                        #{{ $task->id }}
                    </p>

                </div>


                <div class="mt-5 border-t border-app-border pt-4">

                    <p class="text-xs text-app-muted">
                        تاريخ الإنشاء
                    </p>

                    <p class="mt-2 text-sm font-bold">
                        {{ $task->created_at->format('Y/m/d') }}
                    </p>

                </div>


                <div class="mt-5 border-t border-app-border pt-4">

                    <p class="text-xs text-app-muted">
                        المشروع الحالي
                    </p>

                    <p class="mt-2 break-words text-sm font-bold">
                        {{ $task->project->name }}
                    </p>

                </div>

            </div>


            <div class="rounded-2xl bg-[#24213D] p-5 text-white">

                <i class="fa-solid fa-lightbulb text-xl text-[#B6ACFF]"></i>

                <h3 class="mt-4 font-black">
                    تحديث واحد يصنع فرقًا
                </h3>

                <p class="mt-2 text-xs leading-7 text-white/60">
                    حافظ على وصف المهمة وحالتها وأولويتها محدثة،
                    حتى تعكس لوحتك واقع تقدمك.
                </p>

            </div>

        </aside>

    </form>

</div>

@endsection
