<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Repositories\MeetingRepository;

class MeetingController extends Controller
{
    private $repo;

    public function __construct()
    {
        $this->repo = new MeetingRepository();
    }

    public function index()
    {
        $meetings = $this->repo->getMeetings();

        return view('backend.meetings.index', compact('meetings'));
    }

    public function show($id)
    {
        $meeting = $this->repo->findMeeting($id);

        return view('backend.meetings.show', compact('meeting'));
    }
}
