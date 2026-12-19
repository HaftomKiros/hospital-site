<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Service;
use App\Models\Facility;
use App\Models\Appointment;
use App\Models\Contact;
use App\Models\Testimonial;
use App\Models\PageVisit;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            // Content counts
            'doctorsCount'     => Doctor::count(),
            'servicesCount'    => Service::count(),
            'facilitiesCount'  => Facility::count(),
            'testimonialCount' => Testimonial::count(),

            // Appointment stats
            'totalAppts'       => Appointment::count(),
            'pendingAppts'     => Appointment::where('status', 'pending')->count(),

            // Messages
            'unreadMessages'   => Contact::where('is_read', false)->count(),

            // Recent data
            'recentAppts'      => Appointment::with('doctor')->latest()->take(5)->get(),
            'recentMessages'   => Contact::where('is_read', false)->latest()->take(5)->get(),

            // Visitor stats
            'totalVisits'      => PageVisit::totalVisits(),
            'uniqueVisitors'   => PageVisit::uniqueVisitors(),
            'todayVisits'      => PageVisit::todayVisits(),
            'todayUnique'      => PageVisit::todayUnique(),
            'weekVisits'       => PageVisit::weekVisits(),
            'monthVisits'      => PageVisit::monthVisits(),
            'chart7Days'       => PageVisit::last7Days(),
            'topPages'         => PageVisit::topPages(5),
        ]);
    }
}
