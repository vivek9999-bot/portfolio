<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\Skill;
use App\Models\Project;
use App\Models\Service;
use App\Models\Experience;

class PortfolioController extends Controller
{
    private function portfolio(): object
    {
        return Portfolio::first() ?? new Portfolio;
    }

    public function home()
    {
        return view('pages.home', ['portfolio' => $this->portfolio()]);
    }

    public function about()
    {
        return view('pages.about', ['portfolio' => $this->portfolio()]);
    }

    public function skills()
    {
        return view('pages.skills', [
            'portfolio' => $this->portfolio(),
            'skills'    => Skill::orderBy('sort_order')->orderBy('category')->get(),
        ]);
    }

    public function projects()
    {
        return view('pages.projects', [
            'portfolio' => $this->portfolio(),
            'projects'  => Project::orderBy('featured', 'desc')->orderBy('sort_order')->get(),
        ]);
    }

    public function services()
    {
        return view('pages.services', [
            'portfolio' => $this->portfolio(),
            'services'  => Service::orderBy('sort_order')->get(),
        ]);
    }

    public function experience()
    {
        return view('pages.experience', [
            'portfolio'   => $this->portfolio(),
            'experiences' => Experience::orderBy('sort_order')->orderByDesc('start_date')->get(),
        ]);
    }

    public function contact()
    {
        return view('pages.contact', ['portfolio' => $this->portfolio()]);
    }
}
