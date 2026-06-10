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

                return view('backend.manage-home', compact('data'));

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

            case 'manage-general-info':
                $data['contactInfo'] = $repo->getContactInfo();
                return view('backend.manage-general-info', compact('data'));

            case 'save-contact-info':
                $repo->saveContactInfo($request);
                return redirect()->route('backend.tasks', ['task' => 'manage-general-info']);
        }
    }
}
