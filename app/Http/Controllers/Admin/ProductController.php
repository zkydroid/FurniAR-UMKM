<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\SurveyController;
use App\Models\Product;
use App\Models\SurveyResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products.index', [
            'products' => Product::query()->latest()->paginate(20),
            'surveyCount' => SurveyResponse::count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.create', ['product' => new Product]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request, true);

        Product::create([
            ...$validated,
            'thumbnail_path' => $this->storeFile($request, 'thumbnail', 'thumbnails'),
            'model_glb_path' => $this->storeFile($request, 'model_glb', 'models'),
            'model_usdz_path' => $this->storeFile($request, 'model_usdz', 'models'),
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request, false);

        $data = $validated;
        $data['thumbnail_path'] = $this->storeFile($request, 'thumbnail', 'thumbnails', $product->thumbnail_path);
        $data['model_glb_path'] = $this->storeFile($request, 'model_glb', 'models', $product->model_glb_path);
        $data['model_usdz_path'] = $this->storeFile($request, 'model_usdz', 'models', $product->model_usdz_path);

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        foreach ([$product->thumbnail_path, $product->model_glb_path, $product->model_usdz_path] as $path) {
            if ($path && ! str_starts_with($path, 'http')) {
                Storage::disk('public')->delete($path);
            }
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    /** Download all survey responses as CSV (flat columns, for SmartPLS import). */
    public function exportCsv(): StreamedResponse
    {
        $answerKeys = SurveyController::answerKeys();

        return response()->streamDownload(function () use ($answerKeys) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel reads accented/dash characters correctly.

            fputcsv($out, array_merge(
                ['id', 'product_id', 'product_name', 'ar_session_id', 'ar_duration_seconds', 'respondent_age', 'respondent_gender', 'screening_ar_experience', 'screening_furniture_consumer'],
                $answerKeys,
                ['created_at']
            ));

            SurveyResponse::query()
                ->with(['product', 'arSession'])
                ->orderBy('id')
                ->chunk(200, function ($rows) use ($out, $answerKeys) {
                    foreach ($rows as $row) {
                        $answers = $row->answers ?? [];

                        fputcsv($out, array_merge(
                            [
                                $row->id,
                                $row->product_id,
                                $row->product?->name,
                                $row->ar_session_id,
                                $row->arSession?->duration_seconds,
                                $row->respondent_age,
                                $row->respondent_gender,
                                $row->screening_ar_experience,
                                $row->screening_furniture_consumer,
                            ],
                            array_map(fn ($key) => $answers[$key] ?? null, $answerKeys),
                            [$row->created_at?->toDateTimeString()]
                        ));
                    }
                });

            fclose($out);
        }, 'survey-responses-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function validateProduct(Request $request, bool $isCreate): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'umkm_name' => ['required', 'string', 'max:255'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'price' => ['required', 'numeric', 'min:0'],
            'dimensions' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'thumbnail' => ['nullable', 'image', 'max:5120'],
            'model_glb' => [$isCreate ? 'required' : 'nullable', 'file', 'max:5120'],
            'model_usdz' => ['nullable', 'file', 'max:5120'],
        ]);

        foreach (['model_glb' => 'glb', 'model_usdz' => 'usdz'] as $field => $ext) {
            if ($request->hasFile($field)
                && strtolower($request->file($field)->getClientOriginalExtension()) !== $ext) {
                abort(422, "File {$field} harus berformat .{$ext}.");
            }
        }

        unset($validated['thumbnail'], $validated['model_glb'], $validated['model_usdz']);

        return $validated;
    }

    private function storeFile(Request $request, string $field, string $directory, ?string $current = null): ?string
    {
        if (! $request->hasFile($field)) {
            return $current;
        }

        if ($current && ! str_starts_with($current, 'http')) {
            Storage::disk('public')->delete($current);
        }

        return $request->file($field)->store($directory, 'public');
    }
}
