@props(['product'])

<div class="grid gap-5 sm:grid-cols-2">
    <label class="block text-sm">
        <span class="font-semibold text-walnut-900">Nama produk <span class="text-clay-600">*</span></span>
        <input type="text" name="name" required maxlength="255" value="{{ old('name', $product->name) }}"
               placeholder="cth. Sofa Tamu 3 Dudukan ‘Kirana’" class="input-field">
    </label>

    <label class="block text-sm">
        <span class="font-semibold text-walnut-900">Nama UMKM <span class="text-clay-600">*</span></span>
        <input type="text" name="umkm_name" required maxlength="255" value="{{ old('umkm_name', $product->umkm_name) }}"
               placeholder="cth. Griya Mebel Jepara" class="input-field">
    </label>

    <label class="block text-sm">
        <span class="font-semibold text-walnut-900">Nomor WhatsApp <span class="text-clay-600">*</span></span>
        <input type="text" name="whatsapp_number" required maxlength="30" value="{{ old('whatsapp_number', $product->whatsapp_number) }}"
               placeholder="cth. 62812…" class="input-field">
    </label>

    <label class="block text-sm">
        <span class="font-semibold text-walnut-900">Harga (Rp) <span class="text-clay-600">*</span></span>
        <input type="number" name="price" required min="0" step="0.01" value="{{ old('price', $product->price) }}"
               placeholder="cth. 4850000" class="input-field">
    </label>

    <label class="block text-sm sm:col-span-2">
        <span class="font-semibold text-walnut-900">Dimensi <span class="text-clay-600">*</span> <span class="font-normal text-stone-500">(cth. 120 x 60 x 75 cm)</span></span>
        <input type="text" name="dimensions" required maxlength="100" value="{{ old('dimensions', $product->dimensions) }}"
               placeholder="120 x 60 x 75 cm" class="input-field">
    </label>

    <label class="block text-sm sm:col-span-2">
        <span class="font-semibold text-walnut-900">Deskripsi</span>
        <textarea name="description" rows="4" placeholder="Material, keunggulan, dan catatan produk…"
                  class="input-field resize-y">{{ old('description', $product->description) }}</textarea>
    </label>

    <label class="block rounded-2xl bg-cream p-4 text-sm ring-1 ring-walnut-900/5">
        <span class="font-semibold text-walnut-900">Thumbnail</span>
        <span class="block text-xs text-stone-500">Gambar produk, maks. 5 MB.</span>
        <input type="file" name="thumbnail" accept="image/*"
               class="mt-2 w-full text-sm text-stone-600 file:mr-3 file:rounded-full file:border-0 file:bg-walnut-800 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-walnut-700">
        @if ($product->thumbnail_path)
            <span class="mt-2 block truncate text-xs text-stone-500" title="{{ $product->thumbnail_path }}">Saat ini: {{ $product->thumbnail_path }} — unggah baru untuk mengganti.</span>
        @endif
    </label>

    <label class="block rounded-2xl bg-cream p-4 text-sm ring-1 ring-walnut-900/5">
        <span class="font-semibold text-walnut-900">Model .usdz untuk iOS</span>
        <span class="block text-xs text-stone-500">Opsional, maks. 5 MB.</span>
        <input type="file" name="model_usdz" accept=".usdz"
               class="mt-2 w-full text-sm text-stone-600 file:mr-3 file:rounded-full file:border-0 file:bg-walnut-800 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-walnut-700">
        @if ($product->model_usdz_path)
            <span class="mt-2 block truncate text-xs text-stone-500" title="{{ $product->model_usdz_path }}">Saat ini: {{ $product->model_usdz_path }}</span>
        @endif
    </label>

    <label class="block rounded-2xl bg-clay-50 p-4 text-sm ring-1 ring-clay-600/15 sm:col-span-2">
        <span class="font-semibold text-walnut-900">Model .glb untuk Web/Android {{ $product->exists ? '' : '*' }}</span>
        <span class="block text-xs text-stone-500">Wajib untuk ditampilkan dalam 3D/AR, maks. 5 MB. Gunakan model berskala meter agar AR tepat 1:1.</span>
        <input type="file" name="model_glb" accept=".glb" @required(! $product->exists)
               class="mt-2 w-full text-sm text-stone-600 file:mr-3 file:rounded-full file:border-0 file:bg-clay-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-clay-500">
        @if ($product->model_glb_path)
            <span class="mt-2 block truncate text-xs text-stone-500" title="{{ $product->model_glb_path }}">Saat ini: {{ $product->model_glb_path }} — unggah baru untuk mengganti.</span>
        @endif
    </label>
</div>
