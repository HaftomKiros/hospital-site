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

class HomeController extends Controller
{
    private function settings(): array
    {
        return SiteSetting::getAllAsArray();
    }

    public function index()
    {
        return view('home', [
            'settings'     => $this->settings(),
            'services'     => Service::active()->take(6)->get(),
            'doctors'      => Doctor::active()->take(4)->get(),
            'testimonials' => Testimonial::active()->take(3)->get(),
            'facilities'   => Facility::active()->take(3)->get(),
        ]);
    }

    public function about()
    {
        return view('about', [
            'settings' => $this->settings(),
            'doctors'  => Doctor::active()->get(),
        ]);
    }

    public function mission()
    {
        return view('about.mission', [
            'settings' => $this->settings(),
        ]);
    }

    public function leadership()
    {
        return view('about.leadership', [
            'settings' => $this->settings(),
            'doctors'  => Doctor::active()->get(),
        ]);
    }

    public function careers()
    {
        return view('about.careers', [
            'settings'  => $this->settings(),
            'vacancies' => \App\Models\JobVacancy::active()->get(),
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
        $departments = \App\Models\Department::active()->withCount(['services'])->get();
        $services    = Service::active()->with('department')->get();

        return view('services', [
            'settings'    => $this->settings(),
            'services'    => $services,
            'departments' => $departments,
        ]);
    }

    public function doctors()
    {
        $doctors     = Doctor::active()->with('department')->get();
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
            'facilities' => Facility::active()->get(),
        ]);
    }

    public function departments()
    {
        return view('departments', [
            'settings'    => $this->settings(),
            'departments' => \App\Models\Department::active()->get(),
        ]);
    }

    public function news()
    {
        return view('news.index', [
            'settings'  => $this->settings(),
            'articles'  => \App\Models\News::published()->paginate(9),
            'categories'=> ['news'=>'News','event'=>'Events','announcement'=>'Announcements','health-tip'=>'Health Tips','press'=>'Press Releases'],
        ]);
    }

    public function newsByCategory(string $category)
    {
        return view('news.index', [
            'settings'    => $this->settings(),
            'articles'    => \App\Models\News::published()->category($category)->paginate(9),
            'activeCategory' => $category,
            'categories'  => ['news'=>'News','event'=>'Events','announcement'=>'Announcements','health-tip'=>'Health Tips','press'=>'Press Releases'],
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
        return view('contact', [
            'settings' => $this->settings(),
        ]);
    }

    public function contactStore(Request $request)
    {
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
            'doctors'  => Doctor::active()->get(),
            'services' => Service::active()->get(),
        ]);
    }

    public function appointmentStore(Request $request)
    {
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
        return view('guide.health-tips', [
            'settings' => $this->settings(),
        ]);
    }

    public function patientInfo()
    {
        return view('guide.patient-info', [
            'settings' => $this->settings(),
            'doctors'  => Doctor::active()->take(4)->get(),
            'services' => Service::active()->get(),
        ]);
    }

    public function faq()
    {
        return view('guide.faq', [
            'settings' => $this->settings(),
        ]);
    }

    public function visitingHours()
    {
        return view('guide.visiting-hours', [
            'settings' => $this->settings(),
        ]);
    }

    public function patientRights()
    {
        return view('guide.patient-rights', [
            'settings' => $this->settings(),
        ]);
    }
}
