
@extends('layouts.app')

@section('title', 'مشروع جديد | TASKFLOW')

@section('content')

<div class="mx-auto max-w-[1150px] space-y-7">


    {{-- Heading --}}
    <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">

        <div>

            <div class="mb-3 flex items-center gap-2">

                <a href="{{ route('projects.index') }}"
                   class="text-xs text-app-muted hover:text-brand">
                    المشاريع
                </a>

                <i class="fa-solid fa-chevron-left text-[9px] text-app-muted"></i>

                <span class="text-xs font-semibold text-brand">
                    مشروع جديد
                </span>

            </div>

            <p class="section-label mb-2">
                CREATE YOUR NEXT PROJECT
            </p>

            <h1 class="text-3xl font-black tracking-tight">
                لنبدأ مشروعًا جديدًا
                <span class="text-brand">.</span>
            </h1>

            <p class="mt-2 text-sm leading-7 text-app-muted">
                حدد فكرة مشروعك وأضف وصفه واختر حالته للبدء بتنظيم العمل.
            </p>

        </div>


        <a href="{{ route('projects.index') }}"
           class="inline-flex items-center gap-2 self-start
                  rounded-xl border border-app-border bg-app-surface
                  px-4 py-3 text-xs font-bold text-app-muted
                  transition hover:border-brand hover:text-brand sm:self-auto">

            <i class="fa-solid fa-arrow-right"></i>

            العودة للمشاريع

        </a>

    </section>


    {{-- Validation errors --}}
    @if($errors->any())

        <div class="rounded-2xl border border-rose-500/20
                    bg-rose-500/10 p-4">

            <div class="flex items-center gap-2 text-sm font-bold text-rose-500">

                <i class="fa-solid fa-circle-exclamation"></i>

                تعذر إنشاء المشروع. يرجى مراجعة البيانات.

            </div>

            <ul class="mt-3 space-y-1 text-xs leading-6 text-rose-500">

                @foreach($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif


    <form action="{{ route('projects.store') }}"
          method="POST"
          class="grid grid-cols-1 items-start gap-5 lg:grid-cols-3">

        @csrf


        {{-- Main form --}}
        <div class="space-y-5 lg:col-span-2">


            {{-- Basic information --}}
            <section class="surface-card p-5 sm:p-7">

                <div class="mb-7 flex items-center gap-3">

                    <div class="icon-tile">
                        <i class="fa-solid fa-pen-to-square text-lg"></i>
                    </div>

                    <div>

                        <h2 class="font-black">
                            المعلومات الأساسية
                        </h2>

                        <p class="mt-1 text-xs text-app-muted">
                            أعطِ مشروعك اسمًا واضحًا يميّزه.
                        </p>

                    </div>

                </div>


                {{-- Project name --}}
                <div>

                    <div class="mb-2 flex items-center justify-between gap-2">

                        <label for="projectNameInput"
                               class="text-sm font-bold">

                            اسم المشروع

                            <span class="text-rose-500">*</span>

                        </label>

                        <span id="projectNameCount"
                              class="text-[10px] text-app-muted">
                            0 / 255
                        </span>

                    </div>


                    <input
                        id="projectNameInput"
                        name="name"
                        type="text"
                        value="{{ old('name') }}"
                        maxlength="255"
                        required
                        autofocus
                        placeholder="مثال: تطوير منصة إدارة المهام"
                        class="h-13 w-full rounded-xl border border-app-border
                               bg-app-bg px-4 text-sm text-app-text outline-none
                               transition placeholder:text-app-muted
                               focus:border-brand focus:ring-4 focus:ring-brand/10">


                    @error('name')
                        <p class="mt-2 text-xs text-rose-500">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- Description --}}
                <div class="mt-6">

                    <div class="mb-2 flex items-center justify-between gap-2">

                        <label for="projectDescriptionInput"
                               class="text-sm font-bold">
                            وصف المشروع
                        </label>

                        <span class="text-[10px] text-app-muted">
                            اختياري
                        </span>

                    </div>


                    <textarea
                        id="projectDescriptionInput"
                        name="description"
                        rows="6"
                        maxlength="5000"
                        placeholder="ما فكرة المشروع؟ ما الذي تريد تحقيقه؟ اكتب نبذة تساعدك على تذكر رؤيتك..."
                        class="w-full resize-y rounded-xl border border-app-border
                               bg-app-bg p-4 text-sm leading-7 text-app-text
                               outline-none transition placeholder:text-app-muted
                               focus:border-brand focus:ring-4 focus:ring-brand/10">{{ old('description') }}</textarea>


                    @error('description')
                        <p class="mt-2 text-xs text-rose-500">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

            </section>


            {{-- Project status --}}
            <section class="surface-card p-5 sm:p-7">

                <div class="mb-6">

                    <p class="section-label">
                        PROJECT STATUS
                    </p>

                    <h2 class="mt-2 font-black">
                        ما حالة المشروع الآن؟
                    </h2>

                    <p class="mt-1 text-xs text-app-muted">
                        يمكنك تغييرها لاحقًا من لوحة إدارة المشاريع.
                    </p>

                </div>


                <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">


                    {{-- Active --}}
                    <label class="cursor-pointer">

                        <input
                            type="radio"
                            name="status"
                            value="active"
                            class="peer sr-only"
                            @checked(old('status', 'active') === 'active')>


                        <div class="rounded-2xl border border-app-border
                                    bg-app-bg p-4 transition
                                    peer-checked:border-emerald-500
                                    peer-checked:bg-emerald-500/5
                                    hover:border-emerald-500/50">

                            <div class="mb-4 flex items-center justify-between">

                                <i class="fa-solid fa-circle-play
                                          text-xl text-emerald-500">
                                </i>

                                <span class="h-4 w-4 rounded-full border
                                             border-app-border
                                             peer-checked:border-emerald-500">
                                </span>

                            </div>

                            <p class="text-sm font-bold">
                                نشط
                            </p>

                            <p class="mt-2 text-[10px] leading-5 text-app-muted">
                                المشروع قيد العمل.
                            </p>

                        </div>

                    </label>


                    {{-- On hold --}}
                    <label class="cursor-pointer">

                        <input
                            type="radio"
                            name="status"
                            value="on_hold"
                            class="peer sr-only"
                            @checked(old('status') === 'on_hold')>


                        <div class="rounded-2xl border border-app-border
                                    bg-app-bg p-4 transition
                                    peer-checked:border-amber-500
                                    peer-checked:bg-amber-500/5
                                    hover:border-amber-500/50">

                            <div class="mb-4 flex items-center justify-between">

                                <i class="fa-solid fa-pause
                                          text-xl text-amber-500">
                                </i>

                                <span class="h-4 w-4 rounded-full border
                                             border-app-border">
                                </span>

                            </div>

                            <p class="text-sm font-bold">
                                متوقف مؤقتًا
                            </p>

                            <p class="mt-2 text-[10px] leading-5 text-app-muted">
                                العمل متوقف لفترة.
                            </p>

                        </div>

                    </label>


                    {{-- Completed --}}
                    <label class="cursor-pointer">

                        <input
                            type="radio"
                            name="status"
                            value="completed"
                            class="peer sr-only"
                            @checked(old('status') === 'completed')>


                        <div class="rounded-2xl border border-app-border
                                    bg-app-bg p-4 transition
                                    peer-checked:border-sky-500
                                    peer-checked:bg-sky-500/5
                                    hover:border-sky-500/50">

                            <div class="mb-4 flex items-center justify-between">

                                <i class="fa-solid fa-circle-check
                                          text-xl text-sky-500">
                                </i>

                                <span class="h-4 w-4 rounded-full border
                                             border-app-border">
                                </span>

                            </div>

                            <p class="text-sm font-bold">
                                مكتمل
                            </p>

                            <p class="mt-2 text-[10px] leading-5 text-app-muted">
                                المشروع انتهى.
                            </p>

                        </div>

                    </label>


                </div>


                @error('status')
                    <p class="mt-3 text-xs text-rose-500">
                        {{ $message }}
                    </p>
                @enderror

            </section>


            {{-- Form buttons --}}
            <div class="flex flex-wrap items-center justify-end gap-3">

                <a href="{{ route('projects.index') }}"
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

                    <i class="fa-solid fa-folder-plus"></i>

                    إنشاء المشروع

                </button>

            </div>


        </div>


        {{-- Live preview and tips --}}
        <aside class="space-y-5 lg:sticky lg:top-28">


            {{-- Live Preview --}}
            <section class="surface-card overflow-hidden">

                <div class="border-b border-app-border p-5">

                    <p class="section-label">
                        LIVE PREVIEW
                    </p>

                    <h3 class="mt-2 font-black">
                        معاينة مشروعك
                    </h3>

                </div>


                <div class="p-5">

                    <div class="icon-tile h-14 w-14 rounded-2xl">

                        <i class="fa-solid fa-folder-open text-xl"></i>

                    </div>


                    <h4 id="projectNamePreview"
                        class="mt-5 break-words text-lg font-black leading-8">

                        {{ old('name') ?: 'اسم مشروعك هنا' }}

                    </h4>


                    <p id="projectDescriptionPreview"
                       class="mt-2 min-h-[70px] break-words
                              text-xs leading-7 text-app-muted">

                        {{ old('description') ?: 'سيظهر وصف مشروعك هنا عند كتابته.' }}

                    </p>


                    <div class="mt-5 border-t border-app-border pt-4">

                        <div class="flex items-center justify-between gap-2">

                            <span class="text-[10px] text-app-muted">
                                الحالة
                            </span>

                            <span id="projectStatusPreview"
                                  class="rounded-lg bg-emerald-500/10
                                         px-3 py-1.5 text-[10px]
                                         font-bold text-emerald-500">

                                نشط

                            </span>

                        </div>


                        <div class="mt-5">

                            <div class="mb-2 flex items-center justify-between">

                                <span class="text-[10px] text-app-muted">
                                    تقدم المشروع
                                </span>

                                <span class="text-xs font-black text-brand">
                                    0%
                                </span>

                            </div>

                            <div class="h-2 rounded-full bg-app-bg"></div>

                            <p class="mt-2 text-[10px] leading-5 text-app-muted">
                                ستُحسب نسبة الإنجاز بعد إضافة المهام وإكمالها.
                            </p>

                        </div>

                    </div>

                </div>

            </section>


            {{-- Tips --}}
            <section class="surface-card p-5">

                <div class="flex items-center gap-2">

                    <i class="fa-solid fa-lightbulb text-amber-500"></i>

                    <h3 class="text-sm font-black">
                        نصائح لبداية ناجحة
                    </h3>

                </div>


                <div class="mt-5 space-y-4">

                    <div class="flex gap-3">

                        <span class="flex h-7 w-7 shrink-0 items-center
                                     justify-center rounded-lg bg-brand-soft
                                     text-[10px] font-black text-brand">
                            01
                        </span>

                        <p class="text-xs leading-6 text-app-muted">
                            اختر اسمًا يلخص هدف المشروع.
                        </p>

                    </div>


                    <div class="flex gap-3">

                        <span class="flex h-7 w-7 shrink-0 items-center
                                     justify-center rounded-lg bg-brand-soft
                                     text-[10px] font-black text-brand">
                            02
                        </span>

                        <p class="text-xs leading-6 text-app-muted">
                            وضّح النتيجة التي تريد الوصول إليها.
                        </p>

                    </div>


                    <div class="flex gap-3">

                        <span class="flex h-7 w-7 shrink-0 items-center
                                     justify-center rounded-lg bg-brand-soft
                                     text-[10px] font-black text-brand">
                            03
                        </span>

                        <p class="text-xs leading-6 text-app-muted">
                            بعد الإنشاء، قسّم المشروع إلى مهام صغيرة.
                        </p>

                    </div>

                </div>

            </section>


            {{-- Security notice --}}
            <div class="rounded-2xl border border-app-border
                        bg-app-surface p-5">

                <div class="flex items-center gap-2 text-brand">

                    <i class="fa-solid fa-shield-halved"></i>

                    <span class="text-xs font-bold">
                        مساحة خاصة بك
                    </span>

                </div>

                <p class="mt-2 text-xs leading-6 text-app-muted">
                    سيُربط المشروع بحسابك تلقائيًا، ولن يظهر في حسابات المستخدمين الآخرين.
                </p>

            </div>


        </aside>

    </form>

</div>

@endsection
