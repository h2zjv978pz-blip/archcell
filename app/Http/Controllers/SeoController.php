<?php

namespace App\Http\Controllers;

use App\Models\StorageItem;
use Illuminate\Support\Facades\Response;

class SeoController extends Controller
{
    public function sitemap()
    {
        $urls = [];

        $urls[] = ['url' => route('home'), 'priority' => '1.0', 'changefreq' => 'weekly'];
        $urls[] = ['url' => route('about-us'), 'priority' => '0.8', 'changefreq' => 'monthly'];
        $urls[] = ['url' => route('contact'), 'priority' => '0.7', 'changefreq' => 'monthly'];
        $urls[] = ['url' => route('team-members.index'), 'priority' => '0.6', 'changefreq' => 'monthly'];
        $urls[] = ['url' => route('blogs.index'), 'priority' => '0.7', 'changefreq' => 'weekly'];

        $projects = StorageItem::ofType('projects')->orderByDesc('id')->get(['id', 'updated_at']);
        foreach ($projects as $project) {
            $urls[] = [
                'url'        => route('projects.show', $project->id),
                'priority'   => '0.9',
                'changefreq' => 'monthly',
                'lastmod'    => $project->updated_at?->toAtomString(),
            ];
        }

        $blogs = StorageItem::ofType('blogs')->orderByDesc('id')->get(['id', 'updated_at']);
        foreach ($blogs as $blog) {
            $urls[] = [
                'url'        => route('blogs.show', $blog->id),
                'priority'   => '0.7',
                'changefreq' => 'monthly',
                'lastmod'    => $blog->updated_at?->toAtomString(),
            ];
        }

        $content = view('frontend.sitemap', compact('urls'))->render();

        return Response::make($content, 200, ['Content-Type' => 'application/xml']);
    }
}
