<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use ZipArchive;

class EditorPackageController extends Controller
{
    /**
     * Store a room arrangement exported from the editor (GLB + USDZ) under a
     * random token, and return its AR viewer URL. The USDZ textures (PNG)
     * are recompressed to JPEG server-side so packages stay light.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'glb' => ['required', 'file', 'max:5120'],
            'usdz' => ['nullable', 'file', 'max:10240'],
            'items' => ['required', 'string'],
        ]);

        if (strtolower($request->file('glb')->getClientOriginalExtension()) !== 'glb') {
            abort(422, 'File model harus berformat .glb.');
        }

        $items = json_decode($request->input('items'), true);
        if (! is_array($items) || count($items) < 1 || count($items) > 12) {
            abort(422, 'Susunan furnitur tidak valid.');
        }

        $items = array_map(fn ($item) => [
            'name' => Str::limit((string) ($item['name'] ?? 'Furniture'), 120, ''),
            'price' => is_numeric($item['price'] ?? null) ? (float) $item['price'] : 0,
        ], $items);

        $token = Str::random(32);
        $dir = storage_path('app/public/packages');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $request->file('glb')->storeAs('packages', $token.'.glb', 'public');

        $usdzPath = null;
        if ($request->hasFile('usdz')) {
            $usdzPath = $token.'.usdz';
            $this->recompressUsdzTextures(
                $request->file('usdz')->getRealPath(),
                storage_path('app/public/packages/'.$usdzPath)
            );
        }

        Storage::disk('public')->put(
            'packages/'.$token.'.json',
            json_encode(['items' => $items], JSON_UNESCAPED_UNICODE)
        );

        return response()->json([
            'token' => $token,
            'viewer_url' => route('editor.package.show', $token),
            'glb_url' => asset('storage/packages/'.$token.'.glb'),
            'usdz_url' => $usdzPath ? asset('storage/packages/'.$usdzPath) : null,
        ]);
    }

    public function show(string $token): View
    {
        abort_unless(preg_match('/^[A-Za-z0-9]{24,}$/', $token), 404);

        $manifestPath = 'packages/'.$token.'.json';
        abort_unless(Storage::disk('public')->exists($manifestPath), 404);

        $items = json_decode(Storage::disk('public')->get($manifestPath), true)['items'] ?? [];
        $total = array_sum(array_column($items, 'price'));

        return view('editor.package', [
            'token' => $token,
            'items' => $items,
            'total' => $total,
            'glbUrl' => asset('storage/packages/'.$token.'.glb'),
            'usdzUrl' => Storage::disk('public')->exists('packages/'.$token.'.usdz')
                ? asset('storage/packages/'.$token.'.usdz')
                : null,
        ]);
    }

    /**
     * Rewrite a USDZ (zip) replacing PNG textures with JPEG (max 1024px,
     * quality 82) and updating .usda references. Falls back to a plain copy
     * when Zip/GD handling is unavailable.
     */
    private function recompressUsdzTextures(string $inputPath, string $outputPath): void
    {
        if (! class_exists(ZipArchive::class) || ! extension_loaded('gd')) {
            copy($inputPath, $outputPath);

            return;
        }

        $in = new ZipArchive();
        if ($in->open($inputPath) !== true) {
            copy($inputPath, $outputPath);

            return;
        }

        $entries = [];
        $renames = [];
        for ($i = 0; $i < $in->numFiles; $i++) {
            $stat = $in->statIndex($i);
            $name = $stat['name'];
            $data = $in->getFromIndex($i);

            if (str_starts_with($name, 'textures/') && str_ends_with(strtolower($name), '.png')) {
                $img = @imagecreatefromstring($data);
                if ($img !== false) {
                    $w = imagesx($img);
                    $h = imagesy($img);
                    $scale = min(1, 1024 / max($w, $h));
                    if ($scale < 1) {
                        $img = imagescale($img, (int) round($w * $scale), (int) round($h * $scale));
                    }
                    ob_start();
                    imagejpeg($img, null, 82);
                    $jpg = ob_get_clean();
                    imagedestroy($img);

                    $newName = preg_replace('/\.png$/i', '.jpg', $name);
                    $renames[basename($name)] = basename($newName);
                    $entries[$newName] = $jpg;
                    continue;
                }
            }

            $entries[$name] = $data;
        }
        $in->close();

        foreach ($entries as $name => $data) {
            if (str_ends_with($name, '.usda')) {
                foreach ($renames as $old => $new) {
                    $data = str_replace($old, $new, $data);
                }
                $entries[$name] = $data;
            }
        }

        $out = new ZipArchive();
        if ($out->open($outputPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            copy($inputPath, $outputPath);

            return;
        }
        foreach ($entries as $name => $data) {
            $out->addFromString($name, $data);
            $out->setCompressionName($name, ZipArchive::CM_STORE);
        }
        $out->close();
    }
}
