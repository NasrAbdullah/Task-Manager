
@extends('layouts.guest')

@section('title', 'تسجيل الدخول | TASKFLOW')

@section('auth-content')

<div class="mb-8">

    <p class="section-label mb-3">WELCOME BACK</p>

    <h1 class="text-3xl font-black tracking-tight">
        أهلًا بعودتك!
    </h1>

    <p class="mt-3 text-sm leading-7 text-app-muted">
        سجّل الدخول إلى مساحتك وتابع إنجازاتك.
    </p>

</div>


@if(session('status'))
    <div class="mb-5 rounded-xl bg-emerald-500/10 p-3
                text-sm text-emerald-500">
        {{ session('status') }}
    </div>
@endif


@if($errors->any())
    <div class="mb-5 rounded-xl border border-rose-500/20
                bg-rose-500/10 p-4 text-xs leading-6 text-rose-500">

        <i class="fa-solid fa-circle-exclamation ml-1"></i>

        {{ $errors->first() }}

    </div>
@endif


<form action="{{ route('login.store') }}" method="POST"
      class="space-y-5">

    @csrf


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
                autofocus
                autocomplete="username"
                placeholder="name@example.com"
                class="h-13 w-full rounded-xl border border-app-border
                       bg-app-bg pr-11 pl-4 text-sm text-app-text
                       outline-none transition placeholder:text-app-muted
                       focus:border-brand focus:ring-4 focus:ring-brand/10">

        </div>

    </div>


    {{-- Password --}}
    <div>

        <div class="mb-2 flex items-center justify-between">

            <label for="password" class="text-sm font-bold">
                كلمة المرور
            </label>

        </div>

        <div class="relative">

            <i class="fa-solid fa-lock absolute right-4
                      top-1/2 -translate-y-1/2 text-app-muted"></i>

            <input
                id="password"
                name="password"
                type="password"
                required
                autocomplete="current-password"
                placeholder="أدخل كلمة المرور"
                class="h-13 w-full rounded-xl border border-app-border
                       bg-app-bg pr-11 pl-12 text-sm text-app-text
                       outline-none transition placeholder:text-app-muted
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


    {{-- Remember me --}}
    <label class="flex cursor-pointer items-center gap-2">

        <input
            type="checkbox"
            name="remember"
            value="1"
            class="h-4 w-4 rounded accent-brand">

        <span class="text-xs text-app-muted">
            تذكرني على هذا الجهاز
        </span>

    </label>


    {{-- Submit --}}
    <button
        type="submit"
        class="flex h-13 w-full items-center justify-center gap-3
               rounded-xl bg-brand text-sm font-bold text-white
               brand-shadow transition hover:brightness-110">

        تسجيل الدخول

        <i class="fa-solid fa-arrow-left"></i>

    </button>

</form>


<div class="mt-8 border-t border-app-border pt-6 text-center">

    <p class="text-sm text-app-muted">

        ليس لديك حساب بعد؟

        <a href="{{ route('register') }}"
           class="font-bold text-brand hover:underline">
            أنشئ حسابًا جديدًا
        </a>

    </p>

</div>

@endsection
