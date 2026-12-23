@extends('layouts.app')

@section('content')
    <header class="mx-auto max-w-3xl text-center">
        <p class="eyebrow">Penyusun Ruangan · Denah Fleksibel</p>
        <h1 class="mt-2 font-display text-3xl font-semibold tracking-tight text-walnut-950 sm:text-4xl">Susun furnitur Anda sendiri</h1>
        <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-stone-600">
            Pilih furnitur dari katalog, seret posisinya di denah, putar atau ganti modelnya sampai cocok —
            lalu kirim hasilnya ke AR untuk melihat susunan itu di ruangan asli Anda.
        </p>
    </header>

    <div class="mt-8 grid items-start gap-5 lg:grid-cols-[minmax(0,1fr)_340px]">
        {{-- 3D floor-plan canvas --}}
        <section class="card relative overflow-hidden !rounded-[1.75rem] shadow-soft" aria-label="Denah ruangan 3D">
            <div id="editor-container" class="h-[56vh] min-h-[380px] w-full touch-none bg-sand lg:h-[68vh]"></div>
            <span id="editor-status" class="pointer-events-none absolute left-3 top-3 max-w-[85%] truncate rounded-full bg-walnut-950/70 px-3 py-1.5 text-[11px] font-medium text-white backdrop-blur-sm">
                Memuat denah…
            </span>
            <span class="pointer-events-none absolute bottom-3 left-3 rounded-full bg-black/55 px-3 py-1.5 text-[11px] font-medium text-white backdrop-blur-sm">
                Seret furnitur = geser · Seret latar = putar kamera · Cubit/scroll = zoom
            </span>
            <span id="room-size-label" class="pointer-events-none absolute bottom-3 right-3 rounded-full bg-white/85 px-2.5 py-1 text-[10px] font-bold text-walnut-800 backdrop-blur-sm">3 × 3 m</span>
        </section>

        {{-- Side panels --}}
        <div class="space-y-4">
            <section class="card p-4" aria-labelledby="room-title">
                <h2 id="room-title" class="font-display text-lg font-semibold text-walnut-950">Ukuran Ruangan</h2>
                <div class="mt-3 grid grid-cols-2 gap-3">
                    <label class="block text-sm">
                        <span class="font-semibold text-walnut-900">Lebar (m)</span>
                        <select id="room-width" class="input-field">
                            @foreach ([2, 2.5, 3, 3.5, 4, 4.5, 5, 6] as $v)
                                <option value="{{ $v }}" @selected($v == 3)>{{ str_replace('.', ',', (string) $v) }} m</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block text-sm">
                        <span class="font-semibold text-walnut-900">Panjang (m)</span>
                        <select id="room-length" class="input-field">
                            @foreach ([2, 2.5, 3, 3.5, 4, 4.5, 5, 6] as $v)
                                <option value="{{ $v }}" @selected($v == 3)>{{ str_replace('.', ',', (string) $v) }} m</option>
                            @endforeach
                        </select>
                    </label>
                </div>
                <p class="mt-2 text-xs text-stone-500">Furnitur otomatis dibatasi tetap berada di dalam denah saat ukurannya diperkecil.</p>
            </section>

            <section class="card p-4" aria-labelledby="picker-title">
                <h2 id="picker-title" class="font-display text-lg font-semibold text-walnut-950">Pilih Furnitur</h2>
                <p class="mt-0.5 text-xs text-stone-500">Ketuk untuk menambahkan ke denah.</p>
                <div class="mt-3 grid max-h-64 grid-cols-4 gap-2 overflow-y-auto pr-1">
                    @foreach ($products as $product)
                        <button type="button" data-add="{{ $product->id }}"
                                class="group text-left transition hover:-translate-y-0.5" title="Tambah {{ $product->name }}">
                            @if ($product->thumbnail_url)
                                <img src="{{ $product->thumbnail_url }}" alt="" loading="lazy"
                                     class="aspect-[4/3] w-full rounded-lg bg-sand object-cover ring-1 ring-walnut-900/10 transition group-hover:ring-clay-500">
                            @else
                                <span class="flex aspect-[4/3] items-center justify-center rounded-lg bg-sand text-[9px] text-stone-400">Tanpa foto</span>
                            @endif
                            <span class="mt-1 block truncate text-[10px] font-medium leading-tight text-walnut-900">{{ $product->name }}</span>
                            <span class="block text-[10px] font-semibold text-clay-700">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</span>
                        </button>
                    @endforeach
                </div>
            </section>

            <section id="selected-panel" class="card hidden p-4" aria-labelledby="selected-title">
                <h2 id="selected-title" class="font-display text-lg font-semibold text-walnut-950">Furnitur Terpilih</h2>
                <p id="sel-name" class="mt-1 font-semibold leading-snug text-walnut-900"></p>
                <p class="mt-0.5 text-xs text-stone-500"><span id="sel-umkm"></span> · <span id="sel-dims"></span></p>

                <div class="mt-3 grid grid-cols-4 gap-1.5">
                    <button type="button" id="btn-rot-l" class="btn-outline !px-2 !py-2 !text-xs">Putar &#8630;</button>
                    <button type="button" id="btn-rot-r" class="btn-outline !px-2 !py-2 !text-xs">Putar &#8631;</button>
                    <button type="button" id="btn-scale-down" class="btn-outline !px-2 !py-2 !text-xs">Perkecil</button>
                    <button type="button" id="btn-scale-up" class="btn-outline !px-2 !py-2 !text-xs">Perbesar</button>
                </div>
                <div class="mt-3">
                    <p class="text-xs font-semibold text-walnut-900">Geser posisi</p>
                    <div class="mx-auto mt-1.5 grid max-w-[190px] grid-cols-3 gap-1.5">
                        <span></span>
                        <button type="button" id="btn-move-back" aria-label="Geser ke dinding belakang" class="btn-outline !px-2 !py-2 !text-base leading-none">&uarr;</button>
                        <span></span>
                        <button type="button" id="btn-move-left" aria-label="Geser ke kiri" class="btn-outline !px-2 !py-2 !text-base leading-none">&larr;</button>
                        <button type="button" id="btn-move-front" aria-label="Geser ke depan" class="btn-outline !px-2 !py-2 !text-base leading-none">&darr;</button>
                        <button type="button" id="btn-move-right" aria-label="Geser ke kanan" class="btn-outline !px-2 !py-2 !text-base leading-none">&rarr;</button>
                    </div>
                    <label class="mt-2 flex cursor-pointer items-center justify-center gap-2 text-xs text-stone-600">
                        <input type="checkbox" id="snap-toggle" checked class="h-4 w-4 rounded accent-walnut-800">
                        Snap ke grid 0,25 m saat menggeser
                    </label>
                </div>

                <div class="mt-1.5 flex gap-1.5">
                    <button type="button" id="btn-duplicate" class="btn-outline flex-1 !py-2 !text-xs">Duplikat</button>
                    <button type="button" id="btn-delete" class="inline-flex flex-1 items-center justify-center rounded-full border border-red-600/40 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-600 hover:text-white">Hapus</button>
                </div>

                <label class="mt-4 block text-sm">
                    <span class="font-semibold text-walnut-900">Ganti dengan furnitur lain</span>
                    <select id="swap-select" class="input-field">
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }} — Rp {{ number_format((float) $product->price, 0, ',', '.') }}</option>
                        @endforeach
                    </select>
                </label>
            </section>

            <section class="card p-4" aria-labelledby="placed-title">
                <div class="flex items-baseline justify-between gap-2">
                    <h2 id="placed-title" class="font-display text-lg font-semibold text-walnut-950">Susunan Anda</h2>
                    <p class="text-sm text-stone-500">Total <span id="total-price" class="font-display text-base font-semibold text-walnut-900">Rp 0</span></p>
                </div>
                <p id="placed-empty" class="mt-2 text-sm text-stone-500">Belum ada furnitur. Pilih dari katalog di atas untuk mulai menata.</p>
                <ul id="placed-list" class="mt-2 space-y-1.5"></ul>

                <button type="button" id="btn-clear" class="btn-outline mt-4 w-full !py-2.5">Kosongkan Denah</button>
                <button type="button" id="btn-send-ar" class="btn-clay mt-2 w-full !py-3.5 !text-base">Kirim ke AR Ruangan</button>
                <p id="send-status" class="mt-2 hidden text-center text-sm leading-relaxed" role="status"></p>
                <p class="mt-2 text-center text-[11px] leading-relaxed text-stone-500">
                    Susunan akan dibuka sebagai model AR — ketuk lantai ruangan asli Anda untuk menempatkannya.
                </p>
            </section>
        </div>
    </div>
