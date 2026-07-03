<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Repositories\ConsultationRepository;

class ConsultationController extends Controller
{
    private $repo;

    public function __construct()
    {
        $this->repo = new ConsultationRepository();
    }

    public function index()
    {
        $consultations = $this->repo->getConsultations();

        return view('backend.consultations.index', compact('consultations'));
    }

    public function show($id)
    {
        $consultation = $this->repo->findConsultation($id);

        return view('backend.consultations.show', compact('consultation'));
    }
}
