<?php

namespace App\Http\Controllers;

use App\Models\Application;

class PublicApplicationController extends Controller
{
    public function index()
    {
        $applications = Application::latest()->get();

        return view('public.index', compact('applications'));
    }

    public function show(Application $application)
    {
        return view('public.show', compact('application'));
    }
}
