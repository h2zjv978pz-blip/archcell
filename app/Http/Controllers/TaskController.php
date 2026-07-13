<?php

namespace App\Http\Controllers;

use App\Repositories\ConsultationRepository;
use App\Repositories\MeetingRepository;
use App\Repositories\ContactMessageRepository;
use App\Repositories\StorageItemRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TaskController extends Controller
{
    public function __invoke(Request $request, $task, $id = null)
    {
        $contactMessagRepo = new ContactMessageRepository();

        switch ($task) {
            case 'store-contact-message':
                $validator = Validator::make($request->all(), [
                    'name'      => 'required|max:150',
                    'email'     => 'required|email',
                    'message'   => 'required|min:5'
                ]);

                if ($validator->fails()) {
                    return redirect()->route('contact', ['#contact-message'])
                        ->withErrors($validator)
                        ->withInput();
                }

                $contactMessagRepo->storeContactMessage($request);

                return redirect()->route('contact', ['success' => 1]);

            case 'store-consultation-request':
                $validator = Validator::make($request->all(), [
                    'name'              => 'required|max:150',
                    'email'             => 'required|email',
                    'inquiry_type'      => 'required',
                    'description'       => 'required|min:5',
                ]);

                if ($validator->fails()) {
                    return redirect()->route('consultation')
                        ->withErrors($validator)
                        ->withInput();
                }

                (new ConsultationRepository())->storeConsultation($request);

                return redirect()->route('consultation', ['success' => 1]);

            case 'store-meeting-request':
                $validator = Validator::make($request->all(), [
                    'name'              => 'required|max:150',
                    'email'             => 'required|email',
                    'meeting_type'      => 'required',
                    'topic'             => 'required',
                    'preferred_date'    => 'required|date',
                    'preferred_time'    => 'required',
                ]);

                if ($validator->fails()) {
                    return redirect()->route('meeting')
                        ->withErrors($validator)
                        ->withInput();
                }

                (new MeetingRepository())->storeMeeting($request);

                return redirect()->route('meeting', ['success' => 1]);

            case 'submit-testimonial':
                $validator = Validator::make($request->all(), [
                    'person'        => 'required|max:150',
                    'designation'   => 'required|max:150',
                    'email'         => 'nullable|email',
                    'testimonial'   => 'required|min:15|max:2000',
                ]);

                if ($validator->fails()) {
                    return redirect()->route('testimonial-form')
                        ->withErrors($validator)
                        ->withInput();
                }

                (new StorageItemRepository())->submitTestimonial($request);

                return redirect()->route('testimonial-form', ['success' => 1]);
        }
    }
}
