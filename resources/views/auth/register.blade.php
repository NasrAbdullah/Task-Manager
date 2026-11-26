@extends('layouts.guest')

@section('title', 'إنشاء حساب | TASKFLOW')

@section('auth-content')

<div class="mb-7">

    <p class="section-label mb-3">CREATE YOUR WORKSPACE</p>

    <h1 class="text-3xl font-black tracking-tight">
        ابدأ رحلتك معنا.
    </h1>

    <p class="mt-3 text-sm leading-7 text-app-muted">
        أنشئ حسابك واجعل تنظيم مهامك ومشاريعك أسهل.
    </p>

</div>


@if($errors->any())
    <div class="mb-5 rounded-xl border border-rose-500/20
                bg-rose-500/10 p-4 text-xs leading-6 text-rose-500">

        <i class="fa-solid fa-circle-exclamation ml-1"></i>

        {{ $errors->first() }}

    </div>
@endif


<form action="{{ route('register.store') }}" method="POST"
      class="space-y-4">

    @csrf


    {{-- Name --}}
    <div>

        <label for="name" class="mb-2 block text-sm font-bold">
            الاسم الكامل
        </label>

        <div class="relative">

            <i class="fa-regular fa-user absolute right-4
                      top-1/2 -translate-y-1/2 text-app-muted"></i>

            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name') }}"
                required
                autofocus
                autocomplete="name"
                maxlength="255"
                placeholder="أدخل اسمك"
                class="h-[52px] w-full rounded-xl border border-app-border
                       bg-app-bg pr-11 pl-4 text-sm text-app-text outline-none
                       transition placeholder:text-app-muted
                       focus:border-brand focus:ring-4 focus:ring-brand/10">

        </div>

    </div>


    {{-- Email --}}
    <div>

        <label for="email" class="mb-2 block text-sm font-bold">
            البريد الإلكتروني
        </label>

        <div class="relative">

            <i class="fa-regular fa-envelope absolute right-4
                      top-1/2 -translate-y-1/2 text-app-muted"></i>

            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                autocomplete="username"
                placeholder="name@example.com"
                class="h-[52px] w-full rounded-xl border border-app-border
                       bg-app-bg pr-11 pl-4 text-sm text-app-text outline-none
                       transition placeholder:text-app-muted
                       focus:border-brand focus:ring-4 focus:ring-brand/10">

        </div>

    </div>


    {{-- Password --}}
    <div>

        <label for="password" class="mb-2 block text-sm font-bold">
            كلمة المرور
        </label>

        <div class="relative">

            <i class="fa-solid fa-lock absolute right-4
                      top-1/2 -translate-y-1/2 text-app-muted"></i>

            <input
                id="password"
                name="password"
                type="password"
                required
                minlength="8"
                autocomplete="new-password"
                placeholder="8 أحرف على الأقل"
                class="h-[52px] w-full rounded-xl border border-app-border
                       bg-app-bg pr-11 pl-12 text-sm text-app-text outline-none
                       transition placeholder:text-app-muted
                       focus:border-brand focus:ring-4 focus:ring-brand/10">

            <button
                type="button"
                data-password-toggle="password"
                aria-label="إظهار كلمة المرور"
                class="absolute left-4 top-1/2 -translate-y-1/2
                       text-app-muted transition hover:text-brand">

                <i class="fa-regular fa-eye"></i>

            </button>

        </div>

    </div>


    {{-- Confirm Password --}}
    <div>

        <label for="password_confirmation"
               class="mb-2 block text-sm font-bold">
            تأكيد كلمة المرور
        </label>

        <div class="relative">

            <i class="fa-solid fa-shield-halved absolute right-4
                      top-1/2 -translate-y-1/2 text-app-muted"></i>

            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                required
                minlength="8"
                autocomplete="new-password"
                placeholder="أعد كتابة كلمة المرور"
                class="h-[52px] w-full rounded-xl border border-app-border
                       bg-app-bg pr-11 pl-12 text-sm text-app-text outline-none
                       transition placeholder:text-app-muted
                       focus:border-brand focus:ring-4 focus:ring-brand/10">

            <button
                type="button"
                data-password-toggle="password_confirmation"
                aria-label="إظهار تأكيد كلمة المرور"
                class="absolute left-4 top-1/2 -translate-y-1/2
                       text-app-muted transition hover:text-brand">

                <i class="fa-regular fa-eye"></i>

            </button>

        </div>

    </div>


    <p class="pt-1 text-[11px] leading-6 text-app-muted">
        بإنشاء حسابك ستُنشأ مساحة عمل شخصية مرتبطة بحسابك.
    </p>


    {{-- Submit --}}
    <button
        type="submit"
        class="flex h-[52px] w-full items-center justify-center gap-3
               rounded-xl bg-brand text-sm font-bold text-white
               brand-shadow transition hover:brightness-110">

        إنشاء الحساب

        <i class="fa-solid fa-arrow-left"></i>

    </button>

</form>


<div class="mt-7 border-t border-app-border pt-6 text-center">

    <p class="text-sm text-app-muted">

        لديك حساب بالفعل؟

        <a href="{{ route('login') }}"
           class="font-bold text-brand hover:underline">
            سجّل الدخول
        </a>

    </p>

</div>

@endsection