@endsection

@push('scripts')
<script type="importmap">
{
    "imports": {
        "three": "https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.module.js",
        "three/addons/": "https://cdn.jsdelivr.net/npm/three@0.160.0/examples/jsm/"
    }
}
</script>
<script type="module">
import * as THREE from 'three';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';
import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';
import { GLTFExporter } from 'three/addons/exporters/GLTFExporter.js';
import { USDZExporter } from 'three/addons/exporters/USDZExporter.js';

const CATALOG = @json($productsData);
const INITIAL_PRODUCT_ID = @json($initialProductId);
const CSRF = document.querySelector('meta[name="csrf-token"]').content;
const container = document.getElementById('editor-container');
const statusEl = document.getElementById('editor-status');
let roomW = 3; // metres (width, x axis)
let roomD = 3; // metres (depth, z axis)

const byId = (id) => CATALOG.find((p) => p.id === Number(id));
const formatRp = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');

const renderer = new THREE.WebGLRenderer({ antialias: true });
renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
renderer.shadowMap.enabled = true;
renderer.shadowMap.type = THREE.PCFSoftShadowMap;
renderer.toneMapping = THREE.ACESFilmicToneMapping;
renderer.toneMappingExposure = 1.1;
container.appendChild(renderer.domElement);

const scene = new THREE.Scene();
scene.background = new THREE.Color(0xf3ead9);

