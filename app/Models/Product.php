<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'umkm_name',
        'whatsapp_number',
        'price',
        'dimensions',
        'description',
        'thumbnail_path',
        'model_glb_path',
        'model_usdz_path',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function arSessions(): HasMany
    {
        return $this->hasMany(ArSession::class);
    }

    public function surveyResponses(): HasMany
    {
        return $this->hasMany(SurveyResponse::class);
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->assetUrl($this->thumbnail_path);
    }

    public function getModelGlbUrlAttribute(): ?string
    {
        return $this->assetUrl($this->model_glb_path);
    }

    public function getModelUsdzUrlAttribute(): ?string
    {
        return $this->assetUrl($this->model_usdz_path);
    }

    public function getWhatsappUrlAttribute(): string
    {
        $number = preg_replace('/\D+/', '', (string) $this->whatsapp_number) ?? '';
        if (str_starts_with($number, '0')) {
            $number = '62'.substr($number, 1);
        }

        $message = "Halo {$this->umkm_name}, saya tertarik dengan produk {$this->name} ({$this->dimensions}).";

        return 'https://wa.me/'.$number.'?text='.urlencode($message);
    }

    private function assetUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return str_starts_with($path, 'http://') || str_starts_with($path, 'https://')
            ? $path
            : asset('storage/'.$path);
    }
}
