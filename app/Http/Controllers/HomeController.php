<?php

namespace App\Http\Controllers;

use App\Helpers\Utils;
use App\Repositories\BlogRepository;
use App\Repositories\ProjectCategoryRepository;
use App\Repositories\ProjectRepository;
use App\Repositories\StorageItemRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    private $repo;

    public function __construct()
    {
        $this->repo = new StorageItemRepository();
    }

    public function getHomePage()
    {
        $data['homeSlides'] = $this->repo->getHomeSlides();
        $data['achievementCounters'] = $this->repo->getAchievementCounters();
        $data['clients'] = $this->repo->getClients();
        $data['testimonials'] = $this->repo->getApprovedTestimonials();
        $data['projects'] = (new ProjectRepository())->getProjects();
        $data['projectCategories'] = (new ProjectCategoryRepository())->getProjectCategories();
        $data['latestBlogs'] = (new BlogRepository())->getBlogs()->take(3);
        $data['awards'] = $this->repo->getAwards();
        $data['heroSliderSettings'] = $this->repo->getHeroSliderSettings();

        return view('frontend.home', compact('data'));
    }

    public function getContactPage()
    {
        $data['contactInfo'] = $this->repo->getContactInfo();

        return view('frontend.contact', compact('data'));
    }

    public function getConsultationPage()
    {
        return view('frontend.consultation');
    }

    public function getMeetingPage()
    {
        return view('frontend.meeting');
    }

    public function getTermsPage()
    {
        return view('frontend.terms');
    }

    public function getPrivacyPage()
    {
        return view('frontend.privacy-policy');
    }

    public function getTestimonialFormPage()
    {
        return view('frontend.testimonial-form');
    }

    public function getGalleryPage()
    {
        $galleryRepo = new \App\Repositories\GalleryRepository();
        $data['galleryCategories'] = $galleryRepo->getGalleryCategories();
        $data['galleryPhotos'] = $galleryRepo->getGalleryPhotos();

        return view('frontend.gallery', compact('data'));
    }

    public function getAboutUsPage()
    {
        $data['aboutPage'] = $this->repo->getAboutPage();

        return view('frontend.about-us', compact('data'));
    }

    public function getSeismicDashboardPage()
    {
        $data['siteSettings'] = $this->repo->getSiteSettings();

        return view('frontend.seismic-dashboard', compact('data'));
    }

    public function getVideoPage()
    {
        $projectRepo = new ProjectRepository();
        $videoPageSettings = $this->repo->getVideoPageSettings();
        $projectIds = $videoPageSettings?->prop('project_ids') ?? [];

        $projects = collect($projectIds)
            ->map(fn ($id) => $projectRepo->findProject($id))
            ->filter(fn ($project) => !empty($project?->prop('video')) && !Utils::isYouTubeVideo($project->prop('video')))
            ->values();

        if ($projects->isEmpty()) {
            $featured = $projectRepo->getFeaturedVideoProject();
            $projects = $featured ? collect([$featured]) : collect();
        }

        $data['projects'] = $projects;

        return view('frontend.video', compact('data'));
    }

    public function getSearch(Request $request)
    {
        if (empty($request->search)) {
            return redirect()->back();
        }

        $results = [];

        $projects = (new ProjectRepository())->getProjects($request);

        if (!empty($projects)) {
            $results = $projects->map(function ($project) {
                return [
                    'entity'        => 'Project',
                    'id'            => $project->id,
                    'name'          => $project->prop('name'),
                    'url'           => route('projects.show', $project->id),
                    'image'         => $project->prop('feature_image') ? $project->getImageUrl('feature_image') : null,
                    'short_desc'    => Str::limit(strip_tags($project->prop('description', '')), 140),
                ];
            });
        }

        return view('frontend.search', compact('results'));
    }


}
