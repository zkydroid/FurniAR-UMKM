<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\SurveyResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SurveyController extends Controller
{
    /**
     * Likert items grouped by research construct. Keys become CSV columns.
     *
     * Model (proposal): Augmented Reality (X, eksogen) -> Pengalaman
     * Konsumen (Z, mediasi) -> Minat Beli (Y, endogen). Item codes are kept
     * as AR/PK/MB so responses collected earlier stay comparable in exports.
     */
    public const GROUPS = [
        'Augmented Reality (X) · Variabel Eksogen' => [
            'AR1' => 'Fitur AR membantu saya memvisualisasikan produk di ruangan saya.',
            'AR2' => 'Model 3D dalam AR menampilkan desain, warna, dan ukuran produk secara realistis dan jelas.',
            'AR3' => 'Saya mudah memutar dan memperbesar model produk dalam tampilan AR.',
            'AR4' => 'Informasi ukuran/produk dalam AR mudah saya pahami.',
        ],
        'Pengalaman Konsumen (Z) · Variabel Mediasi' => [
            'PK1' => 'Mencoba AR terasa menyenangkan bagi saya.',
            'PK2' => 'Pengalaman AR membuat saya seolah-olah produk berada di ruangan saya.',
            'PK3' => 'Saya merasa puas dengan pengalaman mencoba produk melalui AR.',
            'PK4' => 'Pengalaman AR lebih membantu daripada hanya melihat foto katalog.',
        ],
        'Minat Beli (Y) · Variabel Endogen' => [
            'MB1' => 'Saya tertarik membeli produk UMKM ini setelah mencoba AR.',
            'MB2' => 'Saya ingin mencari informasi lebih lanjut tentang produk ini.',
            'MB3' => 'Saya mempertimbangkan untuk membeli produk ini dalam waktu dekat.',
            'MB4' => 'Saya bersedia merekomendasikan produk ini kepada orang lain.',
        ],
    ];

    public static function answerKeys(): array
    {
        return array_merge(...array_values(array_map(
            fn (array $items) => array_keys($items),
            self::GROUPS
        )));
    }

    public function create(?Product $product = null): View
    {
        return view('survey.create', [
            'product' => $product,
            'products' => Product::query()->orderBy('name')->get(),
            'groups' => self::GROUPS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $rules = [
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'ar_session_id' => ['nullable', 'integer', 'exists:ar_sessions,id'],
            'respondent_age' => ['required', 'string', 'max:50'],
            'respondent_gender' => ['required', 'in:Laki-laki,Perempuan'],
            // Purposive sampling criteria (proposal, Metode Tahap 3):
            // only consumers who have used/seen AR may submit.
            'screening_ar_experience' => ['required', 'in:Ya'],
            'screening_furniture_consumer' => ['required', 'in:Ya'],
            'answers' => ['required', 'array'],
        ];

        foreach (self::answerKeys() as $key) {
            $rules['answers.'.$key] = ['required', 'integer', 'between:1,5'];
        }

        $validated = $request->validate($rules, [
            'screening_ar_experience.required' => 'Pertanyaan kriteria responden wajib dijawab.',
            'screening_ar_experience.in' => 'Kuesioner ini hanya untuk responden yang pernah menggunakan atau melihat AR pada produk furniture.',
            'screening_furniture_consumer.required' => 'Pertanyaan kriteria responden wajib dijawab.',
            'screening_furniture_consumer.in' => 'Kuesioner ini hanya untuk konsumen/calon konsumen produk furniture UMKM.',
        ]);

        $answers = [];
        foreach (self::answerKeys() as $key) {
            $answers[$key] = (int) $validated['answers'][$key];
        }

        SurveyResponse::create([
            'ar_session_id' => $validated['ar_session_id'] ?? null,
            'product_id' => $validated['product_id'] ?? null,
            'respondent_age' => $validated['respondent_age'],
            'respondent_gender' => $validated['respondent_gender'],
            'screening_ar_experience' => $validated['screening_ar_experience'],
            'screening_furniture_consumer' => $validated['screening_furniture_consumer'],
            'answers' => $answers,
        ]);

        return redirect()
            ->route('survey.create', ['product' => $validated['product_id']])
            ->with('success', 'Terima kasih, jawaban kuesioner Anda sudah tersimpan.');
    }
}
