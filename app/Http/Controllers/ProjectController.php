<?php

namespace App\Http\Controllers;

use App\Repositories\ProjectRepository;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    private $repo;

    public function __construct()
    {
        $this->repo = new ProjectRepository();
    }

    public function show($id)
    {
        $project = $this->repo->findProject($id);

        return view('frontend.project', compact('project'));
    }
}
