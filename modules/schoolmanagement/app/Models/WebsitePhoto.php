<?php

declare(strict_types=1);

namespace Modules\SchoolManagement\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\SchoolManagement\Database\Factories\WebsitePhotoFactory;

/**
 * A photo in the public website gallery.
 */
class WebsitePhoto extends Model
{
    use HasFactory;

    protected $table = 'school_website_photos';

    protected $fillable = ['title', 'image', 'sort_order'];

    protected static function newFactory(): WebsitePhotoFactory
    {
        return WebsitePhotoFactory::new();
    }

    protected function casts(): array
    {
        return ['sort_order' => 'integer'];
    }

    public function imageUrl(): string
    {
        return route('website.media', ['type' => 'photos', 'id' => $this->id, 'v' => substr(md5($this->image), 0, 8)]);
    }
}
