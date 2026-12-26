<?php

namespace App\Http\Controllers;

use App\Models\about;
use App\Models\RoomType;
use App\Models\Service;

class PageController extends Controller
{
    public function index()
    {
        return view('pages.index', [
            'roomTypes' => RoomType::latest()->take(3)->get(),
        ]);
    }

    public function services()
    {
        $services = Service::get();

        return view('pages.services')->with('services', $services);
    }

    public function about()
    {
        $about = about::get();

        return view('pages.about')->with('about', $about);
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
