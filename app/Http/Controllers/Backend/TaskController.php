<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Repositories\ProjectRepository;
use App\Repositories\StorageItemRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

class TaskController extends Controller
{
    public function __invoke(Request $request, $task, $id = null)
    {
        $repo = new StorageItemRepository();

        switch ($task)
        {
            case 'manage-home':
                $data['homeSlides'] = $repo->getHomeSlides();
                $data['achievementCounters'] = $repo->getAchievementCounters();
                $data['clients'] = $repo->getClients();
                $data['testimonials'] = $repo->getTestimonials();
                $data['awards'] = $repo->getAwards();
                $data['heroSliderSettings'] = $repo->getHeroSliderSettings();

                return view('backend.manage-home', compact('data'));

            case 'save-hero-slider-settings':
                $repo->saveHeroSliderSettings($request);
                return redirect()->route('backend.tasks', ['task' => 'manage-home', '#home-slides']);

            case 'create-home-slide':
                return view('backend.home-slides.create');

            case 'edit-home-slide':
                $home_slide = $repo->findHomeSlide($id);
                return view('backend.home-slides.edit', compact('home_slide'));

            case 'store-home-slide':
                $repo->storeHomeSlide($request);
                return redirect()->route('backend.tasks', ['task' => 'manage-home']);

            case 'update-home-slide':
                $repo->updateHomeSlide($id, $request);
                return redirect()->route('backend.tasks', ['task' => 'manage-home']);

            case 'delete-home-slide':
                $repo->deleteHomeSlide($id);
                return redirect()->route('backend.tasks', ['task' => 'manage-home']);

            case 'save-achievement-counters':
                $repo->saveAchievementCounters($request);
                return redirect()->route('backend.tasks', ['task' => 'manage-home', '#achievement-counters']);

            case 'create-client':
                return view('backend.clients.create');

            case 'edit-client':
                $client = $repo->findClient($id);
                return view('backend.clients.edit', compact('client'));

            case 'store-client':
                $repo->storeClient($request);
                return redirect()->route('backend.tasks', ['task' => 'manage-home', '#clients']);

            case 'update-client':
                $repo->updateClient($id, $request);
                return redirect()->route('backend.tasks', ['task' => 'manage-home', '#clients']);

            case 'delete-client':
                $repo->deleteClient($id);
                return redirect()->route('backend.tasks', ['task' => 'manage-home', '#clients']);

            case 'create-testimonial':
                return view('backend.testimonials.create');

            case 'edit-testimonial':
                $testimonial = $repo->findTestimonial($id);
                return view('backend.testimonials.edit', compact('testimonial'));

            case 'store-testimonial':
                $repo->storeTestimonial($request);
                return redirect()->route('backend.tasks', ['task' => 'manage-home', '#testimonials']);

            case 'update-testimonial':
                $repo->updateTestimonial($id, $request);
                return redirect()->route('backend.tasks', ['task' => 'manage-home', '#testimonials']);

            case 'delete-testimonial':
                $repo->deleteTestimonial($id);
                return redirect()->route('backend.tasks', ['task' => 'manage-home', '#testimonials']);

            case 'create-award':
                return view('backend.awards.create');

            case 'edit-award':
                $award = $repo->findAward($id);
                return view('backend.awards.edit', compact('award'));

            case 'store-award':
                $repo->storeAward($request);
                return redirect()->route('backend.tasks', ['task' => 'manage-home', '#awards']);

            case 'update-award':
                $repo->updateAward($id, $request);
                return redirect()->route('backend.tasks', ['task' => 'manage-home', '#awards']);

            case 'delete-award':
                $repo->deleteAward($id);
                return redirect()->route('backend.tasks', ['task' => 'manage-home', '#awards']);

            case 'manage-site-settings':
                $data['siteSettings'] = $repo->getSiteSettings();
                $data['navItems'] = \App\Helpers\Utils::getOrderedNavItems($data['siteSettings']?->prop('nav_order'));
                return view('backend.manage-site-settings', compact('data'));

            case 'save-site-settings':
                $repo->saveSiteSettings($request);
                return redirect()->route('backend.tasks', ['task' => 'manage-site-settings']);

            case 'save-nav-order':
                $repo->saveNavOrder($request);
                return redirect()->route('backend.tasks', ['task' => 'manage-site-settings', '#nav-order']);

            case 'manage-general-info':
                $data['contactInfo'] = $repo->getContactInfo();
                return view('backend.manage-general-info', compact('data'));

            case 'save-contact-info':
                $repo->saveContactInfo($request);
                return redirect()->route('backend.tasks', ['task' => 'manage-general-info']);

            case 'manage-about-page':
                $data['aboutPage'] = $repo->getAboutPage();
                return view('backend.manage-about-page', compact('data'));

            case 'save-about-page':
                $repo->saveAboutPage($request);
                return redirect()->route('backend.tasks', ['task' => 'manage-about-page']);

            case 'manage-video-page':
                $data['videoPageSettings'] = $repo->getVideoPageSettings();
                $data['videoProjects'] = (new ProjectRepository())->getVideoProjects();
                $data['projectCategories'] = (new \App\Repositories\ProjectCategoryRepository())->listProjectCategories();
                return view('backend.manage-video-page', compact('data'));

            case 'save-video-page':
                $repo->saveVideoPageSettings($request);
                return redirect()->route('backend.tasks', ['task' => 'manage-video-page']);

            case 'replace-project-video':
                (new ProjectRepository())->replaceProjectVideo($id, $request);
                return redirect()->route('backend.tasks', ['task' => 'manage-video-page']);

            case 'store-video-project':
                (new ProjectRepository())->storeProject($request);
                return redirect()->route('backend.tasks', ['task' => 'manage-video-page']);
        }
    }
}
