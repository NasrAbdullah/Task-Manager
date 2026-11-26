
@extends('layouts.app')

@section('title', 'تعديل المشروع | TASKFLOW')

@section('content')

<div class="mx-auto max-w-[1050px] space-y-7">

    {{-- Heading --}}
    <section>
        <div class="mb-3 flex items-center gap-2 text-xs">
            <a href="{{ route('projects.index') }}"
               class="text-app-muted hover:text-brand">المشاريع</a>

            <i class="fa-solid fa-chevron-left text-[9px] text-app-muted"></i>

            <a href="{{ route('projects.show', $project->id) }}"
               class="max-w-40 truncate text-app-muted hover:text-brand">
                {{ $project->name }}
            </a>

            <i class="fa-solid fa-chevron-left text-[9px] text-app-muted"></i>

            <span class="font-semibold text-brand">تعديل</span>
        </div>

        <p class="section-label mb-2">EDIT PROJECT</p>

        <h1 class="text-3xl font-black tracking-tight">
            تعديل المشروع
            <span class="text-brand">.</span>
        </h1>

        <p class="mt-2 text-sm text-app-muted">
            حدّث معلومات مشروعك وحالته مع الحفاظ على جميع مهامه.
        </p>
    </section>


    {{-- Validation errors --}}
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


    <form action="{{ route('projects.update', $project->id) }}"
          method="POST"
          class="grid grid-cols-1 gap-5 lg:grid-cols-3">

        @csrf
        @method('PUT')


        {{-- Main form --}}
        <div class="space-y-5 lg:col-span-2">

            <section class="surface-card p-5 sm:p-7">

                <div class="mb-7 flex items-center gap-3">

                    <div class="icon-tile">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </div>

                    <div>
                        <h2 class="font-black">معلومات المشروع</h2>
                        <p class="mt-1 text-xs text-app-muted">
                            عدّل الاسم والوصف حسب تطور المشروع.
                        </p>
                    </div>

                </div>


                <div>
                    <label for="name" class="mb-2 block text-sm font-bold">
                        اسم المشروع
                        <span class="text-rose-500">*</span>
                    </label>

                    <input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name', $project->name) }}"
                        maxlength="255"
                        required
                        autofocus
                        class="h-13 w-full rounded-xl border border-app-border
                               bg-app-bg px-4 text-sm text-app-text outline-none
                               transition focus:border-brand focus:ring-4
                               focus:ring-brand/10">
                </div>


                <div class="mt-6">
                    <label for="description"
                           class="mb-2 block text-sm font-bold">
                        وصف المشروع
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="6"
                        maxlength="5000"
                        placeholder="اكتب وصف المشروع..."
                        class="w-full resize-y rounded-xl border border-app-border
                               bg-app-bg p-4 text-sm leading-7 text-app-text
                               outline-none transition focus:border-brand
                               focus:ring-4 focus:ring-brand/10">{{ old('description', $project->description) }}</textarea>
                </div>

            </section>


            {{-- Status --}}
            <section class="surface-card p-5 sm:p-7">

                <p class="section-label">PROJECT STATUS</p>

                <h2 class="mt-2 font-black">
                    حالة المشروع
                </h2>

                <p class="mt-1 text-xs text-app-muted">
                    حدّث الحالة وفق وضع العمل الحالي.
                </p>


                <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-3">

                    <label class="cursor-pointer">
                        <input type="radio" name="status" value="active"
                               class="peer sr-only"
                               @checked(old('status', $project->status) === 'active')>

                        <div class="rounded-2xl border border-app-border
                                    bg-app-bg p-4 transition
                                    peer-checked:border-emerald-500
                                    peer-checked:bg-emerald-500/5">

                            <i class="fa-solid fa-circle-play text-xl text-emerald-500"></i>

                            <p class="mt-3 text-sm font-bold">نشط</p>
                            <p class="mt-1 text-[10px] text-app-muted">
                                المشروع قيد العمل
                            </p>

                        </div>
                    </label>


                    <label class="cursor-pointer">
                        <input type="radio" name="status" value="on_hold"
                               class="peer sr-only"
                               @checked(old('status', $project->status) === 'on_hold')>

                        <div class="rounded-2xl border border-app-border
                                    bg-app-bg p-4 transition
                                    peer-checked:border-amber-500
                                    peer-checked:bg-amber-500/5">

                            <i class="fa-solid fa-pause text-xl text-amber-500"></i>

                            <p class="mt-3 text-sm font-bold">متوقف مؤقتًا</p>
                            <p class="mt-1 text-[10px] text-app-muted">
                                العمل متوقف حاليًا
                            </p>

                        </div>
                    </label>


                    <label class="cursor-pointer">
                        <input type="radio" name="status" value="completed"
                               class="peer sr-only"
                               @checked(old('status', $project->status) === 'completed')>

                        <div class="rounded-2xl border border-app-border
                                    bg-app-bg p-4 transition
                                    peer-checked:border-sky-500
                                    peer-checked:bg-sky-500/5">

                            <i class="fa-solid fa-circle-check text-xl text-sky-500"></i>

                            <p class="mt-3 text-sm font-bold">مكتمل</p>
                            <p class="mt-1 text-[10px] text-app-muted">
                                انتهى العمل بالمشروع
                            </p>

                        </div>
                    </label>
                    

                </div>

            </section>


            {{-- Actions --}}
            <div class="flex flex-wrap justify-end gap-3">

                <a href="{{ route('projects.show', $project->id) }}"
                   class="rounded-xl border border-app-border
                          px-5 py-3.5 text-sm font-bold text-app-muted
                          transition hover:bg-app-bg">
                    إلغاء
                </a>

                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl
                               bg-brand px-7 py-3.5 text-sm font-bold
                               text-white brand-shadow transition
                               hover:brightness-110">

                    <i class="fa-solid fa-floppy-disk"></i>
                    حفظ التعديلات

                </button>

            </div>

        </div>


        {{-- Side panel --}}
        <aside class="space-y-5 lg:sticky lg:top-28">

            <div class="surface-card p-5">

                <div class="icon-tile h-12 w-12 rounded-2xl">
                    <i class="fa-solid fa-folder-open text-lg"></i>
                </div>

                <p class="section-label mt-5">PROJECT ID</p>

                <h3 class="mt-1 text-2xl font-black">
                    #{{ $project->id }}
                </h3>

                <div class="mt-5 border-t border-app-border pt-4">

                    <p class="text-xs text-app-muted">
                        تاريخ الإنشاء
                    </p>

                    <p class="mt-2 text-sm font-bold">
                        {{ $project->created_at->format('Y/m/d') }}
                    </p>

                </div>

            </div>


            <div class="rounded-2xl bg-[#24213D] p-5 text-white">

                <i class="fa-solid fa-lightbulb text-xl text-[#B6ACFF]"></i>

                <h3 class="mt-4 font-black">
                    حافظ على وضوح مشروعك
                </h3>

                <p class="mt-2 text-xs leading-7 text-white/60">
                    تعديل الاسم أو الوصف أو الحالة لن يحذف مهام المشروع
                    أو تصنيفاته.
                </p>

            </div>

        </aside>

    </form>

</div>

@endsection
