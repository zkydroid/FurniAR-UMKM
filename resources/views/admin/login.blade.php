@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-md">
        <div class="mt-4 text-center sm:mt-10">
            <p class="eyebrow">Area terbatas</p>
            <h1 class="mt-2 font-display text-3xl font-semibold tracking-tight text-walnut-950">Masuk Dashboard</h1>
            <p class="mt-2 text-sm leading-relaxed text-stone-600">
                Masuk untuk mengelola produk, model 3D, dan mengunduh hasil kuesioner.
            </p>
        </div>

        <form method="POST" action="{{ route('login.store') }}" class="card mt-6 p-6 sm:p-7">
            @csrf

            <label class="block text-sm">
                <span class="font-semibold text-walnut-900">Email</span>
                <input type="email" name="email" required autofocus autocomplete="username"
                       value="{{ old('email') }}" placeholder="admin@furniar.id" class="input-field">
            </label>

            <label class="mt-4 block text-sm">
                <span class="font-semibold text-walnut-900">Kata sandi</span>
                <input type="password" name="password" required autocomplete="current-password"
                       placeholder="••••••••" class="input-field">
            </label>

            <label class="mt-4 flex cursor-pointer items-center gap-2 text-sm text-stone-600">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                       class="h-4 w-4 rounded accent-walnut-800">
                Ingat saya di perangkat ini
            </label>

            <button type="submit" class="btn-clay mt-6 w-full !py-3 !text-base">Masuk Dashboard</button>

            <div class="mt-5 rounded-2xl bg-sand px-4 py-3 text-xs leading-relaxed text-walnut-800">
                <p class="font-semibold">Akun awal (khusus pengembangan):</p>
                <p class="mt-0.5">Email: <span class="font-mono font-semibold">admin@furniar.id</span> · Kata sandi: <span class="font-mono font-semibold">admin123</span></p>
                <p class="mt-1 text-walnut-600">Ganti kata sandi (env `ADMIN_PASSWORD` + seed ulang) sebelum dipakai di luar lingkungan pengembangan.</p>
            </div>
        </form>
    </div>
@endsection
