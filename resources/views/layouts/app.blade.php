<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'FurniAR UMKM' }} — FurniAR UMKM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col overflow-x-clip">
    <header class="sticky top-0 z-40 border-b border-walnut-900/10 bg-cream/85 backdrop-blur-md">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-2 px-4 py-2.5 sm:gap-3 sm:px-6 sm:py-3 lg:px-8">
            <a href="{{ route('home') }}" class="group flex min-w-0 items-center gap-2.5 sm:gap-3" aria-label="FurniAR UMKM — ke katalog">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-walnut-800 font-display text-lg font-semibold text-cream shadow-sm transition group-hover:bg-walnut-700 sm:h-10 sm:w-10 sm:rounded-2xl sm:text-xl">
                    F<span class="text-clay-300">.</span>
                </span>
                <span class="hidden leading-tight min-[400px]:block">
                    <span class="block whitespace-nowrap font-display text-base font-semibold tracking-tight text-walnut-900 sm:text-lg">FurniAR <span class="italic text-clay-600">UMKM</span></span>
                    <span class="hidden text-[11px] font-medium uppercase tracking-[0.18em] text-walnut-500 sm:block">Lihat sebelum membeli</span>
                </span>
            </a>

            <nav class="flex shrink-0 items-center gap-1 text-[13px] font-medium sm:gap-2 sm:text-sm" aria-label="Navigasi utama">
                @php
                    $nav = [
                        ['label' => 'Katalog', 'url' => route('home'), 'active' => request()->routeIs('home') || request()->routeIs('products.show')],
                        ['label' => 'Denah AR', 'url' => route('editor.index'), 'active' => request()->routeIs('editor.*')],
                        ['label' => 'Kuesioner', 'url' => route('survey.create'), 'active' => request()->routeIs('survey.*')],
                        ['label' => auth()->check() ? 'Dashboard' : 'Admin', 'url' => auth()->check() ? route('admin.products.index') : route('login'), 'active' => request()->routeIs('admin.*')],
                    ];
                @endphp
                @foreach ($nav as $item)
                    <a href="{{ $item['url'] }}"
                       @class([
                           'rounded-full px-2.5 py-2 transition sm:px-4 sm:py-1.5',
                           'bg-walnut-800 text-white shadow-sm' => $item['active'],
                           'text-walnut-700 hover:bg-walnut-900/5 hover:text-walnut-900' => ! $item['active'],
                       ])>
                        {{ $item['label'] }}
                    </a>
                @endforeach
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-full px-2.5 py-2 font-medium text-red-700 transition hover:bg-red-50 sm:px-4 sm:py-1.5">Keluar</button>
                    </form>
                @endauth
            </nav>
        </div>
    </header>

    <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 sm:py-10 lg:px-8">
        @if (session('success'))
            <div class="mb-6 flex items-start gap-3 rounded-2xl bg-emerald-50 px-4 py-3.5 text-sm text-emerald-900 shadow-sm ring-1 ring-emerald-600/20" role="status">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 flex items-start gap-3 rounded-2xl bg-red-50 px-4 py-3.5 text-sm text-red-900 shadow-sm ring-1 ring-red-600/20" role="alert">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008M10.29 3.86L1.82 18a2.25 2.25 0 002.09 3.36h16.18A2.25 2.25 0 0022.18 18L13.71 3.86a2.25 2.25 0 00-3.42 0z"/></svg>
                <div>
                    <p class="font-semibold">Mohon periksa kembali jawaban Anda:</p>
                    <ul class="mt-1 list-disc space-y-0.5 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-walnut-950 text-walnut-100">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-10 sm:px-6 md:grid-cols-[1.4fr_1fr_1fr] lg:px-8">
            <div>
                <p class="font-display text-xl font-semibold text-white">FurniAR <span class="italic text-clay-300">UMKM</span></p>
                <p class="mt-2 max-w-sm text-sm leading-relaxed text-walnut-200/80">
                    Katalog WebAR furniture UMKM — lihat produk dalam 3D berskala nyata di ruangan Anda,
                    langsung dari browser, tanpa instalasi aplikasi.
                </p>
            </div>
            <nav aria-label="Tautan">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-walnut-300">Jelajahi</p>
                <ul class="mt-3 space-y-2 text-sm">
                    <li><a class="hover:text-white" href="{{ route('home') }}">Katalog produk</a></li>
                    <li><a class="hover:text-white" href="{{ route('survey.create') }}">Kuesioner penelitian</a></li>
                    <li><a class="hover:text-white" href="{{ route('admin.products.index') }}">Kelola produk</a></li>
                </ul>
            </nav>
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-walnut-300">Untuk peneliti</p>
                <p class="mt-3 text-sm leading-relaxed text-walnut-200/80">
                    Data kuesioner dapat diunduh sebagai CSV untuk analisis SEM-PLS melalui halaman Admin.
                </p>
            </div>
        </div>
        <div class="border-t border-white/10">
            <div class="mx-auto max-w-7xl px-4 py-4 text-xs text-walnut-300/70 sm:px-6 lg:px-8">
                Model 3D dummy: vinish.dev (CC BY 4.0). Ganti dengan model .glb/.usdz produk asli lewat halaman Admin.
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
