@extends('layouts.app')

@section('content')
    <nav aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 rounded-full bg-white px-3.5 py-1.5 text-sm font-medium text-walnut-700 shadow-sm ring-1 ring-walnut-900/10 transition hover:ring-walnut-400">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            Kembali ke katalog
        </a>
    </nav>

    <div class="mt-6 grid items-start gap-8 lg:grid-cols-[1.05fr_0.95fr] lg:gap-12">
        {{-- 3D / AR viewer --}}
        <section aria-label="Pratinjau 3D dan AR">
            <div class="card relative overflow-hidden !rounded-[2rem] shadow-soft">
                <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/3.5.0/model-viewer.min.js"></script>

                <span class="pointer-events-none absolute left-4 top-4 z-10 rounded-full bg-walnut-950/70 px-3 py-1.5 text-[11px] font-semibold text-white backdrop-blur-sm">
                    Pratinjau 3D · {{ $product->dimensions }}
                </span>

                <model-viewer id="ar-viewer"
                    src="{{ $product->model_glb_url }}"
                    ios-src="{{ $product->model_usdz_url ?? '' }}"
                    poster="{{ $product->thumbnail_url ?? '' }}"
                    alt="{{ $product->name }}"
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
                        Lihat di Ruang Anda (AR)
                    </button>
                    <div slot="interaction-prompt" class="pointer-events-none rounded-full bg-walnut-950/70 px-4 py-2 text-xs font-medium text-white backdrop-blur-sm">
                        Geser untuk memutar · Cubit untuk memperbesar
                    </div>
                </model-viewer>
            </div>

            <div id="viewer-error" class="mt-4 hidden rounded-2xl bg-red-50 px-4 py-3 text-sm text-red-800 ring-1 ring-red-600/20" role="alert">
                Model 3D gagal dimuat. Periksa koneksi internet Anda, lalu muat ulang halaman.
            </div>

            <div class="card mt-4 flex flex-wrap items-center gap-2 p-3" aria-label="Kontrol tampilan 3D">
                <span class="px-1 text-xs font-bold uppercase tracking-[0.14em] text-stone-500">Sudut</span>
                <button type="button" data-orbit="0deg 82deg auto" class="rounded-full border border-walnut-300 px-3.5 py-1.5 text-xs font-semibold text-walnut-800 transition hover:border-walnut-700 hover:bg-walnut-800 hover:text-white">Depan</button>
                <button type="button" data-orbit="45deg 72deg auto" class="rounded-full border border-walnut-300 px-3.5 py-1.5 text-xs font-semibold text-walnut-800 transition hover:border-walnut-700 hover:bg-walnut-800 hover:text-white">3/4</button>
                <button type="button" data-orbit="0deg 38deg auto" class="rounded-full border border-walnut-300 px-3.5 py-1.5 text-xs font-semibold text-walnut-800 transition hover:border-walnut-700 hover:bg-walnut-800 hover:text-white">Atas</button>
                <button type="button" data-orbit="auto 72deg auto" class="rounded-full border border-walnut-300 px-3.5 py-1.5 text-xs font-semibold text-walnut-800 transition hover:border-walnut-700 hover:bg-walnut-800 hover:text-white">Reset</button>
                <button type="button" id="autorotate-toggle" aria-pressed="true" class="inline-flex items-center gap-1.5 rounded-full bg-walnut-800 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-walnut-700 sm:ml-auto sm:py-1.5">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
                    <span data-label>Putar otomatis: Aktif</span>
                </button>
            </div>

            <ul class="mt-4 grid grid-cols-3 gap-3 text-center">
                <li class="card px-2 py-3">
                    <p class="text-[11px] font-semibold text-walnut-900 sm:text-xs">Geser</p>
                    <p class="mt-0.5 text-[11px] leading-snug text-stone-500">memutar produk</p>
                </li>
                <li class="card px-2 py-3">
                    <p class="text-[11px] font-semibold text-walnut-900 sm:text-xs">Cubit / scroll</p>
                    <p class="mt-0.5 text-[11px] leading-snug text-stone-500">memperbesar detail</p>
                </li>
                <li class="card px-2 py-3">
                    <p class="text-[11px] font-semibold text-walnut-900 sm:text-xs">Tombol AR</p>
                    <p class="mt-0.5 text-[11px] leading-snug text-stone-500">menempatkan di ruangan Anda</p>
                </li>
            </ul>

            <p class="mt-3 text-xs leading-relaxed text-stone-500">
                AR membutuhkan koneksi HTTPS dan browser Android Chrome atau iOS Safari. Jika tombol AR tidak
                muncul di perangkat Anda, mode 3D di atas tetap dapat digunakan untuk melihat produk dari segala sisi.
            </p>
        </section>

        {{-- Product info --}}
        <section aria-label="Informasi produk">
            <p class="eyebrow">{{ $product->umkm_name }}</p>
            <h1 class="mt-2 font-display text-3xl font-semibold leading-tight tracking-tight text-walnut-950 sm:text-4xl">{{ $product->name }}</h1>

            <p class="mt-4 flex flex-wrap items-baseline gap-x-2">
                <span class="font-display text-3xl font-semibold text-clay-700">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</span>
                <span class="text-sm text-stone-500">langsung dari pengrajin</span>
            </p>

            @if ($product->description)
                <p class="mt-5 max-w-prose text-[15px] leading-relaxed text-stone-700">{{ $product->description }}</p>
            @endif

            <dl class="card mt-6 divide-y divide-walnut-900/5 overflow-hidden text-sm">
                <div class="flex items-center justify-between gap-4 px-4 py-3.5 sm:px-5">
                    <dt class="flex items-center gap-2 text-stone-500">
                        <svg class="h-4 w-4 text-walnut-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12h18m0 0l-3.5-3.5M21 12l-3.5 3.5M3 12l3.5-3.5M3 12l3.5 3.5"/></svg>
                        Ukuran (P × L × T)
                    </dt>
                    <dd class="text-right font-semibold text-walnut-900">{{ $product->dimensions }}</dd>
                </div>
                <div class="flex items-center justify-between gap-4 px-4 py-3.5 sm:px-5">
                    <dt class="flex items-center gap-2 text-stone-500">
                        <svg class="h-4 w-4 text-walnut-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2.5l8 4.5v10l-8 4.5-8-4.5V7l8-4.5zM4 7l8 4.5L20 7m-8 4.5v10"/></svg>
                        Visualisasi
                    </dt>
                    <dd class="text-right font-semibold text-walnut-900">3D &amp; AR (WebAR)</dd>
                </div>
                <div class="flex items-center justify-between gap-4 px-4 py-3.5 sm:px-5">
                    <dt class="flex items-center gap-2 text-stone-500">
                        <svg class="h-4 w-4 text-walnut-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7.5-4.9-9.7-9.2C.9 8.9 2.9 5.5 6.2 5.5c1.9 0 3.2 1 3.9 2 .3.4.6.9.9 1.4.3-.5.6-1 .9-1.4.7-1 2-2 3.9-2 3.3 0 5.3 3.4 3.9 6.3C19.5 16.1 12 21 12 21z" transform="scale(0.92) translate(1 1)"/></svg>
                        Mitra UMKM
                    </dt>
                    <dd class="text-right font-semibold text-walnut-900">{{ $product->umkm_name }}</dd>
                </div>
            </dl>

            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                <a href="{{ $product->whatsapp_url }}" target="_blank" rel="noopener"
                   class="inline-flex flex-1 items-center justify-center gap-2 rounded-full bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-500 hover:shadow focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2 active:scale-[0.98]">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                    Hubungi UMKM via WhatsApp
                </a>
                <a href="{{ route('survey.create', $product) }}" class="btn-outline flex-1 !py-3">
                    Isi Kuesioner Penelitian
                </a>
            </div>

            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                <a href="{{ route('ar.catalog') }}" class="btn-outline w-full !py-3">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5zM13.5 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5z"/></svg>
                Mode Katalog: Pindai Foto di Kertas
                </a>
                <a href="{{ route('editor.index', ['product' => $product->id]) }}" class="btn-outline w-full !py-3">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2.5l8 4.5v10l-8 4.5-8-4.5V7l8-4.5zM4 7l8 4.5L20 7m-8 4.5v10"/></svg>
                    Susun di Denah Ruangan
                </a>
            </div>

            <ol class="mt-6 flex flex-wrap items-center gap-x-3 gap-y-2 rounded-2xl bg-clay-50 px-4 py-3.5 text-sm text-clay-900 ring-1 ring-clay-600/15">
                <li class="flex items-center gap-2"><span class="flex h-6 w-6 items-center justify-center rounded-full bg-clay-600 text-xs font-bold text-white">1</span> Coba mode AR di atas</li>
                <svg class="h-4 w-4 text-clay-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                <li class="flex items-center gap-2"><span class="flex h-6 w-6 items-center justify-center rounded-full bg-clay-600 text-xs font-bold text-white">2</span> Isi kuesioner singkat</li>
                <svg class="h-4 w-4 text-clay-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                <li class="flex items-center gap-2"><span class="flex h-6 w-6 items-center justify-center rounded-full bg-clay-600 text-xs font-bold text-white">3</span> Hubungi UMKM bila berminat</li>
            </ol>
        </section>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    var productId = {{ $product->id }};
    var csrf = document.querySelector('meta[name="csrf-token"]').content;
    var ua = navigator.userAgent || '';
    var deviceType = /iPhone|iPad|iPod/i.test(ua) ? 'iOS'
        : /Android/i.test(ua) ? 'Android'
        : /Mobile/i.test(ua) ? 'Mobile' : 'Desktop';

    var sessionToken = null;
    var startedAt = Date.now();
    var lastSent = 0;

    function elapsed() {
        return Math.floor((Date.now() - startedAt) / 1000);
    }

    function postSession(duration) {
        return fetch('{{ url('/api/ar-sessions') }}', {
            method: 'POST',
            credentials: 'same-origin',
            keepalive: true,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf
            },
            body: JSON.stringify({
                _token: csrf,
                product_id: productId,
                session_token: sessionToken,
                duration_seconds: duration,
                device_type: deviceType
            })
        }).then(function (r) { return r.ok ? r.json() : null; }).catch(function () { return null; });
    }

    // Start session on page load; store it so the survey can reference it.
    postSession(0).then(function (data) {
        if (!data) return;
        sessionToken = data.session_token;
        try {
            localStorage.setItem('furniar_last_ar_session_id', String(data.id));
            localStorage.setItem('furniar_ar_' + productId, JSON.stringify({ id: data.id, token: data.session_token }));
        } catch (e) {}
        lastSent = 0;
    });

    // Periodic duration updates while the page stays open.
    setInterval(function () {
        if (!sessionToken) return;
        var d = elapsed();
        if (d > lastSent) { lastSent = d; postSession(d); }
    }, 15000);

    document.addEventListener('visibilitychange', function () {
        if (document.visibilityState === 'hidden' && sessionToken) postSession(elapsed());
    });
    window.addEventListener('pagehide', function () {
        if (sessionToken) postSession(elapsed());
    });

    // Track actual AR usage timing when available.
    var viewer = document.getElementById('ar-viewer');
    if (viewer) {
        viewer.addEventListener('ar-status', function (event) {
            if (event.detail && event.detail.status === 'session-start') {
                startedAt = Date.now();
            } else if (event.detail && event.detail.status === 'session-end' && sessionToken) {
                postSession(elapsed());
            }
        });

        // Preset camera angles (radius "auto" keeps the current framing distance).
        document.querySelectorAll('[data-orbit]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                viewer.cameraOrbit = btn.getAttribute('data-orbit');
            });
        });

        // Auto-rotate toggle.
        var rotateToggle = document.getElementById('autorotate-toggle');
        if (rotateToggle) {
            rotateToggle.addEventListener('click', function () {
                viewer.autoRotate = !viewer.autoRotate;
                rotateToggle.setAttribute('aria-pressed', String(viewer.autoRotate));
                rotateToggle.style.opacity = viewer.autoRotate ? '1' : '0.6';
                var label = rotateToggle.querySelector('[data-label]');
                if (label) label.textContent = viewer.autoRotate ? 'Putar otomatis: Aktif' : 'Putar otomatis: Nonaktif';
            });
        }

        // Surface model load failures instead of a blank viewer.
        viewer.addEventListener('error', function () {
            var el = document.getElementById('viewer-error');
            if (el) el.classList.remove('hidden');
        });
    }
})();
</script>
@endpush
