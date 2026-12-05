<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - HikeMate</title>
    <script>
        (() => {
            const saved = localStorage.getItem('hikemate_theme');
            const isDark = saved ? saved === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.classList.toggle('dark', isDark);
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-900 transition-colors duration-200 dark:bg-[#041d11] dark:text-emerald-50">
    <div class="flex min-h-screen">
        @include('admin.layouts.sidebar')

        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Header --}}
            @include('admin.layouts.header')

            {{-- Konten --}}
            <main class="min-w-0 flex-1">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>

</html>