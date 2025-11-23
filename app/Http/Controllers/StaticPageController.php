<?php

namespace App\Http\Controllers;

class StaticPageController extends Controller
{
    public function mainFeatures()
    {
        return view('pages.static.mainfeatures');
    }

    public function aboutUs()
    {
        return view('pages.static.aboutUs');
    }

    public function contacts()
    {
        return view('pages.static.contacts');
    }
}
