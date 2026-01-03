<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Service;
use App\Models\Notification;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        try {
            $stats = [
                'total_inquiries' => Inquiry::count() ?? 0,
                'new_inquiries' => Inquiry::where('status', 'new')->count() ?? 0,
                'total_services' => Service::count() ?? 0,
                'active_services' => Service::where('is_active', true)->count() ?? 0,
                'active_notifications' => Notification::where('is_active', true)->count() ?? 0,
                'hot_leads' => Inquiry::where('priority', 'hot')->count() ?? 0,
            ];

            $recentInquiries = Inquiry::latest()->limit(10)->get() ?? collect([]);
            $inquiriesByStatus = Inquiry::selectRaw('status, count(*) as count')
                ->groupBy('status')
                ->get()
                ->pluck('count', 'status') ?? collect([]);
        } catch (\Exception $e) {
            $stats = [
                'total_inquiries' => 0,
                'new_inquiries' => 0,
                'total_services' => 0,
                'active_services' => 0,
                'active_notifications' => 0,
                'hot_leads' => 0,
            ];
            $recentInquiries = collect([]);
            $inquiriesByStatus = collect([]);
        }

        return view('admin.dashboard', compact('stats', 'recentInquiries', 'inquiriesByStatus'));
    }
}

