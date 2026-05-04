<?php

namespace App\Http\Controllers;

use App\Models\Template;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the landing page with active templates.
     */
    public function index()
    {
        // Fetch active templates, limited to 6 for the slider
        $templates = Template::where('status', 1)
            ->latest()
            ->take(6)
            ->get();

        return view('pages.home', compact('templates'));
    }
}
