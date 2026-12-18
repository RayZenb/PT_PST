<?php

namespace App\Models;

use App\Models\Concerns\HasEncryptedId;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Gallery extends Model
{
    use HasEncryptedId, HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'type',
        'file_path',
        'video_url',
        'caption',
    ];

    public function isPhoto(): bool
    {
        return $this->type === 'photo';
    }

    public function isVideo(): bool
    {
        return $this->type === 'video';
    }

    public function mediaUrl(): ?string
    {
        if (blank($this->file_path)) {
            return null;
        }

        if (Str::startsWith($this->file_path, ['http://', 'https://', '/'])) {
            return $this->file_path;
        }

        if (Str::startsWith($this->file_path, 'images/')) {
            return asset($this->file_path);
        }

        return asset('storage/'.ltrim($this->file_path, '/'));
    }

    /**
     * Resolve external YouTube/Vimeo links into embeddable iframe URLs when applicable.
     */
    public function embedVideoUrl(): ?string
    {
        if (blank($this->video_url)) {
            return null;
        }

        $url = trim($this->video_url);

        if (preg_match('~(?:youtube\.com/watch\?v=|youtu\.be/|youtube\.com/embed/)([A-Za-z0-9_-]{6,})~', $url, $matches)) {
            return 'https://www.youtube.com/embed/'.$matches[1].'?rel=0';
        }

        if (preg_match('~vimeo\.com/(?:video/)?(\d+)~', $url, $matches)) {
            return 'https://player.vimeo.com/video/'.$matches[1];
        }

        return $url;
    }

    public function isExternalEmbed(): bool
    {
        $url = (string) $this->video_url;

        return Str::contains($url, ['youtube.com', 'youtu.be', 'vimeo.com']);
    }
}
