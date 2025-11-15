<?php

namespace App\Http\Controllers;

/**
 * AboutController
 * Controller for About page
 * وحدة تحكم لصفحة من نحن
 */
class AboutController extends Controller
{
    /**
     * Show about page
     * عرض صفحة من نحن
     */
    public function index()
    {
        return view('about');
    }
}
