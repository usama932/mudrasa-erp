<?php

declare(strict_types=1);

namespace Modules\SchoolManagement\Http\Controllers\Website;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;
use Modules\SchoolManagement\Http\Controllers\SchoolManagementController;
use Modules\SchoolManagement\Models\WebsitePost;
use Modules\SchoolManagement\Services\WebsiteService;

/**
 * Pages of the public madrasa website.
 */
class PageController extends SchoolManagementController
{
    public function __construct(private readonly WebsiteService $website)
    {
    }

    public function home(): View
    {
        return view('schoolmanagement::website.home', [
            'programs' => $this->website->programs(),
            'stats' => $this->website->stats(),
            'posts' => $this->website->latestPosts(3),
            'photos' => $this->website->photos(8),
            'campuses' => $this->website->campuses(),
        ]);
    }

    public function about(): View
    {
        return view('schoolmanagement::website.about', ['programs' => $this->website->programs()]);
    }

    public function programs(): View
    {
        return view('schoolmanagement::website.programs', ['programs' => $this->website->programs()]);
    }

    public function program(string $program): View
    {
        $programs = $this->website->programs();
        abort_unless(isset($programs[$program]), 404);

        return view('schoolmanagement::website.program', ['program' => $programs[$program], 'programs' => $programs]);
    }

    public function campuses(): View
    {
        return view('schoolmanagement::website.campuses', ['campuses' => $this->website->campuses()]);
    }

    public function gallery(): View
    {
        return view('schoolmanagement::website.gallery', ['photos' => $this->website->photos()]);
    }

    public function news(): View
    {
        return view('schoolmanagement::website.news', [
            'posts' => WebsitePost::query()->visible()->latest('published_on')->latest('id')->paginate(9),
        ]);
    }

    public function post(WebsitePost $post): View
    {
        abort_unless($post->is_published && $post->published_on->lte(today()), 404);

        return view('schoolmanagement::website.post', [
            'post' => $post,
            'more' => WebsitePost::query()->visible()->whereKeyNot($post->id)->latest('published_on')->limit(3)->get(),
        ]);
    }

    public function contact(): View
    {
        return view('schoolmanagement::website.contact', ['campuses' => $this->website->campuses()]);
    }

    public function rules(): View
    {
        return view('schoolmanagement::website.rules', [
            'rules' => config('schoolmanagement.website.rules'),
            'campuses' => $this->website->campuses(),
        ]);
    }

    public function sitemap(): Response
    {
        $urls = collect(['website.home', 'website.about', 'website.programs', 'website.campuses', 'website.gallery', 'website.news', 'website.contact', 'website.rules', 'website.admission'])
            ->map(fn ($name) => route($name))
            ->merge(collect(array_keys($this->website->programs()))->map(fn ($slug) => route('website.program', $slug)))
            ->merge(WebsitePost::query()->visible()->pluck('id')->map(fn ($id) => route('website.post', $id)));

        return response()->view('schoolmanagement::website.sitemap', ['urls' => $urls], 200)->header('Content-Type', 'application/xml');
    }
}
