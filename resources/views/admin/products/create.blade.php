@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-3xl">
        <p class="eyebrow">Admin · Produk baru</p>
        <h1 class="mt-1.5 font-display text-3xl font-semibold tracking-tight text-walnut-950">Tambah Produk</h1>
        <p class="mt-1.5 text-sm text-stone-600">Lengkapi data UMKM, harga, ukuran, lalu unggah model .glb agar produk bisa dilihat dalam 3D/AR.</p>

        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data"
              class="card mt-6 p-4 sm:p-7">
            @csrf
            @include('admin.products.form', ['product' => $product])

            <div class="mt-7 flex flex-wrap gap-2 border-t border-walnut-900/10 pt-6">
                <button type="submit" class="btn-clay !px-6">Simpan Produk</button>
                <a href="{{ route('admin.products.index') }}" class="btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection
