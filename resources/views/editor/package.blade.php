@extends('layouts.app')

@section('content')
    <a href="{{ route('editor.index') }}" class="inline-flex items-center gap-1.5 rounded-full bg-white px-3.5 py-1.5 text-sm font-medium text-walnut-700 shadow-sm ring-1 ring-walnut-900/10 transition hover:ring-walnut-400">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        Ubah Susunan di Denah
    </a>

    <div class="mt-6 grid items-start gap-8 lg:grid-cols-[1.05fr_0.95fr] lg:gap-12">
        <section aria-label="Pratinjau 3D dan AR susunan">
            <div class="card relative overflow-hidden !rounded-[2rem] shadow-soft">
                <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/3.5.0/model-viewer.min.js"></script>

                <span class="pointer-events-none absolute left-4 top-4 z-10 rounded-full bg-walnut-950/70 px-3 py-1.5 text-[11px] font-semibold text-white backdrop-blur-sm">
                    Susunan ruangan Anda · skala 1:1
                </span>

                <model-viewer id="package-viewer"
                    src="{{ $glbUrl }}"
                    ios-src="{{ $usdzUrl ?? '' }}"
                    alt="Susunan furnitur hasil denah"
                    ar
                    ar-modes="webxr scene-viewer quick-look"
                    ar-placement="floor"
                    ar-scale="auto"
                    environment-image="{{ asset('environments/studio.hdr') }}"
                    tone-mapping="neutral"
                    exposure="1.1"
                    shadow-intensity="1"
                    shadow-softness="1"
                    camera-controls
                    camera-orbit="auto 72deg auto"
                    min-camera-orbit="auto 28deg auto"
                    max-camera-orbit="auto 90deg auto"
                    field-of-view="35"
                    auto-rotate
                    interaction-prompt="auto"
                    loading="eager"
                    reveal="auto"
                    style="background: radial-gradient(120% 90% at 50% 20%, #ffffff 0%, #f3ead9 55%, #e6d5bd 100%);"
                    class="aspect-[4/3] max-h-[30rem] w-full sm:aspect-[16/10] lg:aspect-[4/3]">
                    <button slot="ar-button" class="flex items-center gap-2 rounded-full bg-walnut-900 px-5 py-3 text-sm font-semibold text-white shadow-lift transition hover:bg-clay-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2.5l8 4.5v10l-8 4.5-8-4.5V7l8-4.5zM4 7l8 4.5L20 7m-8 4.5v10"/></svg>
                        Lihat Susunan di Ruang Anda (AR)
                    </button>
                    <div slot="interaction-prompt" class="pointer-events-none rounded-full bg-walnut-950/70 px-4 py-2 text-xs font-medium text-white backdrop-blur-sm">
                        Geser untuk memutar · Cubit untuk memperbesar
                    </div>
                </model-viewer>
            </div>

            <p class="mt-3 text-xs leading-relaxed text-stone-500">
                Ketuk tombol AR lalu ketuk lantai ruangan Anda untuk menempatkan seluruh susunan sekaligus.
                AR membutuhkan HTTPS dan Android Chrome atau iOS Safari.
            </p>
        </section>

        <section aria-label="Rincian susunan">
            <p class="eyebrow">Hasil denah Anda</p>
            <h1 class="mt-2 font-display text-3xl font-semibold leading-tight tracking-tight text-walnut-950">Susunan Ruangan</h1>
            <p class="mt-2 text-sm leading-relaxed text-stone-600">
                {{ count($items) }} furnitur yang Anda pilih, ditampilkan dalam satu model AR.
            </p>

            <ul class="card mt-5 divide-y divide-walnut-900/5 overflow-hidden text-sm">
                @foreach ($items as $item)
                    <li class="flex items-center justify-between gap-3 px-4 py-3">
                        <span class="font-medium text-walnut-900">{{ $item['name'] }}</span>
                        <span class="shrink-0 font-semibold text-clay-700">Rp {{ number_format((float) $item['price'], 0, ',', '.') }}</span>
                    </li>
                @endforeach
                <li class="flex items-center justify-between gap-3 bg-sand/60 px-4 py-3.5">
                    <span class="font-bold text-walnut-950">Total estimasi</span>
                    <span class="font-display text-lg font-semibold text-clay-700">Rp {{ number_format((float) $total, 0, ',', '.') }}</span>
                </li>
            </ul>

            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('editor.index') }}" class="btn-clay flex-1 !py-3">Ubah Susunan di Denah</a>
                <a href="{{ route('home') }}" class="btn-outline flex-1 !py-3">Kembali ke Katalog</a>
            </div>

            <p class="mt-3 text-xs leading-relaxed text-stone-500">
                Tautan halaman ini dibuat dari susunan terakhir Anda. Untuk memesan, hubungi UMKM terkait
                lewat halaman produk masing-masing furnitur.
            </p>
        </section>
    </div>
@endsection
