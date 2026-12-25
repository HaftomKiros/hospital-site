<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Facility;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\Appointment;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    // Cache TTL: 2 hours for content that rarely changes
    private const TTL = 7200;

    private function settings(): array
    {
        return Cache::remember('site_settings', self::TTL, fn() => SiteSetting::getAllAsArray());
    }

    public function index()
    {
        return view('home', [
            'settings'     => $this->settings(),
            'services'     => Cache::remember('home_services', self::TTL, fn() => Service::active()->take(6)->get()),
            'doctors'      => Cache::remember('home_doctors', self::TTL, fn() => Doctor::active()->take(4)->get()),
            'testimonials' => Cache::remember('home_testimonials', self::TTL, fn() => Testimonial::active()->take(3)->get()),
            'facilities'   => Cache::remember('home_facilities', self::TTL, fn() => Facility::active()->take(3)->get()),
        ]);
    }

    public function about()
    {
        return view('about', [
            'settings' => $this->settings(),
            'doctors'  => Cache::remember('all_doctors', self::TTL, fn() => Doctor::active()->get()),
        ]);
    }

    public function mission()
    {
        return view('about.mission', ['settings' => $this->settings()]);
    }

    public function leadership()
    {
        return view('about.leadership', [
            'settings' => $this->settings(),
            'doctors'  => Cache::remember('all_doctors', self::TTL, fn() => Doctor::active()->get()),
        ]);
    }

    public function careers()
    {
        return view('about.careers', [
            'settings'  => $this->settings(),
            'vacancies' => Cache::remember('active_vacancies', self::TTL, fn() => \App\Models\JobVacancy::active()->get()),
        ]);
    }

    public function applyStore(Request $request)
    {
        $data = $request->validate([
            'full_name'       => 'required|string|max:255',
            'email'           => 'required|email',
            'phone'           => 'required|string|max:30',
            'position'        => 'required|string|max:255',
            'department'      => 'nullable|string|max:255',
            'education'       => 'required|string|max:255',
            'experience'      => 'required|string|max:100',
            'availability'    => 'nullable|string|max:100',
            'cover_letter'    => 'nullable|string',
            'cv_url'          => 'nullable|url|max:500',
            'job_vacancy_id'  => 'nullable|exists:job_vacancies,id',
        ]);

        \App\Models\JobApplication::create($data);

        return back()->with('apply_success', 'Your application has been submitted successfully! We will contact you within 7–14 working days.');
    }

    public function services()
    {
        $departments = Cache::remember('active_departments', self::TTL, fn() => \App\Models\Department::active()->withCount(['services'])->get());
        $services    = Cache::remember('all_services', self::TTL, fn() => Service::active()->with('department')->get());

        return view('services', [
            'settings'    => $this->settings(),
            'services'    => $services,
            'departments' => $departments,
        ]);
    }

    public function doctors()
    {
        $doctors     = Cache::remember('all_doctors_dept', self::TTL, fn() => Doctor::active()->with('department')->get());
        $departments = \App\Models\Department::active()
                        ->whereIn('id', $doctors->pluck('department_id')->filter()->unique())
                        ->orderBy('sort_order')->get();
        $specialties = $doctors->pluck('specialty')->filter()->unique()->sort()->values();

        return view('doctors', [
            'settings'    => $this->settings(),
            'doctors'     => $doctors,
            'departments' => $departments,
            'specialties' => $specialties,
        ]);
    }

    public function facilities()
    {
        return view('facilities', [
            'settings'   => $this->settings(),
            'facilities' => Cache::remember('all_facilities', self::TTL, fn() => Facility::active()->get()),
        ]);
    }

    public function departments()
    {
        return view('departments', [
            'settings'    => $this->settings(),
            'departments' => Cache::remember('all_departments', self::TTL, fn() => \App\Models\Department::active()->get()),
        ]);
    }

    public function news()
    {
        // News is paginated — not cached to avoid stale pagination
        return view('news.index', [
            'settings'   => $this->settings(),
            'articles'   => \App\Models\News::published()->paginate(9),
            'categories' => ['news'=>'News','event'=>'Events','announcement'=>'Announcements','health-tip'=>'Health Tips','press'=>'Press Releases'],
        ]);
    }

    public function newsByCategory(string $category)
    {
        return view('news.index', [
            'settings'       => $this->settings(),
            'articles'       => \App\Models\News::published()->category($category)->paginate(9),
            'activeCategory' => $category,
            'categories'     => ['news'=>'News','event'=>'Events','announcement'=>'Announcements','health-tip'=>'Health Tips','press'=>'Press Releases'],
        ]);
    }

    public function newsShow(string $slug)
    {
        $article = \App\Models\News::where('slug', $slug)->where('status','published')->firstOrFail();
        $article->increment('views');
        $related = \App\Models\News::published()->where('category', $article->category)->where('id','!=',$article->id)->take(3)->get();
        return view('news.show', [
            'settings' => $this->settings(),
            'article'  => $article,
            'related'  => $related,
        ]);
    }

    public function contact()
    {
        return view('contact', ['settings' => $this->settings()]);
    }

    public function contactStore(Request $request)
    {
        // Honeypot — bots fill hidden fields, humans don't
        if (!empty($request->input('website')) || !empty($request->input('phone_confirm'))) {
            return back()->with('success', 'Your message has been sent. We will get back to you shortly!');
        }

        // Timing check — real humans take at least 3 seconds to fill a form
        $formLoadedAt = (int) $request->input('_form_time', 0);
        if ($formLoadedAt && (time() - $formLoadedAt) < 3) {
            return back()->with('success', 'Your message has been sent. We will get back to you shortly!');
        }

        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'nullable|string|max:30',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        Contact::create($data);

        return back()->with('success', 'Your message has been sent. We will get back to you shortly!');
    }

    public function appointment()
    {
        return view('appointment', [
            'settings' => $this->settings(),
            'doctors'  => Cache::remember('all_doctors', self::TTL, fn() => Doctor::active()->get()),
            'services' => Cache::remember('all_services_simple', self::TTL, fn() => Service::active()->get()),
        ]);
    }

    public function appointmentStore(Request $request)
    {
        // Honeypot
        if (!empty($request->input('website')) || !empty($request->input('phone_confirm'))) {
            return back()->with('success', 'Your appointment has been booked! We will confirm it shortly.');
        }

        // Timing check
        $formLoadedAt = (int) $request->input('_form_time', 0);
        if ($formLoadedAt && (time() - $formLoadedAt) < 3) {
            return back()->with('success', 'Your appointment has been booked! We will confirm it shortly.');
        }

        $data = $request->validate([
            'patient_name'   => 'required|string|max:255',
            'email'          => 'required|email',
            'phone'          => 'required|string|max:30',
            'department'     => 'nullable|string|max:255',
            'doctor_id'      => 'nullable|exists:doctors,id',
            'preferred_date' => 'required|date|after_or_equal:today',
            'preferred_time' => 'nullable|string',
            'message'        => 'nullable|string',
        ]);

        Appointment::create($data);

        return back()->with('success', 'Your appointment has been booked! We will confirm it shortly.');
    }

    // ── Patient Guide Pages ────────────────────────────────

    public function healthTips()
    {
        return view('guide.health-tips', ['settings' => $this->settings()]);
    }

    public function patientInfo()
    {
        return view('guide.patient-info', [
            'settings' => $this->settings(),
            'doctors'  => Cache::remember('all_doctors', self::TTL, fn() => Doctor::active()->get()),
            'services' => Cache::remember('all_services_simple', self::TTL, fn() => Service::active()->get()),
        ]);
    }

    public function faq()
    {
        return view('guide.faq', ['settings' => $this->settings()]);
    }

    public function visitingHours()
    {
        return view('guide.visiting-hours', ['settings' => $this->settings()]);
    }

    public function patientRights()
    {
        return view('guide.patient-rights', ['settings' => $this->settings()]);
    }
}