const camera = new THREE.PerspectiveCamera(45, 1, 0.1, 100);
camera.position.set(4.2, 3.6, 5.2);

const controls = new OrbitControls(camera, renderer.domElement);
controls.target.set(0, 0.4, 0);
controls.enableDamping = true;
controls.maxPolarAngle = Math.PI * 0.49;
controls.minDistance = 2;
controls.maxDistance = 10;

scene.add(new THREE.HemisphereLight(0xffffff, 0x9a7b63, 1.0));
const dirLight = new THREE.DirectionalLight(0xffffff, 1.8);
dirLight.position.set(3.5, 5, 4);
dirLight.castShadow = true;
dirLight.shadow.mapSize.set(2048, 2048);
dirLight.shadow.camera.left = -2.4; dirLight.shadow.camera.right = 2.4;
dirLight.shadow.camera.top = 2.4; dirLight.shadow.camera.bottom = -2.4;
dirLight.shadow.bias = -0.0002;
scene.add(dirLight);

// Room floor + 0.5 m grid + low translucent walls (back + left); not exported.
const roomGroup = new THREE.Group();
scene.add(roomGroup);

function buildRoom(w, d) {
    while (roomGroup.children.length) {
        const c = roomGroup.children[0];
        roomGroup.remove(c);
        c.traverse((o) => {
            if (o.geometry) o.geometry.dispose();
            if (o.material) (Array.isArray(o.material) ? o.material : [o.material]).forEach((m) => m.dispose());
        });
    }

    const floor = new THREE.Mesh(
        new THREE.PlaneGeometry(w, d),
        new THREE.MeshStandardMaterial({ color: 0xefe4d0, roughness: 1 })
    );
    floor.rotation.x = -Math.PI / 2;
    floor.receiveShadow = true;
    roomGroup.add(floor);

    const pts = [];
    for (let x = -w / 2; x <= w / 2 + 0.001; x += 0.5) pts.push(x, 0, -d / 2, x, 0, d / 2);
    for (let z = -d / 2; z <= d / 2 + 0.001; z += 0.5) pts.push(-w / 2, 0, z, w / 2, 0, z);
    const gridGeo = new THREE.BufferGeometry();
    gridGeo.setAttribute('position', new THREE.Float32BufferAttribute(pts, 3));
    const gridLines = new THREE.LineSegments(
        gridGeo,
        new THREE.LineBasicMaterial({ color: 0xb79a7d, transparent: true, opacity: 0.55 })
    );
    gridLines.position.y = 0.005;
    roomGroup.add(gridLines);

    const wallMat = new THREE.MeshStandardMaterial({ color: 0xe8dcc8, roughness: 1, transparent: true, opacity: 0.4, side: THREE.DoubleSide });
    const backWall = new THREE.Mesh(new THREE.PlaneGeometry(w, 1.4), wallMat);
    backWall.position.set(0, 0.7, -d / 2);
    roomGroup.add(backWall);
    const leftWall = new THREE.Mesh(new THREE.PlaneGeometry(d, 1.4), wallMat);
    leftWall.rotation.y = Math.PI / 2;
    leftWall.position.set(-w / 2, 0.7, 0);
    roomGroup.add(leftWall);
}
buildRoom(roomW, roomD);

