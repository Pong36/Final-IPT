<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $featured = \App\Models\Workshop::with('instructor')->latest()->take(3)->get();
        return view('landing', compact('featured'));
    }
}
