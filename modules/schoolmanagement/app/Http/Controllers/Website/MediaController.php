<?php

declare(strict_types=1);

namespace Modules\SchoolManagement\Http\Controllers\Website;

use Illuminate\Support\Facades\Storage;
use Modules\SchoolManagement\Http\Controllers\SchoolManagementController;
use Modules\SchoolManagement\Models\WebsitePhoto;
use Modules\SchoolManagement\Models\WebsitePost;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Website images, served by the app so that they need no public/storage link.
 */
class MediaController extends SchoolManagementController
{
    public function __invoke(string $type, int $id): StreamedResponse
    {
        $path = match ($type) {
            'photos' => WebsitePhoto::query()->findOrFail($id)->image,
            'posts' => WebsitePost::query()->findOrFail($id)->image,
            default => abort(404),
        };
        abort_unless($path && Storage::disk('public')->exists($path), 404);

        return Storage::disk('public')->response($path, null, ['Cache-Control' => 'public, max-age=2592000']);
    }
}
