<?php

namespace App\Controllers;

use App\Models\CvModel;

class Cv extends BaseController
{
    protected $cvModel;

    public function __construct()
    {
        $this->cvModel = new CvModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Home - My CV',
            'page'  => 'home',
            'bio'   => $this->cvModel->getBiodata()
        ];
        return view('layout/main', $data);
    }

    public function education()
    {
        $data = [
            'title' => 'Pendidikan',
            'page'  => 'education',
            'bio'   => $this->cvModel->getBiodata(),
            'educations' => $this->cvModel->getEducation()
        ];
        return view('layout/main', $data);
    }

    public function experience()
    {
        $data = [
            'title' => 'Pengalaman',
            'page'  => 'experience',
            'bio'   => $this->cvModel->getBiodata(),
            'experiences' => $this->cvModel->getExperience()
        ];
        return view('layout/main', $data);
    }

    public function skills()
    {
        $data = [
            'title' => 'Keahlian',
            'page'  => 'skills',
            'bio'   => $this->cvModel->getBiodata(),
            'skills' => $this->cvModel->getSkills()
        ];
        return view('layout/main', $data);
    }
    
    public function portfolio()
    {
        $data = [
            'title' => 'Portofolio',
            'page'  => 'portfolio',
            'bio'   => $this->cvModel->getBiodata(),
            'portfolios' => $this->cvModel->getPortfolios()
        ];
        return view('layout/main', $data);
    }
}