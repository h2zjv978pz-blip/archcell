<?php

namespace App\Http\Controllers;

use App\Repositories\ProjectCategoryRepository;
use App\Repositories\ProjectRepository;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    private $repo;

    public function __construct()
    {
        $this->repo = new ProjectRepository();
    }

    public function index(Request $request)
    {
        $data['projects'] = $this->repo->getProjects($request);
        $data['projectCategories'] = (new ProjectCategoryRepository())->getProjectCategories();

        return view('frontend.projects.index', compact('data'));
    }

    public function show($id)
    {
        $project = $this->repo->findProject($id);

        return view('frontend.project', compact('project'));
    }
}
