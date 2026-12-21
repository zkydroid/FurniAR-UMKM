@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-3xl">
        <header class="text-center">
            <p class="eyebrow">Penelitian · ±2 menit</p>
            <h1 class="mt-2 font-display text-3xl font-semibold tracking-tight text-walnut-950 sm:text-4xl">Kuesioner Penelitian</h1>
            <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-stone-600">
                Penelitian ini menguji model pengaruh <em>Augmented Reality</em> (X) terhadap
                <em>Pengalaman Konsumen</em> (Z) sebagai variabel mediasi, serta <em>Minat Beli</em> (Y)
                produk furniture pada UMKM. Kuesioner terstruktur skala Likert ini khusus bagi
                konsumen/calon konsumen furniture UMKM yang pernah menggunakan atau melihat AR.
                Jawablah berdasarkan pengalaman Anda — tidak ada jawaban benar atau salah.
            </p>

            <dl class="mx-auto mt-6 grid max-w-xl grid-cols-5 overflow-hidden rounded-2xl bg-white text-center shadow-sm ring-1 ring-walnut-900/10" aria-label="Keterangan skala Likert">
                @foreach ([1 => 'Sangat tidak setuju', 2 => 'Tidak setuju', 3 => 'Netral', 4 => 'Setuju', 5 => 'Sangat setuju'] as $score => $label)
                    <div class="px-1 py-2.5 {{ $loop->index < 4 ? 'border-r border-walnut-900/5' : '' }}">
                        <dt class="font-display text-base font-semibold text-clay-700">{{ $score }}</dt>
                        <dd class="mt-0.5 hidden text-[10px] leading-tight text-stone-500 sm:block">{{ $label }}</dd>
                    </div>
                @endforeach
            </dl>
            <p class="mt-2 text-xs text-stone-500">1 = Sangat tidak setuju · 5 = Sangat setuju. Semua pertanyaan wajib diisi.</p>
        </header>

        <form id="survey-form" method="POST" action="{{ route('survey.store') }}" class="mt-8 space-y-6">
            @csrf
            <input type="hidden" name="ar_session_id" id="ar-session-id" value="">

            {{-- Sticky progress + section navigation --}}
            <div class="sticky top-[57px] z-30 -mx-1 bg-cream/90 px-1 py-2 backdrop-blur-sm sm:top-[65px]">
                <div class="flex items-center justify-between gap-3 text-xs font-medium text-walnut-800">
                    <span id="progress-label">0 dari 16 pertanyaan terisi</span>
                    <span id="progress-pct" class="font-display text-sm font-semibold text-clay-700">0%</span>
                </div>
                <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-walnut-900/10" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" id="progress-wrap">
                    <div id="progress-bar" class="h-full w-0 rounded-full bg-gradient-to-r from-clay-500 to-clay-700 transition-all duration-300"></div>
                </div>
                <nav class="mt-2.5 flex gap-1.5 overflow-x-auto pb-0.5" aria-label="Navigasi bagian kuesioner">
                    <a href="#kriteria" class="shrink-0 rounded-full border border-walnut-300 bg-white/80 px-3 py-1.5 text-[11px] font-semibold text-walnut-800 transition hover:bg-walnut-800 hover:text-white">Kriteria</a>
                    <a href="#responden" class="shrink-0 rounded-full border border-walnut-300 bg-white/80 px-3 py-1.5 text-[11px] font-semibold text-walnut-800 transition hover:bg-walnut-800 hover:text-white">Responden</a>
                    <a href="#group-0" class="shrink-0 rounded-full border border-walnut-300 bg-white/80 px-3 py-1.5 text-[11px] font-semibold text-walnut-800 transition hover:bg-walnut-800 hover:text-white">AR (X)</a>
                    <a href="#group-1" class="shrink-0 rounded-full border border-walnut-300 bg-white/80 px-3 py-1.5 text-[11px] font-semibold text-walnut-800 transition hover:bg-walnut-800 hover:text-white">Pengalaman (Z)</a>
                    <a href="#group-2" class="shrink-0 rounded-full border border-walnut-300 bg-white/80 px-3 py-1.5 text-[11px] font-semibold text-walnut-800 transition hover:bg-walnut-800 hover:text-white">Minat Beli (Y)</a>
                </nav>
            </div>

            <section id="kriteria" class="card scroll-mt-40 p-5 sm:p-7" aria-labelledby="kriteria-title">
                <h2 id="kriteria-title" class="flex items-center gap-3 font-display text-xl font-semibold text-walnut-950">
                    <span class="section-badge flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-walnut-800 text-sm font-bold text-white">✓</span>
                    Kriteria Responden
                </h2>
                <p class="mt-2 text-sm leading-relaxed text-stone-600">
                    Sesuai metode purposive sampling pada proposal, kuesioner ini hanya dapat diisi oleh
                    responden yang memenuhi kedua kriteria berikut:
                </p>

                @php
                    $screenings = [
                        'screening_ar_experience' => 'Apakah Anda pernah menggunakan atau melihat fitur Augmented Reality (AR) untuk memvisualisasikan atau mengevaluasi produk furniture?',
                        'screening_furniture_consumer' => 'Apakah Anda merupakan konsumen atau calon konsumen produk furniture UMKM?',
                    ];
                @endphp

                <div class="mt-4 space-y-5">
                    @foreach ($screenings as $name => $question)
                        <fieldset class="text-sm">
                            <legend class="font-medium leading-relaxed text-walnut-900">{{ $question }}</legend>
                            <div class="mt-2.5 flex flex-wrap gap-2">
                                @foreach (['Ya', 'Tidak'] as $option)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="{{ $name }}" value="{{ $option }}" required
                                               @checked(old($name) === $option) class="peer sr-only">
                                        <span class="inline-flex min-w-20 justify-center rounded-full border border-walnut-300 bg-white px-5 py-2.5 text-sm font-medium text-walnut-800 transition peer-checked:border-walnut-800 peer-checked:bg-walnut-800 peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-clay-500 peer-focus-visible:ring-offset-2 hover:border-walnut-500">
                                            {{ $option }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    @endforeach
                </div>

                <div id="screening-warning" class="mt-5 hidden rounded-2xl bg-amber-50 px-4 py-3 text-sm leading-relaxed text-amber-900 ring-1 ring-amber-600/20" role="alert">
                    Maaf, Anda belum memenuhi kriteria responden penelitian ini, sehingga jawaban tidak dapat dikirim.
                    Kuesioner hanya untuk yang pernah menggunakan/melihat AR sebagai konsumen atau calon konsumen furniture UMKM.
                </div>
            </section>

            <section id="responden" class="card scroll-mt-40 p-5 sm:p-7" aria-labelledby="responden-title">
                <h2 id="responden-title" class="flex items-center gap-3 font-display text-xl font-semibold text-walnut-950">
                    <span class="section-badge flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-walnut-800 text-sm font-bold text-white">1</span>
                    Data Responden
                </h2>

                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <label class="block text-sm">
                        <span class="font-semibold text-walnut-900">Produk yang dicoba</span>
                        <select name="product_id" class="input-field">
                            <option value="">— Pilih produk —</option>
                            @foreach ($products as $item)
                                <option value="{{ $item->id }}"
                                    @selected(old('product_id', $product?->id) == $item->id)>
                                    {{ $item->name }} ({{ $item->umkm_name }})
                                </option>
                            @endforeach
                        </select>
                    </label>

                    <label class="block text-sm">
                        <span class="font-semibold text-walnut-900">Kelompok usia</span>
                        <select name="respondent_age" required class="input-field">
                            <option value="">— Pilih usia —</option>
                            @foreach (['< 18 tahun', '18–24 tahun', '25–34 tahun', '35–44 tahun', '45–54 tahun', '> 54 tahun'] as $age)
                                <option value="{{ $age }}" @selected(old('respondent_age') === $age)>{{ $age }}</option>
                            @endforeach
                        </select>
                    </label>

                    <fieldset class="text-sm sm:col-span-2">
                        <legend class="font-semibold text-walnut-900">Jenis kelamin</legend>
                        <div class="mt-2.5 flex flex-wrap gap-2">
                            @foreach (['Laki-laki', 'Perempuan'] as $gender)
                                <label class="cursor-pointer">
                                    <input type="radio" name="respondent_gender" value="{{ $gender }}" required
                                           @checked(old('respondent_gender') === $gender) class="peer sr-only">
                                    <span class="inline-flex rounded-full border border-walnut-300 bg-white px-5 py-2.5 text-sm font-medium text-walnut-800 transition peer-checked:border-walnut-800 peer-checked:bg-walnut-800 peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-clay-500 peer-focus-visible:ring-offset-2 hover:border-walnut-500">
                                        {{ $gender }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                </div>
            </section>

            @foreach ($groups as $groupName => $items)
                <section id="group-{{ $loop->index }}" data-group-section class="card scroll-mt-40 p-5 sm:p-7" aria-label="{{ $groupName }}">
                    <h2 class="flex items-center gap-3 font-display text-xl font-semibold text-walnut-950">
                        <span class="section-badge flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-walnut-800 text-sm font-bold text-white">{{ $loop->iteration + 1 }}</span>
                        {{ $groupName }}
                    </h2>

                    <div class="mt-2 divide-y divide-walnut-900/5">
                        @foreach ($items as $code => $statement)
                            <fieldset class="py-5" data-question>
                                <legend class="text-[15px] leading-relaxed text-stone-800">
                                    <span class="q-code mr-1.5 inline-flex rounded-md bg-clay-50 px-1.5 py-0.5 font-mono text-xs font-bold text-clay-700 ring-1 ring-clay-600/15 transition-colors">{{ $code }}</span>
                                    {{ $statement }}
                                </legend>
                                <div class="mt-3.5 flex flex-wrap gap-2" role="radiogroup" aria-label="Skor untuk {{ $code }}">
                                    @for ($score = 1; $score <= 5; $score++)
                                        <label class="cursor-pointer">
                                            <input type="radio" name="answers[{{ $code }}]" value="{{ $score }}" required
                                                   @checked((int) old("answers.{$code}") === $score) class="peer sr-only">
                                            <span title="{{ $score }}" aria-label="Skor {{ $score }}"
                                                  class="flex h-10 w-10 items-center justify-center rounded-full sm:h-11 sm:w-11 border border-walnut-300 bg-white font-display text-base font-semibold text-walnut-800 transition hover:border-clay-500 hover:bg-clay-50 peer-checked:border-clay-600 peer-checked:bg-clay-600 peer-checked:text-white peer-checked:shadow peer-focus-visible:ring-2 peer-focus-visible:ring-clay-500 peer-focus-visible:ring-offset-2">
                                                {{ $score }}
                                            </span>
                                        </label>
                                    @endfor
                                    <span class="ml-1 hidden items-center text-[11px] text-stone-400 sm:flex">1 = STS · 5 = SS</span>
                                </div>
                            </fieldset>
                        @endforeach
                    </div>
                </section>
            @endforeach

            <div class="flex flex-col items-center gap-3 pb-2">
                <p id="incomplete-msg" class="hidden max-w-md rounded-2xl bg-amber-50 px-4 py-3 text-center text-sm leading-relaxed text-amber-900 ring-1 ring-amber-600/20" role="alert"></p>
                <button type="submit" id="survey-submit" class="btn-walnut w-full !px-8 !py-3.5 !text-base sm:w-auto">
                    Kirim Jawaban
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </button>
                <p class="text-xs text-stone-500">Jawaban tersimpan anonym dan hanya digunakan untuk analisis penelitian.</p>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    // Link this response to the most recent anonymous AR session on this device, if any.
    try {
        var id = localStorage.getItem('furniar_last_ar_session_id');
        if (id) document.getElementById('ar-session-id').value = id;
    } catch (e) {}

    var form = document.getElementById('survey-form');
    var submitBtn = document.getElementById('survey-submit');
    var warning = document.getElementById('screening-warning');
    var incompleteMsg = document.getElementById('incomplete-msg');
    var filledCount = 0;
    var totalCount = 0;

    function radioChecked(name) {
        return !!document.querySelector('input[name="' + name + '"]:checked');
    }

    function setSectionComplete(sectionEl, complete) {
        if (!sectionEl) return;
        var badge = sectionEl.querySelector('.section-badge');
        if (!badge) return;
        badge.classList.toggle('bg-emerald-600', complete);
        badge.classList.toggle('bg-walnut-800', !complete);
    }

    // Purposive screening gate: ineligible respondents cannot submit.
    function updateGate() {
        var ineligible = false;
        ['screening_ar_experience', 'screening_furniture_consumer'].forEach(function (name) {
            var sel = document.querySelector('input[name="' + name + '"]:checked');
            if (sel && sel.value === 'Tidak') ineligible = true;
        });
        if (warning) warning.classList.toggle('hidden', !ineligible);
        if (submitBtn) {
            submitBtn.disabled = ineligible;
            submitBtn.style.opacity = ineligible ? '0.5' : '1';
        }
    }

    function updateProgress() {
        var filled = 0;
        var total = 0;

        ['screening_ar_experience', 'screening_furniture_consumer'].forEach(function (name) {
            total++;
            if (radioChecked(name)) filled++;
        });
        var kriteriaDone = radioChecked('screening_ar_experience') && radioChecked('screening_furniture_consumer');
        setSectionComplete(document.getElementById('kriteria'), kriteriaDone);

        total += 2; // age select + gender radio
        var ageEl = document.querySelector('select[name="respondent_age"]');
        var ageDone = !!(ageEl && ageEl.value);
        var genderDone = radioChecked('respondent_gender');
        if (ageDone) filled++;
        if (genderDone) filled++;
        setSectionComplete(document.getElementById('responden'), ageDone && genderDone);

        document.querySelectorAll('fieldset[data-question]').forEach(function (fs) {
            total++;
            var input = fs.querySelector('input[type="radio"]');
            var done = !!(input && radioChecked(input.name));
            fs.classList.toggle('is-answered', done);
            if (done) filled++;
        });

        document.querySelectorAll('[data-group-section]').forEach(function (sec) {
            var items = sec.querySelectorAll('fieldset[data-question]');
            var all = items.length > 0;
            items.forEach(function (fs) { if (!fs.classList.contains('is-answered')) all = false; });
            setSectionComplete(sec, all);
        });

        filledCount = filled;
        totalCount = total;
        var pct = total > 0 ? Math.round((filled / total) * 100) : 0;
        var bar = document.getElementById('progress-bar');
        if (bar) bar.style.width = pct + '%';
        var wrap = document.getElementById('progress-wrap');
        if (wrap) wrap.setAttribute('aria-valuenow', String(pct));
        var label = document.getElementById('progress-label');
        if (label) label.textContent = filled + ' dari ' + total + ' pertanyaan terisi';
        var pctEl = document.getElementById('progress-pct');
        if (pctEl) pctEl.textContent = pct + '%';
    }

    function firstMissing() {
        if (!radioChecked('screening_ar_experience') || !radioChecked('screening_furniture_consumer')) {
            return document.getElementById('kriteria');
        }
        var ageEl = document.querySelector('select[name="respondent_age"]');
        if (!ageEl || !ageEl.value) return ageEl || document.getElementById('responden');
        if (!radioChecked('respondent_gender')) return document.getElementById('responden');
        return document.querySelector('fieldset[data-question]:not(.is-answered)');
    }

    if (form) {
        form.addEventListener('change', function () { updateGate(); updateProgress(); });
    }

    if (submitBtn) {
        submitBtn.addEventListener('click', function (e) {
            var el = firstMissing();
            if (!el) return;
            e.preventDefault();
            var remaining = Math.max(totalCount - filledCount, 1);
            if (incompleteMsg) {
                incompleteMsg.textContent = 'Masih ada ' + remaining + ' pertanyaan yang belum dijawab. Kami telah mengarahkan Anda ke bagian yang belum terisi — lengkapi dulu sebelum mengirim.';
                incompleteMsg.classList.remove('hidden');
            }
            el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            el.classList.add('ring-2', 'ring-red-400', 'rounded-2xl');
            setTimeout(function () { el.classList.remove('ring-2', 'ring-red-400', 'rounded-2xl'); }, 2600);
        });
    }

    updateGate();
    updateProgress();
})();
</script>
@endpush
