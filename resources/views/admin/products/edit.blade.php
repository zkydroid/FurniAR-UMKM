@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-3xl">
        <p class="eyebrow">Admin · Ubah produk</p>
        <h1 class="mt-1.5 font-display text-3xl font-semibold tracking-tight text-walnut-950">{{ $product->name }}</h1>
        <p class="mt-1.5 text-sm text-stone-600">Perbarui data dan file model. File yang tidak diganti akan tetap dipakai.</p>

        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data"
              class="card mt-6 p-4 sm:p-7">
            @csrf
            @method('PUT')
            @include('admin.products.form', ['product' => $product])

            <div class="mt-7 flex flex-wrap items-center gap-2 border-t border-walnut-900/10 pt-6">
                <button type="submit" class="btn-clay !px-6">Simpan Perubahan</button>
                <a href="{{ route('admin.products.index') }}" class="btn-outline">Batal</a>
                <a href="{{ route('products.show', $product) }}" class="ml-auto text-sm font-medium text-walnut-700 hover:text-clay-700 hover:underline">Lihat di katalog →</a>
            </div>
        </form>
    </div>
@endsection