// Selection ring on the floor.
const ring = new THREE.Mesh(
    new THREE.RingGeometry(0.93, 1, 48),
    new THREE.MeshBasicMaterial({ color: 0xc05b2e, side: THREE.DoubleSide, transparent: true, opacity: 0.95 })
);
ring.rotation.x = -Math.PI / 2;
ring.position.y = 0.02;
ring.visible = false;
scene.add(ring);

function resize() {
    const w = container.clientWidth;
    const h = container.clientHeight;
    if (!w || !h) return;
    renderer.setSize(w, h, false);
    camera.aspect = w / h;
    camera.updateProjectionMatrix();
}
new ResizeObserver(resize).observe(container);
resize();

const loader = new GLTFLoader();
const items = [];
let selected = null;
let uidCounter = 0;

async function buildInner(product) {
    const gltf = await loader.loadAsync(product.model_url);
    const model = gltf.scene;
    model.updateMatrixWorld(true);
    const box = new THREE.Box3().setFromObject(model);
    const size = box.getSize(new THREE.Vector3());
    const center = box.getCenter(new THREE.Vector3());
    model.position.set(-center.x, -box.min.y, -center.z);
    model.traverse((o) => { if (o.isMesh) o.castShadow = true; });
    const inner = new THREE.Group();
    inner.add(model);
    return { inner, size };
}

function itemRadius(item) {
    return (Math.hypot(item.size.x, item.size.z) / 2) * item.outer.scale.x;
}

function clampToRoom(item, pos) {
    const r = Math.min(itemRadius(item) * 0.75, Math.min(roomW, roomD) / 2);
    const limX = Math.max(roomW / 2 - r, 0);
    const limZ = Math.max(roomD / 2 - r, 0);
    pos.x = THREE.MathUtils.clamp(pos.x, -limX, limX);
    pos.z = THREE.MathUtils.clamp(pos.z, -limZ, limZ);
    return pos;
}

function maybeSnap(pos) {
    const t = document.getElementById('snap-toggle');
    if (t && t.checked) {
        pos.x = Math.round(pos.x / 0.25) * 0.25;
        pos.z = Math.round(pos.z / 0.25) * 0.25;
    }
    return pos;
}

function fmtDim(v) {
    return (Number.isInteger(v) ? String(v) : v.toFixed(1)).replace('.', ',');
}

function applyRoomSize() {
    roomW = parseFloat(document.getElementById('room-width').value);
    roomD = parseFloat(document.getElementById('room-length').value);
    buildRoom(roomW, roomD);
    items.forEach((it) => clampToRoom(it, it.outer.position));
    const label = document.getElementById('room-size-label');
    if (label) label.textContent = fmtDim(roomW) + ' × ' + fmtDim(roomD) + ' m';
    statusEl.textContent = 'Ukuran denah: ' + fmtDim(roomW) + ' × ' + fmtDim(roomD) + ' m';
}
document.getElementById('room-width').addEventListener('change', applyRoomSize);
document.getElementById('room-length').addEventListener('change', applyRoomSize);

function freeSpot() {
    const candidates = [
        [0, 0], [0.8, 0.4], [-0.8, 0.3], [0.5, -0.7], [-0.5, 0.8],
        [0.9, -0.8], [-0.9, -0.6], [0, 1.0], [0.3, -1.0], [-1.0, 0.9],
    ];
    for (const [x, z] of candidates) {
        const occupied = items.some((it) => Math.hypot(it.outer.position.x - x, it.outer.position.z - z) < 0.45);
        if (!occupied) return new THREE.Vector3(x, 0, z);
    }
    return new THREE.Vector3((Math.random() - 0.5) * 1.6, 0, (Math.random() - 0.5) * 1.6);
}

async function addItem(product, opts = {}) {
    statusEl.textContent = 'Memuat ' + product.name + '…';
    const { inner, size } = await buildInner(product);
    const outer = new THREE.Group();
    outer.userData.uid = ++uidCounter;
    outer.add(inner);
    const pos = opts.pos ? opts.pos.clone() : freeSpot();
    outer.position.copy(pos);
    if (opts.ry) outer.rotation.y = opts.ry;
    const item = { uid: outer.userData.uid, product, outer, inner, size, userScale: 1 };
    clampToRoom(item, outer.position);
    scene.add(outer);
    items.push(item);
    selectItem(item);
    renderList();
    statusEl.textContent = product.name + ' ditambahkan — seret untuk menggeser.';
    return item;
}

function disposeObject(root) {
    root.traverse((o) => {
        if (o.geometry) o.geometry.dispose();
    });
}

function selectItem(item) {
    selected = item;
    const panel = document.getElementById('selected-panel');
    if (!item) {
        panel.classList.add('hidden');
        ring.visible = false;
        renderList();
        return;
    }
    panel.classList.remove('hidden');
    document.getElementById('sel-name').textContent = item.product.name;
    document.getElementById('sel-umkm').textContent = item.product.umkm_name;
    document.getElementById('sel-dims').textContent = item.product.dimensions;
    document.getElementById('swap-select').value = String(item.product.id);
    ring.visible = true;
    renderList();
}

function renderList() {
    const list = document.getElementById('placed-list');
    const empty = document.getElementById('placed-empty');
    empty.classList.toggle('hidden', items.length > 0);
    list.innerHTML = '';
    items.forEach((item) => {
        const li = document.createElement('li');
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'flex w-full items-center justify-between gap-2 rounded-xl px-3 py-2 text-left text-sm transition ' +
            (selected && selected.uid === item.uid
                ? 'bg-walnut-800 font-semibold text-white shadow-sm'
                : 'bg-cream text-walnut-900 ring-1 ring-walnut-900/10 hover:ring-walnut-400');
        const nameSpan = document.createElement('span');
        nameSpan.className = 'min-w-0 truncate';
        nameSpan.textContent = item.product.name;
        const priceSpan = document.createElement('span');
        priceSpan.className = 'shrink-0 text-xs ' + (selected && selected.uid === item.uid ? 'text-walnut-100' : 'font-semibold text-clay-700');
        priceSpan.textContent = formatRp(item.product.price_raw);
        btn.append(nameSpan, priceSpan);
        btn.addEventListener('click', () => selectItem(item));
        li.appendChild(btn);
        list.appendChild(li);
    });
    const total = items.reduce((sum, it) => sum + it.product.price_raw, 0);
    document.getElementById('total-price').textContent = formatRp(total);
}

// --- Catalog picker ---
document.querySelectorAll('[data-add]').forEach((btn) => {
    btn.addEventListener('click', async () => {
        const product = byId(btn.getAttribute('data-add'));
        if (!product) return;
        try { await addItem(product); } catch (e) { statusEl.textContent = 'Gagal memuat model: ' + product.name; }
    });
});

// --- Selected-item controls ---
const rotateBy = (deg) => {
    if (!selected) return;
    selected.outer.rotation.y += THREE.MathUtils.degToRad(deg);
};
const scaleBy = (factor) => {
    if (!selected) return;
    selected.userScale = THREE.MathUtils.clamp(selected.userScale * factor, 0.5, 1.6);
    selected.outer.scale.setScalar(selected.userScale);
    clampToRoom(selected, selected.outer.position);
};
function nudge(dx, dz) {
    if (!selected) return;
    const pos = selected.outer.position.clone();
    pos.x += dx;
    pos.z += dz;
    maybeSnap(pos);
    clampToRoom(selected, pos);
    selected.outer.position.copy(pos);
}

// Press-and-hold repeating controls (rotate / scale / move pad).
function bindHold(el, fn) {
    if (!el) return;
    let timer = null;
    const stop = () => { if (timer) { clearInterval(timer); timer = null; } };
    el.addEventListener('pointerdown', (e) => {
        e.preventDefault();
        fn();
        stop();
        timer = setInterval(fn, 120);
    });
    ['pointerup', 'pointerleave', 'pointercancel'].forEach((ev) => el.addEventListener(ev, stop));
}
bindHold(document.getElementById('btn-rot-l'), () => rotateBy(-15));
bindHold(document.getElementById('btn-rot-r'), () => rotateBy(15));
bindHold(document.getElementById('btn-scale-down'), () => scaleBy(1 / 1.1));
bindHold(document.getElementById('btn-scale-up'), () => scaleBy(1.1));
bindHold(document.getElementById('btn-move-left'), () => nudge(-0.1, 0));
bindHold(document.getElementById('btn-move-right'), () => nudge(0.1, 0));
bindHold(document.getElementById('btn-move-back'), () => nudge(0, -0.1));
bindHold(document.getElementById('btn-move-front'), () => nudge(0, 0.1));

