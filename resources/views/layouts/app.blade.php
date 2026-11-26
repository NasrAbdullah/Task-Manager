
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
    <link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen">

    <div id="sidebarOverlay"
        class="hidden fixed inset-0 z-40
        bg-black/60 backdrop-blur-sm lg:hidden">
    </div>

    <div class="min-h-screen lg:flex">

        @include('components.sidebar')

        <div class="min-w-0 flex-1">

            @include('components.header')

            <main class="p-5 md:p-8">
                @yield('content')
            </main>

        </div>

    </div>

</body>
</html>
