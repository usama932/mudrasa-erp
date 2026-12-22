<?php

declare(strict_types=1);

namespace Modules\SchoolManagement\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\RedirectResponse;
use Modules\SchoolManagement\Http\Requests\Website\SaveWebsitePostRequest;
use Modules\SchoolManagement\Http\Requests\Website\StoreWebsitePhotosRequest;
use Modules\SchoolManagement\Http\Requests\Website\UpdateWebsiteSettingsRequest;
use Modules\SchoolManagement\Models\WebsitePhoto;
use Modules\SchoolManagement\Models\WebsitePost;
use Modules\SchoolManagement\Services\WebsiteService;

/**
 * Admin side of the public website: settings, news and gallery.
 */
class WebsiteAdminController extends SchoolManagementController
{
    public function __construct(private readonly WebsiteService $website)
    {
    }

    public function settings(): Renderable
    {
        $this->authorizeManage();
        $this->setBreadcrumbTitle(bi('Website Settings'))->setBreadcrumbIcon('lucide:globe');

        return $this->renderViewWithBreadcrumbs('schoolmanagement::pages.website.settings', [
            'values' => collect(WebsiteService::TEXT_SETTINGS)->mapWithKeys(fn ($key) => [$key => $this->website->setting($key)])->all(),
            'programs' => $this->website->programs(),
        ]);
    }

    public function updateSettings(UpdateWebsiteSettingsRequest $request): RedirectResponse
    {
        $this->website->saveSettings($request->validated());

        return redirect()->route('school.website.settings')->with('success', bi('Website settings saved.'));
    }

    public function posts(): Renderable
    {
        $this->authorizeManage();
        $this->setBreadcrumbTitle(bi('News & Announcements'))->setBreadcrumbIcon('lucide:megaphone')
            ->setBreadcrumbActionButton(route('school.website.posts.create'), bi('New Post'), 'lucide:plus', 'school_website.manage');

        return $this->renderViewWithBreadcrumbs('schoolmanagement::pages.website.posts', [
            'posts' => WebsitePost::query()->latest('published_on')->latest('id')->paginate(20),
        ]);
    }

    public function createPost(): Renderable
    {
        return $this->postForm(null);
    }

    public function editPost(WebsitePost $post): Renderable
    {
        return $this->postForm($post);
    }

    public function storePost(SaveWebsitePostRequest $request): RedirectResponse
    {
        $this->website->savePost(null, $request->validated(), auth()->id());

        return redirect()->route('school.website.posts.index')->with('success', bi('Post saved.'));
    }

    public function updatePost(SaveWebsitePostRequest $request, WebsitePost $post): RedirectResponse
    {
        $this->website->savePost($post, $request->validated(), auth()->id());

        return redirect()->route('school.website.posts.index')->with('success', bi('Post saved.'));
    }

    public function destroyPost(WebsitePost $post): RedirectResponse
    {
        $this->authorizeManage();
        $this->website->deletePost($post);

        return redirect()->route('school.website.posts.index')->with('success', bi('Post deleted.'));
    }

    public function photos(): Renderable
    {
        $this->authorizeManage();
        $this->setBreadcrumbTitle(bi('Photo Gallery'))->setBreadcrumbIcon('lucide:images');

        return $this->renderViewWithBreadcrumbs('schoolmanagement::pages.website.photos', ['photos' => $this->website->photos()]);
    }

    public function storePhotos(StoreWebsitePhotosRequest $request): RedirectResponse
    {
        $count = $this->website->addPhotos($request->file('photos'), $request->validated('title'));

        return redirect()->route('school.website.photos.index')->with('success', bi('Photos added:') . ' ' . $count);
    }

    public function destroyPhoto(WebsitePhoto $photo): RedirectResponse
    {
        $this->authorizeManage();
        $this->website->deletePhoto($photo);

        return redirect()->route('school.website.photos.index')->with('success', bi('Photo deleted.'));
    }

    private function postForm(?WebsitePost $post): Renderable
    {
        $this->authorizeManage();
        $this->setBreadcrumbTitle($post ? bi('Edit Post') : bi('New Post'))->setBreadcrumbIcon('lucide:megaphone')
            ->addBreadcrumbItem(bi('News & Announcements'), route('school.website.posts.index'));

        return $this->renderViewWithBreadcrumbs('schoolmanagement::pages.website.post-form', ['post' => $post]);
    }

    private function authorizeManage(): void
    {
        abort_unless(auth()->user()->can('school_website.manage'), 403);
    }
}
