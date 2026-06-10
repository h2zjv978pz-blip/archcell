<?php

namespace App\Http\Controllers;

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
        }
    }
}
