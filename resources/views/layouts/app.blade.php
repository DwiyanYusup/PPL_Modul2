<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Modul 2 | Administrator')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">

    <div class="min-h-screen md:flex">

        <!-- Sidebar -->
        <aside class="w-full bg-slate-900 text-white md:min-h-screen md:w-64">
            <div class="border-b border-slate-700 px-6 py-6">
                <h1 class="text-xl font-bold">ARAYA BUSINESS HUB</h1>
                <p class="mt-1 text-sm text-slate-400">Modul 2 · Administrator</p>
            </div>

            <nav class="space-y-2 p-4">
                <a href="{{ route('dashboard') }}"
                   class="block rounded-lg px-4 py-3 text-sm font-medium transition hover:bg-slate-800">
                    Dashboard
                </a>

                <a href="{{ route('unit-usaha.index') }}"
                   class="block rounded-lg px-4 py-3 text-sm font-medium transition hover:bg-slate-800">
                    Unit Usaha
                </a>
            </nav>

            <div class="border-t border-slate-700 px-6 py-4">
                <p class="text-xs text-slate-400">Administrator</p>
                <p class="mt-1 text-sm font-medium">Modul Pengelolaan</p>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="min-w-0 flex-1">
            <header class="border-b border-slate-200 bg-white px-6 py-5">
                <h2 class="text-lg font-semibold">
                    @yield('page-heading', 'Dashboard')
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Sistem pengelolaan unit usaha
                </p>
            </header>

            <section class="p-6 lg:p-8">
                @yield('content')
            </section>
        </main>

    </div>

</body>
</html>
