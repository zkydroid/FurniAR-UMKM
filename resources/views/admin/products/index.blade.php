@extends('layouts.app')

@section('content')
    <header class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="eyebrow">Kelola katalog</p>
            <h1 class="mt-1.5 font-display text-3xl font-semibold tracking-tight text-walnut-950">Admin Produk</h1>
            <p class="mt-1.5 text-sm text-stone-600">Atur produk dan model 3D yang tampil di katalog &amp; AR.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.export-csv') }}"
               class="inline-flex items-center gap-2 rounded-full bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2 active:scale-[0.98]">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                Unduh CSV Kuesioner
            </a>
            <a href="{{ route('admin.products.create') }}" class="btn-clay">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Produk Baru
            </a>
        </div>
    </header>

    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <div class="card p-5">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-stone-500">Total produk</p>
            <p class="mt-1.5 font-display text-3xl font-semibold text-walnut-950">{{ $products->total() }}</p>
        </div>
        <div class="card p-5">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-stone-500">Respons kuesioner</p>
            <p class="mt-1.5 font-display text-3xl font-semibold text-walnut-950">{{ $surveyCount }}</p>
        </div>
        <div class="card flex items-center gap-4 p-5">
            <div class="flex-1">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-stone-500">Ekspor SmartPLS</p>
                <p class="mt-1 text-sm leading-relaxed text-stone-600">Satu baris per responden, kolom indikator datar AR1–MB4.</p>
            </div>
            <a href="{{ route('admin.export-csv') }}" class="btn-outline shrink-0 !px-4">Unduh</a>
        </div>
    </div>

    <div class="card mt-6 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[36rem] text-left text-sm">
                <thead>
                    <tr class="border-b border-walnut-900/10 bg-sand/60 text-[11px] uppercase tracking-[0.14em] text-walnut-600">
                        <th class="px-5 py-3.5 font-bold">Produk</th>
                        <th class="hidden px-5 py-3.5 font-bold sm:table-cell">UMKM</th>
                        <th class="hidden px-5 py-3.5 font-bold md:table-cell">Harga</th>
                        <th class="hidden px-5 py-3.5 font-bold lg:table-cell">Model</th>
                        <th class="px-5 py-3.5 text-right font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-walnut-900/5">
                    @forelse ($products as $product)
                        <tr class="transition hover:bg-cream">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    @if ($product->thumbnail_url)
                                        <img src="{{ $product->thumbnail_url }}" alt="" class="h-11 w-14 shrink-0 rounded-lg bg-sand object-cover ring-1 ring-walnut-900/10">
                                    @endif
                                    <div class="min-w-0">
                                        <span class="block truncate font-semibold text-walnut-950">{{ $product->name }}</span>
                                        <span class="block text-xs text-stone-500">{{ $product->dimensions }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="hidden px-5 py-3.5 text-stone-700 sm:table-cell">{{ $product->umkm_name }}</td>
                            <td class="hidden whitespace-nowrap px-5 py-3.5 font-medium text-walnut-900 md:table-cell">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</td>
                            <td class="hidden max-w-[220px] truncate px-5 py-3.5 text-xs text-stone-500 lg:table-cell" title="{{ $product->model_glb_path }}">{{ $product->model_glb_path }}</td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-1.5 whitespace-nowrap">
                                    <a href="{{ route('products.show', $product) }}" class="rounded-full px-3 py-1.5 text-xs font-semibold text-walnut-700 ring-1 ring-walnut-300 transition hover:bg-walnut-800 hover:text-white">Lihat</a>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="rounded-full px-3 py-1.5 text-xs font-semibold text-clay-700 ring-1 ring-clay-600/30 transition hover:bg-clay-600 hover:text-white">Ubah</a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                          onsubmit="return confirm('Hapus produk ini beserta file modelnya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-full px-3 py-1.5 text-xs font-semibold text-red-600 ring-1 ring-red-600/25 transition hover:bg-red-600 hover:text-white">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-stone-500">
                                Belum ada produk. <a href="{{ route('admin.products.create') }}" class="font-semibold text-clay-700 hover:underline">Tambahkan produk pertama Anda</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5 flex max-w-full justify-center overflow-x-auto px-1 pb-1 [&_nav]:shrink-0 [&_nav]:shadow-sm">{{ $products->links() }}</div>
@endsection
