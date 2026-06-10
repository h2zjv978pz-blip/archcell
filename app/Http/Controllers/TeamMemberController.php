<?php

namespace App\Http\Controllers;

use App\Repositories\TeamMemberRepository;
use Illuminate\Http\Request;

class TeamMemberController extends Controller
{
    private $repo;

    public function __construct()
    {
        $this->repo = new TeamMemberRepository();
    }

    public function index()
    {
        $teams = $this->repo->getTeamMembersGrouped();

        return view('frontend.team-members', compact('teams'));
    }
}
