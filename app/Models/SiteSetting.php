<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class SiteSetting extends Model
{
    use HasFactory;

    public const CACHE_KEY = 'site_settings.current';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'logo',
        'company_name',
        'address',
        'email',
        'phone',
        'whatsapp',
        'instagram',
        'linkedin',
        'facebook',
        'youtube',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /**
     * Retrieve the active site settings record with safe fallback defaults.
     */
    public static function current(): self
    {
        $attributes = Cache::remember(self::CACHE_KEY, now()->addMinutes(30), function (): ?array {
            $record = static::query()->first();

            return $record?->only([
                'id',
                'logo',
                'company_name',
                'address',
                'email',
                'phone',
                'whatsapp',
                'instagram',
                'linkedin',
                'facebook',
                'youtube',
            ]);
        });

        if (is_array($attributes)) {
            return (new self())->forceFill($attributes);
        }

        return new self([
            'company_name' => 'PT Pratama Solusi Teknologi',
            'address' => 'Jl. Rusa I No. 57, Nagri Kidul, Purwakarta, Jawa Barat 41111, Indonesia',
            'email' => 'office@pratamatechsolution.co.id',
            'phone' => '+62 851-2126-6700',
            'whatsapp' => '+62 851-2126-6700',
        ]);
    }

    public function logoUrl(): ?string
    {
        if (blank($this->logo)) {
            return null;
        }

        if (Str::startsWith($this->logo, ['http://', 'https://', '/'])) {
            return $this->logo;
        }

        if (Str::startsWith($this->logo, 'images/')) {
            return asset($this->logo);
        }

        return asset('storage/'.ltrim($this->logo, '/'));
    }

    public function whatsappUrl(): ?string
    {
        if (blank($this->whatsapp)) {
            return null;
        }

        if (Str::startsWith($this->whatsapp, ['http://', 'https://'])) {
            return $this->whatsapp;
        }

        $digits = preg_replace('/\D+/', '', $this->whatsapp);
        if (blank($digits)) {
            return null;
        }

        if (Str::startsWith($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        return 'https://wa.me/'.$digits;
    }

    /**
     * Return configured social media links keyed by platform identifier.
     *
     * @return array<string, array{label: string, url: string}>
     */
    public function socialLinks(): array
    {
        $items = [];

        if ($wa = $this->whatsappUrl()) {
            $items['whatsapp'] = ['label' => 'WhatsApp', 'url' => $wa];
        }

        $platforms = [
            'instagram' => 'Instagram',
            'linkedin' => 'LinkedIn',
            'youtube' => 'YouTube',
            'facebook' => 'Facebook',
        ];

        foreach ($platforms as $field => $label) {
            $value = $this->{$field};
            if (filled($value)) {
                $items[$field] = ['label' => $label, 'url' => $value];
            }
        }

        return $items;
    }
}