document.getElementById('btn-delete').addEventListener('click', () => {
    if (!selected) return;
    scene.remove(selected.outer);
    disposeObject(selected.outer);
    items.splice(items.indexOf(selected), 1);
    selectItem(items[0] || null);
    renderList();
});

document.getElementById('btn-duplicate').addEventListener('click', async () => {
    if (!selected) return;
    const p = selected.outer.position.clone();
    p.x += 0.35; p.z += 0.35;
    const copy = await addItem(selected.product, { pos: p, ry: selected.outer.rotation.y });
    copy.userScale = selected.userScale;
    copy.outer.scale.setScalar(copy.userScale);
    clampToRoom(copy, copy.outer.position);
});

document.getElementById('btn-clear').addEventListener('click', () => {
    items.forEach((it) => { scene.remove(it.outer); disposeObject(it.outer); });
    items.length = 0;
    selectItem(null);
    renderList();
    statusEl.textContent = 'Denah dikosongkan.';
});

document.getElementById('swap-select').addEventListener('change', async (e) => {
    if (!selected) return;
    const product = byId(e.target.value);
    if (!product || product.id === selected.product.id) return;
    statusEl.textContent = 'Mengganti dengan ' + product.name + '…';
    try {
        const { inner, size } = await buildInner(product);
        const old = selected.inner;
        selected.outer.remove(old);
        disposeObject(old);
        selected.inner = inner;
        selected.outer.add(inner);
        selected.product = product;
        selected.size = size;
        clampToRoom(selected, selected.outer.position);
        document.getElementById('sel-name').textContent = product.name;
        document.getElementById('sel-umkm').textContent = product.umkm_name;
        document.getElementById('sel-dims').textContent = product.dimensions;
        renderList();
        statusEl.textContent = 'Diganti dengan ' + product.name + '.';
    } catch (err) {
        statusEl.textContent = 'Gagal mengganti furnitur.';
    }
});

// --- Dragging items on the floor plane ---
const raycaster = new THREE.Raycaster();
const floorPlane = new THREE.Plane(new THREE.Vector3(0, 1, 0), 0);
let dragging = null;
let dragOffset = new THREE.Vector3();

function pointerToFloor(e) {
    const rect = renderer.domElement.getBoundingClientRect();
    const ndc = new THREE.Vector2(
        ((e.clientX - rect.left) / rect.width) * 2 - 1,
        -((e.clientY - rect.top) / rect.height) * 2 + 1
    );
    raycaster.setFromCamera(ndc, camera);
    const point = new THREE.Vector3();
    return raycaster.ray.intersectPlane(floorPlane, point) ? point : null;
}

function pickItem(e) {
    const rect = renderer.domElement.getBoundingClientRect();
    const ndc = new THREE.Vector2(
        ((e.clientX - rect.left) / rect.width) * 2 - 1,
        -((e.clientY - rect.top) / rect.height) * 2 + 1
    );
    raycaster.setFromCamera(ndc, camera);
    const roots = items.map((it) => it.outer);
    const hits = raycaster.intersectObjects(roots, true);
    if (!hits.length) return null;
    let obj = hits[0].object;
    while (obj && !obj.userData.uid) obj = obj.parent;
    return items.find((it) => it.uid === (obj && obj.userData.uid)) || null;
}

container.addEventListener('pointerdown', (e) => {
    if (e.target !== renderer.domElement) return;
    const item = pickItem(e);
    if (item) {
        selectItem(item);
        const point = pointerToFloor(e);
        if (point) {
            dragging = item;
            controls.enabled = false;
            dragOffset.copy(item.outer.position).sub(point);
            statusEl.textContent = item.product.name + ' — seret untuk menggeser.';
        }
    } else {
        selectItem(null);
    }
}, { capture: true });

