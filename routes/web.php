<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\AiChatController;

// ── Language Switcher ──────────────────────────────────────
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'am', 'ti'])) {
        session(['locale' => $locale]);
        app()->setLocale($locale);
    }
    return redirect()->back();
})->name('lang.switch');

// ── Public Routes ──────────────────────────────────────────
Route::post('/ai/chat', [AiChatController::class, 'chat'])->middleware('throttle:30,1')->name('ai.chat');
Route::get('/',             [HomeController::class, 'index'])->name('home');
Route::get('/about',        [HomeController::class, 'about'])->name('about');
Route::get('/about/mission',    [HomeController::class, 'mission'])->name('about.mission');
Route::get('/about/leadership', [HomeController::class, 'leadership'])->name('about.leadership');
Route::get('/about/careers',    [HomeController::class, 'careers'])->name('about.careers');
Route::post('/about/careers',   [HomeController::class, 'applyStore'])->middleware('throttle:5,10')->name('careers.apply');
Route::get('/services',     [HomeController::class, 'services'])->name('services');
Route::get('/doctors',      [HomeController::class, 'doctors'])->name('doctors');
Route::get('/facilities',   [HomeController::class, 'facilities'])->name('facilities');
Route::get('/departments',  [HomeController::class, 'departments'])->name('departments');

// ── News & Events Routes ───────────────────────────────
Route::get('/news',                    [HomeController::class, 'news'])->name('news');
Route::get('/news/category/{category}',[HomeController::class, 'newsByCategory'])->name('news.category');
Route::get('/news/{slug}',             [HomeController::class, 'newsShow'])->name('news.show');
Route::get('/contact',      [HomeController::class, 'contact'])->name('contact');
Route::post('/contact',     [HomeController::class, 'contactStore'])->middleware('throttle:5,10')->name('contact.store');
Route::get('/appointment',  [HomeController::class, 'appointment'])->name('appointment');
Route::post('/appointment', [HomeController::class, 'appointmentStore'])->middleware('throttle:5,10')->name('appointment.store');

// ── Patient Guide Routes ───────────────────────────────────
Route::get('/health-tips',       [HomeController::class, 'healthTips'])->name('health.tips');
Route::get('/patient-info',      [HomeController::class, 'patientInfo'])->name('patient.info');
Route::get('/faq',               [HomeController::class, 'faq'])->name('faq');
Route::get('/visiting-hours',    [HomeController::class, 'visitingHours'])->name('visiting.hours');
Route::get('/patient-rights',    [HomeController::class, 'patientRights'])->name('patient.rights');

// ── Auth Routes ────────────────────────────────────────────
Route::get('/admin/login', function () {
    if (auth()->check()) return redirect()->route('admin.dashboard');
    return view('admin.login');
})->name('admin.login');

Route::post('/admin/login', function (\Illuminate\Http\Request $request) {
    $credentials = $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);
    if (auth()->attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();
        return redirect()->route('admin.dashboard');
    }
    return back()->withErrors(['email' => 'Invalid credentials.'])->onlyInput('email');
})->middleware('throttle:5,10')->name('admin.login.post');

Route::post('/admin/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('admin.login');
})->name('admin.logout');

// ── Admin Routes (protected) ───────────────────────────────
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/',                 [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('services',     ServiceController::class)->except(['show']);
    Route::resource('doctors',      DoctorController::class)->except(['show']);
    Route::resource('facilities',   FacilityController::class)->except(['show']);
    Route::resource('departments',  \App\Http\Controllers\Admin\DepartmentController::class)->except(['show']);
    Route::resource('news',         \App\Http\Controllers\Admin\NewsController::class)->except(['show']);
    Route::resource('testimonials', TestimonialController::class)->except(['show']);

    Route::get('appointments',                                 [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('appointments/{appointment}',                   [AppointmentController::class, 'show'])->name('appointments.show');
    Route::patch('appointments/{appointment}/status',          [AppointmentController::class, 'updateStatus'])->name('appointments.status');
    Route::delete('appointments/{appointment}',                [AppointmentController::class, 'destroy'])->name('appointments.destroy');

    Route::get('contacts',                 [ContactController::class, 'index'])->name('contacts.index');
    Route::get('contacts/{contact}',       [ContactController::class, 'show'])->name('contacts.show');
    Route::delete('contacts/{contact}',    [ContactController::class, 'destroy'])->name('contacts.destroy');

    Route::get('settings',    [SettingsController::class, 'index'])->name('settings');
    Route::post('settings',   [SettingsController::class, 'update'])->name('settings.update');

    // ── Careers ───────────────────────────────────────────
    Route::resource('vacancies',    \App\Http\Controllers\Admin\JobVacancyController::class);
    Route::get('applications',                                       [\App\Http\Controllers\Admin\JobApplicationController::class, 'index'])->name('applications.index');
    Route::get('applications/{application}',                         [\App\Http\Controllers\Admin\JobApplicationController::class, 'show'])->name('applications.show');
    Route::patch('applications/{application}/status',                [\App\Http\Controllers\Admin\JobApplicationController::class, 'updateStatus'])->name('applications.status');
    Route::delete('applications/{application}',                      [\App\Http\Controllers\Admin\JobApplicationController::class, 'destroy'])->name('applications.destroy');
});
