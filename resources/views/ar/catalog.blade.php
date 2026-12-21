<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Mode Katalog AR — FurniAR UMKM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script type="importmap">
    {
        "imports": {
            "three": "https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.module.js",
            "three/addons/": "https://cdn.jsdelivr.net/npm/three@0.160.0/examples/jsm/",
            "mindar-image-three": "https://cdn.jsdelivr.net/npm/mind-ar@1.2.5/dist/mindar-image-three.prod.js"
        }
    }
    </script>
</head>
<body class="overflow-hidden bg-walnut-950 font-sans text-white antialiased">

    {{-- Camera canvas (MindAR injects video + WebGL canvas here) --}}
    <div id="ar-container" class="fixed inset-0"></div>

    {{-- Top bar --}}
    <div class="pointer-events-none fixed inset-x-0 top-0 z-20 flex items-center justify-between gap-2 p-4">
        <a href="{{ route('home') }}" class="pointer-events-auto inline-flex items-center gap-1.5 rounded-full bg-black/50 px-3.5 py-2 text-sm font-medium backdrop-blur-sm transition hover:bg-black/70">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            Katalog
        </a>
        <span class="rounded-full bg-black/50 px-3.5 py-2 text-sm font-semibold backdrop-blur-sm">Mode Katalog AR</span>
    </div>

    {{-- Scanning hint --}}
    <div id="scan-hint" class="pointer-events-none fixed inset-0 z-10 hidden items-center justify-center p-6">
        <div class="w-full max-w-sm">
            <div class="aspect-[4/3] rounded-[1.75rem] border-2 border-dashed border-white/80 shadow-[0_0_0_9999px_rgba(0,0,0,0.25)]"></div>
            <p class="mx-auto mt-4 w-fit rounded-full bg-black/60 px-4 py-2 text-center text-sm font-medium backdrop-blur-sm">
                Arahkan kamera ke foto produk di katalog/kertas…
            </p>
        </div>
    </div>

    {{-- Bottom controls + product info card --}}
    <div class="pointer-events-none fixed inset-x-0 bottom-0 z-20 flex flex-col items-center gap-1.5 p-3 pb-[max(0.75rem,env(safe-area-inset-bottom))]">
        <div id="controls" class="pointer-events-auto hidden items-center gap-0.5 rounded-full bg-black/50 p-1 backdrop-blur-md">
            <button type="button" id="btn-rotate-left" class="rounded-full px-2.5 py-1.5 text-[11px] font-semibold text-white transition hover:bg-white/15">Putar kiri</button>
            <button type="button" id="btn-rotate-right" class="rounded-full px-2.5 py-1.5 text-[11px] font-semibold text-white transition hover:bg-white/15">Putar kanan</button>
            <button type="button" id="btn-zoom-out" class="rounded-full px-2.5 py-1.5 text-[11px] font-semibold text-white transition hover:bg-white/15">Perkecil</button>
            <button type="button" id="btn-zoom-in" class="rounded-full px-2.5 py-1.5 text-[11px] font-semibold text-white transition hover:bg-white/15">Perbesar</button>
            <button type="button" id="btn-reset" class="rounded-full px-2.5 py-1.5 text-[11px] font-semibold text-white transition hover:bg-white/15">Reset</button>
        </div>
        <p id="drag-hint" class="pointer-events-none hidden text-center text-[10px] font-medium text-white/80 [text-shadow:0_1px_4px_rgba(0,0,0,0.8)]">
            Seret = geser di atas kertas · Cubit = perbesar
        </p>

        <article id="info-card" class="pointer-events-auto hidden w-full max-w-md rounded-2xl bg-white/90 p-3 text-stone-900 shadow-lift backdrop-blur-md">
            <div class="flex items-center gap-3">
                <img id="info-thumb" alt="" class="hidden h-14 w-14 shrink-0 rounded-xl object-cover ring-1 ring-walnut-900/10">
                <div class="min-w-0 flex-1">
                    <div class="flex items-start justify-between gap-2">
                        <p id="info-umkm" class="truncate text-[10px] font-bold uppercase tracking-[0.14em] text-clay-600"></p>
                        <span id="info-dims" class="shrink-0 rounded-full bg-sand px-2 py-0.5 text-[10px] font-semibold text-walnut-800"></span>
                    </div>
                    <h2 id="info-name" class="mt-0.5 line-clamp-2 font-display text-base font-semibold leading-snug text-walnut-950"></h2>
                    <p class="mt-0.5 flex items-baseline gap-1.5">
                        <span id="info-price" class="text-sm font-bold text-clay-700"></span>
                    </p>
                </div>
            </div>
            <p id="info-desc" class="mt-2 line-clamp-1 text-xs leading-relaxed text-stone-600 sm:line-clamp-2"></p>
            <div class="mt-2.5 flex gap-2">
                <a id="info-wa" href="#" target="_blank" rel="noopener" class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-full bg-emerald-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-emerald-500">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                    WhatsApp
                </a>
                <a id="info-detail" href="#" class="inline-flex flex-1 items-center justify-center rounded-full border border-walnut-300 px-3 py-2 text-xs font-semibold text-walnut-800 transition hover:bg-walnut-50">AR di Ruangan</a>
            </div>
        </article>
    </div>

    {{-- Camera error --}}
    <div id="cam-error" class="fixed left-1/2 top-20 z-40 hidden w-[calc(100%-2rem)] max-w-md -translate-x-1/2 rounded-2xl bg-red-600 px-4 py-3 text-center text-sm font-medium shadow-lift" role="alert">
        Kamera tidak dapat diakses. Pastikan izin kamera diberikan dan halaman ini dibuka melalui HTTPS.
    </div>

    {{-- Start screen --}}
    <div id="start-screen" class="fixed inset-0 z-30 flex items-center justify-center overflow-y-auto bg-walnut-950/90 p-4 backdrop-blur-sm">
        <div class="my-auto w-full max-w-lg rounded-[2rem] bg-cream p-6 text-stone-900 shadow-lift sm:p-8">
            <p class="eyebrow">FurniAR UMKM · WebAR</p>
            <h1 class="mt-2 font-display text-3xl font-semibold tracking-tight text-walnut-950">Mode Katalog AR</h1>
            <p class="mt-2 text-sm leading-relaxed text-stone-600">
                Cetak foto produk di bawah ini (di kertas atau katalog), lalu sorot fotonya dengan kamera HP —
                furnitur 3D akan muncul di atas foto tersebut lengkap dengan kartu nama, harga, dan kontak UMKM.
            </p>

            <ol class="mt-4 space-y-2 text-sm text-stone-700">
                <li class="flex gap-2.5"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-walnut-800 text-xs font-bold text-white">1</span><span>Cetak foto produk sejajar, tidak tertekuk, hindari pantulan kilap.</span></li>
                <li class="flex gap-2.5"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-walnut-800 text-xs font-bold text-white">2</span><span>Ketuk “Mulai Kamera” dan izinkan akses kamera.</span></li>
                <li class="flex gap-2.5"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-walnut-800 text-xs font-bold text-white">3</span><span>Arahkan kamera tegak lurus ke foto dari jarak ±20–50 cm, cahaya cukup.</span></li>
            </ol>

            <div class="mt-5 grid grid-cols-4 gap-2 sm:grid-cols-5">
                @foreach ($products as $product)
                    <figure>
                        @if ($product->thumbnail_url)
                            <img src="{{ $product->thumbnail_url }}" alt="Foto target {{ $product->name }}" class="aspect-[4/3] w-full rounded-xl bg-sand object-cover ring-1 ring-walnut-900/10">
                        @else
                            <div class="flex aspect-[4/3] items-center justify-center rounded-xl bg-sand text-[10px] text-stone-400">Tanpa foto</div>
                        @endif
                        <figcaption class="mt-1 line-clamp-1 text-center text-[10px] font-medium text-stone-600">{{ $product->name }}</figcaption>
                    </figure>
                @endforeach
            </div>

            <button type="button" id="start-btn" disabled class="btn-clay mt-6 w-full !py-3.5 !text-base disabled:cursor-wait disabled:opacity-60">
                Memuat model 3D…
            </button>
            <p id="load-error" class="mt-3 hidden text-center text-sm font-medium text-red-700" role="alert">
                Gagal memuat model/target AR. Periksa koneksi internet lalu muat ulang halaman.
            </p>
            <p class="mt-4 text-center text-xs leading-relaxed text-stone-500">
                Tips: foto kursi goyang berlatar putih adalah target tersulit — cetak fotonya lebih besar atau tambahkan teks di sekelilingnya dalam katalog.
                Untuk menaruh furnitur di lantai ruangan, gunakan tombol AR pada halaman produk.
            </p>
        </div>
    </div>

    <script type="module">
        import * as THREE from 'three';
        import { MindARThree } from 'mindar-image-three';
        import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';
        import { RGBELoader } from 'three/addons/loaders/RGBELoader.js';

        const PRODUCTS = @json($productsData);
        const container = document.getElementById('ar-container');
        const startBtn = document.getElementById('start-btn');
        const startScreen = document.getElementById('start-screen');
        const scanHint = document.getElementById('scan-hint');
        const infoCard = document.getElementById('info-card');
        const controls = document.getElementById('controls');
        const dragHint = document.getElementById('drag-hint');

        let mindarThree = null;
        let activeIndex = -1;
        let started = false;
        const entries = []; // { drag, spin, scaleGroup, baseScale, userScale }

        function showInfo(i) {
            const p = PRODUCTS[i];
            if (!p) return;
            document.getElementById('info-umkm').textContent = p.umkm_name;
            document.getElementById('info-name').textContent = p.name;
            document.getElementById('info-dims').textContent = p.dimensions;
            document.getElementById('info-price').textContent = p.price;
            document.getElementById('info-desc').textContent = p.description || '';
            var thumb = document.getElementById('info-thumb');
            if (thumb) {
                if (p.thumbnail_url) {
                    thumb.src = p.thumbnail_url;
                    thumb.classList.remove('hidden');
                } else {
                    thumb.classList.add('hidden');
                }
            }
            document.getElementById('info-wa').href = p.whatsapp_url;
            document.getElementById('info-detail').href = p.detail_url;
            scanHint.classList.add('hidden');
            scanHint.classList.remove('flex');
            infoCard.classList.remove('hidden');
            controls.classList.remove('hidden');
            controls.classList.add('flex');
            dragHint.classList.remove('hidden');
        }

        function hideInfo() {
            infoCard.classList.add('hidden');
            controls.classList.add('hidden');
            controls.classList.remove('flex');
            dragHint.classList.add('hidden');
            if (started) {
                scanHint.classList.remove('hidden');
                scanHint.classList.add('flex');
            }
        }

        function activeEntry() {
            return activeIndex >= 0 ? entries[activeIndex] : null;
        }

        function applyScale(entry) {
            entry.scaleGroup.scale.setScalar(entry.baseScale * entry.userScale);
        }

        async function init() {
            mindarThree = new MindARThree({
                container,
                imageTargetSrc: "{{ asset('targets/catalog-targets.mind') }}",
                maxTrack: 1,
                uiLoading: 'none',
                uiScanning: 'none',
                uiError: 'none',
            });

            const { renderer, scene, camera } = mindarThree;
            renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
            renderer.toneMapping = THREE.ACESFilmicToneMapping;
            renderer.toneMappingExposure = 1.1;
            renderer.shadowMap.enabled = true;
            renderer.shadowMap.type = THREE.PCFSoftShadowMap;

            scene.add(new THREE.HemisphereLight(0xffffff, 0x9a7b63, 0.9));
            const dir = new THREE.DirectionalLight(0xffffff, 1.6);
            dir.position.set(1.2, 1.8, 2.2);
            dir.castShadow = true;
            dir.shadow.mapSize.set(1024, 1024);
            dir.shadow.camera.left = -1.2; dir.shadow.camera.right = 1.2;
            dir.shadow.camera.top = 1.2; dir.shadow.camera.bottom = -1.2;
            dir.shadow.camera.near = 0.1; dir.shadow.camera.far = 8;
            dir.shadow.bias = -0.0002;
            scene.add(dir);

            // Studio reflections, same HDR as the room (3D) viewer. Non-blocking.
            new RGBELoader().loadAsync("{{ asset('environments/studio.hdr') }}")
                .then((tex) => {
                    const pmrem = new THREE.PMREMGenerator(renderer);
                    scene.environment = pmrem.fromEquirectangular(tex).texture;
                    tex.dispose();
                })
                .catch(() => {});

            const loader = new GLTFLoader();

            for (let i = 0; i < PRODUCTS.length; i++) {
                const p = PRODUCTS[i];
                const anchor = mindarThree.addAnchor(i);

                // Soft shadow catcher sized like the printed photo.
                const shadowPlane = new THREE.Mesh(
                    new THREE.PlaneGeometry(1.05, 1.05 * (p.target_aspect || 1.15)),
                    new THREE.ShadowMaterial({ opacity: 0.25 })
                );
                shadowPlane.receiveShadow = true;
                anchor.group.add(shadowPlane);

                const drag = new THREE.Group();
                const tilt = new THREE.Group();
                tilt.rotation.x = Math.PI / 2; // model "up" becomes out of the page
                const spin = new THREE.Group();
                const scaleGroup = new THREE.Group();
                tilt.add(spin);
                spin.add(scaleGroup);
                drag.add(tilt);
                anchor.group.add(drag);

                const entry = { drag, spin, scaleGroup, baseScale: 1, userScale: 1 };
                entries.push(entry);

                anchor.onTargetFound = () => { activeIndex = i; showInfo(i); };
                anchor.onTargetLost = () => { if (activeIndex === i) { activeIndex = -1; hideInfo(); } };

                try {
                    const gltf = await loader.loadAsync(p.model_url);
                    const model = gltf.scene;
                    const box = new THREE.Box3().setFromObject(model);
                    const size = box.getSize(new THREE.Vector3());
                    const center = box.getCenter(new THREE.Vector3());
                    // Fit the model width to ~92% of the printed photo width.
                    entry.baseScale = 0.92 / Math.max(size.x, 0.0001);
                    model.position.set(-center.x, -box.min.y, -center.z);
                    model.traverse((o) => { if (o.isMesh) o.castShadow = true; });
                    scaleGroup.add(model);
                    applyScale(entry);
                } catch (e) {
                    console.error('Model gagal dimuat:', p.model_url, e);
                }
            }

            startBtn.disabled = false;
            startBtn.textContent = 'Mulai Kamera';
        }

        // --- Touch: drag on the page plane + pinch to scale ---
        const pointers = new Map();
        let lastPinchDist = 0;

        container.addEventListener('pointerdown', (e) => {
            container.setPointerCapture(e.pointerId);
            pointers.set(e.pointerId, { x: e.clientX, y: e.clientY });
            if (pointers.size === 2) {
                const pts = [...pointers.values()];
                lastPinchDist = Math.hypot(pts[0].x - pts[1].x, pts[0].y - pts[1].y);
            }
        });

        container.addEventListener('pointermove', (e) => {
            const prev = pointers.get(e.pointerId);
            if (!prev) return;
            const dx = e.clientX - prev.x;
            const dy = e.clientY - prev.y;
            pointers.set(e.pointerId, { x: e.clientX, y: e.clientY });

            const entry = activeEntry();
            if (!entry) return;

            if (pointers.size === 1) {
                // Drag in anchor-plane units (roughly 0.0018 units per px).
                entry.drag.position.x = THREE.MathUtils.clamp(entry.drag.position.x + dx * 0.0018, -0.45, 0.45);
                entry.drag.position.y = THREE.MathUtils.clamp(entry.drag.position.y - dy * 0.0018, -0.7, 0.7);
            } else if (pointers.size === 2) {
                const pts = [...pointers.values()];
                const dist = Math.hypot(pts[0].x - pts[1].x, pts[0].y - pts[1].y);
                if (lastPinchDist > 0 && dist > 0) {
                    entry.userScale = THREE.MathUtils.clamp(entry.userScale * (dist / lastPinchDist), 0.35, 2);
                    applyScale(entry);
                }
                lastPinchDist = dist;
            }
        });

        const endPointer = (e) => { pointers.delete(e.pointerId); lastPinchDist = 0; };
        container.addEventListener('pointerup', endPointer);
        container.addEventListener('pointercancel', endPointer);

        // --- Control buttons ---
        const bindClick = (id, fn) => document.getElementById(id).addEventListener('click', fn);
        bindClick('btn-rotate-left', () => { const en = activeEntry(); if (en) en.spin.rotation.y -= Math.PI / 12; });
        bindClick('btn-rotate-right', () => { const en = activeEntry(); if (en) en.spin.rotation.y += Math.PI / 12; });
        bindClick('btn-zoom-in', () => { const en = activeEntry(); if (en) { en.userScale = Math.min(en.userScale * 1.15, 2); applyScale(en); } });
        bindClick('btn-zoom-out', () => { const en = activeEntry(); if (en) { en.userScale = Math.max(en.userScale / 1.15, 0.35); applyScale(en); } });
        bindClick('btn-reset', () => {
            const en = activeEntry();
            if (!en) return;
            en.drag.position.set(0, 0, 0);
            en.spin.rotation.y = 0;
            en.userScale = 1;
            applyScale(en);
        });

        startBtn.addEventListener('click', async () => {
            startBtn.disabled = true;
            startBtn.textContent = 'Menyalakan kamera…';
            try {
                await mindarThree.start();
                started = true;
                mindarThree.renderer.setAnimationLoop(() => {
                    mindarThree.renderer.render(mindarThree.scene, mindarThree.camera);
                });
                startScreen.classList.add('hidden');
                scanHint.classList.remove('hidden');
                scanHint.classList.add('flex');
            } catch (e) {
                console.error(e);
                document.getElementById('cam-error').classList.remove('hidden');
                startBtn.disabled = false;
                startBtn.textContent = 'Coba Lagi';
            }
        });

        init().catch((e) => {
            console.error(e);
            document.getElementById('load-error').classList.remove('hidden');
            startBtn.textContent = 'Gagal memuat — muat ulang halaman';
        });
    </script>
</body>
</html>