window.addEventListener('pointermove', (e) => {
    if (!dragging) return;
    const point = pointerToFloor(e);
    if (!point) return;
    const pos = point.add(dragOffset);
    pos.y = 0;
    maybeSnap(pos);
    clampToRoom(dragging, pos);
    dragging.outer.position.copy(pos);
});

window.addEventListener('pointerup', () => {
    if (dragging) {
        dragging = null;
        controls.enabled = true;
    }
});

// --- Export + send to AR ---
function downscaleTextures(root, maxDim) {
    const seen = new Set();
    root.traverse((o) => {
        if (!o.isMesh) return;
        const mats = Array.isArray(o.material) ? o.material : [o.material];
        for (const m of mats) {
            if (!m) continue;
            for (const key of ['map', 'normalMap', 'roughnessMap', 'metalnessMap', 'aoMap', 'emissiveMap']) {
                const tex = m[key];
                if (!tex || !tex.image || seen.has(tex)) continue;
                seen.add(tex);
                const img = tex.image;
                if (!img.width || !img.height) continue;
                const scale = Math.min(1, maxDim / Math.max(img.width, img.height));
                if (scale === 1) continue;
                const c = document.createElement('canvas');
                c.width = Math.round(img.width * scale);
                c.height = Math.round(img.height * scale);
                c.getContext('2d').drawImage(img, 0, 0, c.width, c.height);
                const nt = new THREE.CanvasTexture(c);
                nt.colorSpace = tex.colorSpace;
                nt.wrapS = tex.wrapS; nt.wrapT = tex.wrapT; nt.flipY = tex.flipY;
                m[key] = nt;
                m.needsUpdate = true;
            }
        }
    });
}

document.getElementById('btn-send-ar').addEventListener('click', async (e) => {
    const btn = e.currentTarget;
    const status = document.getElementById('send-status');
    status.classList.remove('hidden');
    if (!items.length) {
        status.textContent = 'Tambahkan minimal satu furnitur ke denah dulu.';
        status.className = 'mt-2 text-center text-sm text-amber-800';
        return;
    }
    btn.disabled = true;
    status.className = 'mt-2 text-center text-sm text-stone-600';
    status.textContent = 'Menyiapkan paket AR…';
    try {
        const exportScene = new THREE.Scene();
        const root = new THREE.Group();
        items.forEach((it) => root.add(it.outer.clone(true)));
        exportScene.add(root);
        root.updateMatrixWorld(true);

        const gltfExporter = new GLTFExporter();
        const glbResult = await gltfExporter.parseAsync(exportScene, { binary: true });
        const glbBlob = new Blob([glbResult], { type: 'model/gltf-binary' });

        downscaleTextures(root, 1024);
        const usdzExporter = new USDZExporter();
        const usdzResult = await usdzExporter.parse(exportScene, { animations: false });
        const usdzBlob = usdzResult instanceof Blob ? usdzResult : new Blob([usdzResult], { type: 'model/vnd.usdz+zip' });

        const form = new FormData();
        form.append('_token', CSRF);
        form.append('glb', glbBlob, 'paket.glb');
        form.append('usdz', usdzBlob, 'paket.usdz');
        form.append('items', JSON.stringify(items.map((it) => ({ name: it.product.name, price: it.product.price_raw }))));

        const resp = await fetch(@json(route('editor.package.store')), {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: form,
        });
        if (!resp.ok) throw new Error('Server menolak paket (' + resp.status + ')');
        const data = await resp.json();
        status.textContent = 'Paket siap — membuka AR…';
        window.location.href = data.viewer_url;
    } catch (err) {
        console.error(err);
        btn.disabled = false;
        status.className = 'mt-2 text-center text-sm font-medium text-red-700';
        status.textContent = 'Gagal menyiapkan paket AR. Coba lagi.';
    }
});

// Render loop (selection ring follows the selected item).
renderer.setAnimationLoop(() => {
    controls.update();
    if (selected) {
        ring.visible = true;
        ring.position.set(selected.outer.position.x, 0.02, selected.outer.position.z);
        ring.scale.setScalar(itemRadius(selected) * 1.08);
    }
    renderer.render(scene, camera);
});

statusEl.textContent = 'Denah 3x3 m siap — pilih furnitur untuk mulai menata.';
renderList();

if (INITIAL_PRODUCT_ID && byId(INITIAL_PRODUCT_ID)) {
    addItem(byId(INITIAL_PRODUCT_ID)).catch(() => {});
}
</script>
@endpush
