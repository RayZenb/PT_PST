<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'about',
        'goal',
        'vision',
        'mission',
    ];

    /**
     * Retrieve the primary company profile record with safe fallback values.
     */
    public static function current(): self
    {
        return static::query()->first() ?? new self([
            'about' => 'PT Pratama Solusi Teknologi adalah perusahaan teknologi informasi yang bergerak di bidang pengembangan aplikasi web, mobile, implementasi ERP, infrastruktur jaringan komputer, multimedia, periklanan, dan event organizer.',
            'goal' => 'Mengelompokkan produk dan layanan IT, multimedia, advertising, dan event organizer dalam sistem terintegrasi untuk mewujudkan Smart City, Smart Company, dan Smart Government.',
            'vision' => 'Menjadi perusahaan teknologi terdepan yang memberikan solusi digital inovatif, terpercaya, dan berdampak positif bagi masyarakat dan dunia usaha.',
            'mission' => "Mengembangkan produk dan layanan berbasis teknologi terkini\nMemberikan pelayanan terbaik kepada klien secara profesional dan berkelanjutan\nMembangun kemitraan yang kuat untuk mendukung transformasi digital\nMendorong inovasi dan pengembangan SDM dalam dunia teknologi informasi",
        ]);
    }

    /**
     * Parse the mission field into clean individual items regardless of numbering style.
     *
     * @return list<string>
     */
    public function missionItems(): array
    {
        $raw = trim((string) $this->mission);
        if ($raw === '') {
            return [];
        }

        // Split either on newlines or inline numbered markers like "(1) ... (2) ..."
        if (str_contains($raw, "\n")) {
            $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
        } else {
            $lines = preg_split('/(?=\(\d+\)\s*)/', $raw, -1, PREG_SPLIT_NO_EMPTY) ?: [$raw];
        }

        $items = [];
        foreach ($lines as $line) {
            $cleaned = trim(preg_replace('/^(?:\(\d+\)|\d+[.)])\s*/', '', trim($line)) ?? '');
            $cleaned = rtrim($cleaned, ',;');
            if ($cleaned !== '') {
                $items[] = $cleaned;
            }
        }

        return $items;
    }
}
