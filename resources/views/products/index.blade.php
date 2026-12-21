@extends('layouts.app')

@section('content')
    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-[1.5rem] bg-walnut-900 px-5 py-8 text-white shadow-soft sm:rounded-[2rem] sm:px-10 sm:py-14">
        <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-clay-500/25 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-32 left-1/3 h-72 w-72 rounded-full bg-walnut-400/20 blur-3xl" aria-hidden="true"></div>

        <div class="relative max-w-2xl">
            <p class="eyebrow !text-clay-200">WebAR · Furniture UMKM Indonesia</p>
            <h1 class="mt-3 font-display text-[1.9rem] font-semibold leading-[1.12] tracking-tight sm:text-5xl sm:leading-[1.08]">
                Bayangkan furnitur itu,<br><span class="italic text-clay-200">langsung di ruangan Anda.</span>
            </h1>
            <p class="mt-4 max-w-xl text-sm leading-relaxed text-walnut-100/85 sm:text-base">
                Putar produk dalam 3D, lalu tempatkan pada skala sebenarnya dengan tombol AR di HP Anda —
                tanpa instalasi aplikasi. Setelah mencoba, bagikan pengalaman Anda lewat kuesioner singkat.
            </p>

            <form method="GET" action="{{ route('home') }}" class="mt-7 flex max-w-xl items-center gap-1.5 rounded-full bg-white p-1.5 shadow-lg ring-1 ring-black/5 focus-within:ring-2 focus-within:ring-clay-400 sm:gap-2">
                <svg class="ml-2.5 hidden h-5 w-5 shrink-0 text-walnut-400 min-[400px]:block" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 110-15 7.5 7.5 0 010 15z"/></svg>
                <input type="search" name="search" value="{{ $search }}"
                       placeholder="Cari sofa, meja, kursi, atau nama UMKM…"
                       class="min-w-0 flex-1 bg-transparent text-base text-stone-800 outline-none placeholder:text-stone-400 sm:text-sm"
                       aria-label="Cari produk atau UMKM">
                @if ($search !== '')
                    <a href="{{ route('home') }}" class="shrink-0 rounded-full px-2 py-2 text-xs font-semibold text-walnut-600 hover:bg-walnut-50 sm:px-3">Reset</a>
                @endif
                <button type="submit" class="btn-clay shrink-0 !px-4 sm:!px-5">Cari</button>
            </form>

            <ul class="mt-8 flex flex-wrap gap-x-6 gap-y-2 text-xs font-medium text-walnut-100/90">
                <li class="flex items-center gap-1.5">
                    <svg class="h-4 w-4 text-clay-300" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2.5l8 4.5v10l-8 4.5-8-4.5V7l8-4.5zM4 7l8 4.5L20 7m-8 4.5v10"/></svg>
                    Skala AR 1:1 sesuai ukuran asli
                </li>
                <li class="flex items-center gap-1.5">
                    <svg class="h-4 w-4 text-clay-300" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Tanpa unduh aplikasi
                </li>
                <li class="flex items-center gap-1.5">
                    <svg class="h-4 w-4 text-clay-300" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5A2.25 2.25 0 008.25 22.5h7.5A2.25 2.25 0 0018 20.25V3.75A2.25 2.25 0 0015.75 1.5H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3"/></svg>
                    Android Chrome &amp; iOS Safari
                </li>
            </ul>
        </div>
    </section>

    {{-- Result meta --}}
    <div class="mt-8 flex flex-wrap items-end justify-between gap-2">
        <div>
            <h2 class="font-display text-2xl font-semibold text-walnut-900">
                {{ $search !== '' ? 'Hasil pencarian' : 'Koleksi pilihan' }}
            </h2>
            @if ($search !== '')
                <p class="mt-1 text-sm text-stone-500">
                    Menampilkan produk untuk “<span class="font-medium text-walnut-800">{{ $search }}</span>”
                </p>
            @endif
        </div>
        <p class="text-sm text-stone-500">{{ $products->total() }} produk</p>
    </div>

    @if ($products->isEmpty())
        <div class="card mt-5 px-6 py-14 text-center">
            <svg class="mx-auto h-10 w-10 text-walnut-300" fill="none" viewBox="0 0 24 24" stroke-width="1.4" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 110-15 7.5 7.5 0 010 15z"/></svg>
            <p class="mt-3 font-medium text-walnut-900">Belum ada produk yang cocok</p>
            <p class="mt-1 text-sm text-stone-500">Coba kata kunci lain, atau lihat seluruh katalog.</p>
            <a href="{{ route('home') }}" class="btn-walnut mt-5">Lihat semua produk</a>
        </div>
    @else
        <div class="mt-5 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($products as $product)
                <article class="group card flex flex-col overflow-hidden transition duration-300 hover:-translate-y-1 hover:shadow-lift">
                    <a href="{{ route('products.show', $product) }}" class="relative block overflow-hidden" aria-label="Lihat {{ $product->name }}">
                        @if ($product->thumbnail_url)
                            <img src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}"
                                 class="aspect-[4/3] w-full bg-sand object-cover transition duration-700 group-hover:scale-[1.06]" loading="lazy">
                        @else
                            <div class="flex aspect-[4/3] w-full items-center justify-center bg-sand text-sm text-walnut-400">Tanpa foto</div>
                        @endif
                        <span class="absolute left-3 top-3 max-w-[80%] truncate rounded-full bg-walnut-950/70 px-3 py-1 text-[11px] font-semibold text-white backdrop-blur-sm">
                            {{ $product->umkm_name }}
                        </span>
                        <span class="absolute bottom-3 right-3 rounded-full bg-white/90 px-2.5 py-1 text-[11px] font-bold text-clay-700 shadow-sm backdrop-blur-sm">
                            3D · AR
                        </span>
                    </a>

                    <div class="flex flex-1 flex-col p-5">
                        <h3 class="font-display text-lg font-semibold leading-snug text-walnut-950">
                            <a class="transition hover:text-clay-700" href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
                        </h3>
                        <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-stone-500">
                            <svg class="h-3.5 w-3.5 text-walnut-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12h18m0 0l-3.5-3.5M21 12l-3.5 3.5M3 12l3.5-3.5M3 12l3.5 3.5"/></svg>
                            {{ $product->dimensions }}
                        </p>
                        <p class="mt-3 font-display text-xl font-semibold text-walnut-900">
                            Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                        </p>

                        <div class="mt-auto flex items-center gap-2 pt-5">
                            <a href="{{ route('products.show', $product) }}" class="btn-walnut flex-1 !px-3">
                                Lihat 3D / AR
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                            </a>
                            <a href="{{ $product->whatsapp_url }}" target="_blank" rel="noopener" title="Hubungi UMKM via WhatsApp"
                               class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-emerald-600/40 text-emerald-700 transition hover:bg-emerald-600 hover:text-white" aria-label="Hubungi {{ $product->umkm_name }} via WhatsApp">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-8 flex max-w-full justify-center overflow-x-auto px-1 pb-1 [&_nav]:shrink-0 [&_nav]:shadow-sm">
            {{ $products->links() }}
        </div>
    @endif

    {{-- Research strip --}}
    <section class="card mt-10 flex flex-col items-start justify-between gap-4 bg-gradient-to-br from-white to-sand p-6 sm:flex-row sm:items-center sm:p-8">
        <div class="max-w-xl">
            <p class="eyebrow">Bagian dari penelitian</p>
            <h2 class="mt-1.5 font-display text-xl font-semibold text-walnut-950">Sudah mencoba AR di salah satu produk?</h2>
            <p class="mt-1 text-sm leading-relaxed text-stone-600">
                Jawaban Anda membantu kami memahami bagaimana AR memengaruhi pengalaman konsumen dan minat beli.
            </p>
        </div>
        <a href="{{ route('survey.create') }}" class="btn-clay shrink-0">
            Isi kuesioner (±2 menit)
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
        </a>
    </section>
@endsection
