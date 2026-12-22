<?php

declare(strict_types=1);

namespace Modules\SchoolManagement\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\SchoolManagement\Database\Factories\WebsitePostFactory;

/**
 * A news item or announcement on the public website.
 */
class WebsitePost extends Model
{
    use HasFactory;

    protected $table = 'school_website_posts';

    protected $fillable = ['title', 'body', 'image', 'is_published', 'published_on', 'created_by'];

    protected static function newFactory(): WebsitePostFactory
    {
        return WebsitePostFactory::new();
    }

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'published_on' => 'date'];
    }

    /** Published and not dated in the future. */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_published', true)->whereDate('published_on', '<=', now()->toDateString());
    }

    public function imageUrl(): ?string
    {
        return $this->image ? route('website.media', ['type' => 'posts', 'id' => $this->id, 'v' => substr(md5($this->image), 0, 8)]) : null;
    }
}
