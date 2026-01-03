<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Notification;
use App\Models\Service;
use App\Models\Section;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        try {
            $notifications = Notification::active()->orderBy('order')->get();
            $legalServices = Service::active()->byCategory('legal')->orderBy('order')->limit(4)->get();
            $itServices = Service::active()->byCategory('it_consulting')->orderBy('order')->limit(4)->get();
        } catch (\Exception $e) {
            $notifications = collect([]);
            $legalServices = collect([]);
            $itServices = collect([]);
        }
        
        return view('frontend.home', compact('notifications', 'legalServices', 'itServices'));
    }

    public function about()
    {
        return view('frontend.about');
    }

    public function taxCalculator()
    {
        return view('frontend.tax-calculator');
    }

    public function services()
    {
        try {
            $legalServices = Service::active()->byCategory('legal')->orderBy('order')->get();
            $itServices = Service::active()->byCategory('it_consulting')->orderBy('order')->get();
        } catch (\Exception $e) {
            $legalServices = collect([]);
            $itServices = collect([]);
        }
        
        return view('frontend.services', compact('legalServices', 'itServices'));
    }

    public function contact()
    {
        return view('frontend.contact');
    }
}

