<?php

namespace App\Http\Controllers;

use App\Models\Application;

class HomeController extends Controller
{
    public function index()
    {
        $application_query = Application::with(['course', 'paymentMethod'])->where('user_id', auth()->user()->id ?? null);

        $applications = $application_query->paginate(10);
        $application_count = $application_query->count();

        return view('pages.home', compact(['application_count', 'applications']));
    }
}
