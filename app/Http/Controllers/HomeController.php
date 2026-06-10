<?php

namespace App\Http\Controllers;

use App\Repositories\ProjectCategoryRepository;
use App\Repositories\ProjectRepository;
use App\Repositories\StorageItemRepository;
use Illuminate\Http\Request;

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
        $data['testimonials'] = $this->repo->getTestimonials();
        $data['projects'] = (new ProjectRepository())->getProjects();
        $data['projectCategories'] = (new ProjectCategoryRepository())->getProjectCategories();

        return view('frontend.home', compact('data'));
    }

    public function getContactPage()
    {
        $data['contactInfo'] = $this->repo->getContactInfo();

        return view('frontend.contact', compact('data'));
    }

    public function getAboutUsPage()
    {
        return view('frontend.about-us');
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
                    'short_desc'    => '',
                ];
            });
        }

        return view('frontend.search', compact('results'));
    }


}
