<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\SiteSetting;
use App\Models\Service;
use App\Models\Doctor;
use App\Models\Facility;
use App\Models\Testimonial;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::updateOrCreate(
            ['email' => 'admin@hospital.com'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('admin123'),
            ]
        );

        // Site settings
        $settings = [
            'site_name'       => 'MediCare Hospital',
            'site_tagline'    => 'Your Health, Our Priority',
            'site_phone'      => '013-4567-1678',
            'site_email'      => 'info@medicarehospital.com',
            'site_hours'      => 'Mon–Sat: 8:00am – 7:00pm',
            'site_address'    => '123 Health Avenue, Medical District, City 10001',
            'site_facebook'   => '#',
            'site_instagram'  => '#',
            'site_twitter'    => '#',
            // Hero
            'hero_badge'      => 'Your Health, Our Priority',
            'hero_heading1'   => 'Healthcare',
            'hero_heading2'   => 'Services For You',
            'hero_description'=> 'MediCare Hospital provides reliable healthcare services with experienced medical professionals, advanced facilities and patient-focused care.',
            'hero_btn_text'   => 'Book Appointment',
            'hero_trusted'    => '10,000+',
            'hero_rating'     => '4.9',
            'hero_reviews'    => '2.5k Reviews',
            'hero_image'      => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=900&q=80',
            // About
            'about_badge'     => 'About Us',
            'about_heading'   => 'Caring for Your Health Since 1995',
            'about_description'=> 'We are a leading healthcare provider committed to delivering compassionate, high-quality medical care. Our team of specialists works around the clock to ensure the best outcomes for every patient.',
            'about_mission'   => 'Our mission is to provide world-class healthcare services that are accessible, affordable, and centered on the patient\'s well-being.',
            'about_image'     => 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?w=800&q=80',
            'about_stat1_num' => '28+',
            'about_stat1_lbl' => 'Years of Experience',
            'about_stat2_num' => '150+',
            'about_stat2_lbl' => 'Expert Doctors',
            'about_stat3_num' => '50K+',
            'about_stat3_lbl' => 'Happy Patients',
            'about_stat4_num' => '25+',
            'about_stat4_lbl' => 'Departments',
            // Appointment section
            'appt_heading'    => 'Book an Appointment',
            'appt_subheading' => 'Fill in the form below and we will contact you to confirm your appointment.',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::set($key, $value);
        }

        // Services
        $services = [
            ['icon' => '🫀', 'title' => 'Cardiology',         'description' => 'Comprehensive heart care including diagnostics, treatment and preventive cardiology.'],
            ['icon' => '🧠', 'title' => 'Neurology',          'description' => 'Expert care for brain, spine and nervous system conditions with advanced imaging.'],
            ['icon' => '🦴', 'title' => 'Orthopedics',        'description' => 'Complete bone, joint and muscle care from injury to surgery and rehabilitation.'],
            ['icon' => '👁️', 'title' => 'Ophthalmology',      'description' => 'Full-spectrum eye care including cataract surgery, LASIK and retinal treatments.'],
            ['icon' => '🦷', 'title' => 'Dental Care',        'description' => 'Modern dental treatments including cosmetic dentistry, implants and orthodontics.'],
            ['icon' => '🤰', 'title' => 'Obstetrics & Gynecology', 'description' => 'Complete women\'s healthcare from prenatal care to delivery and beyond.'],
            ['icon' => '🧒', 'title' => 'Pediatrics',         'description' => 'Dedicated care for children from newborns through adolescents.'],
            ['icon' => '🩺', 'title' => 'General Medicine',   'description' => 'Primary healthcare for diagnosis, treatment and prevention of common illnesses.'],
        ];

        foreach ($services as $i => $s) {
            Service::create(array_merge($s, ['sort_order' => $i + 1, 'is_active' => true]));
        }

        // Doctors
        $doctors = [
            ['name' => 'Dr. James Anderson', 'specialty' => 'Cardiologist',       'experience' => '15 Years', 'is_available' => true,  'image' => 'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?w=400&q=80'],
            ['name' => 'Dr. Sarah Mitchell', 'specialty' => 'Neurologist',        'experience' => '12 Years', 'is_available' => true,  'image' => 'https://images.unsplash.com/photo-1594824476967-48c8b964273f?w=400&q=80'],
            ['name' => 'Dr. Robert Chen',    'specialty' => 'Orthopedic Surgeon', 'experience' => '18 Years', 'is_available' => false, 'image' => 'https://images.unsplash.com/photo-1622253692010-333f2da6031d?w=400&q=80'],
            ['name' => 'Dr. Emily Davis',    'specialty' => 'Pediatrician',       'experience' => '10 Years', 'is_available' => true,  'image' => 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=400&q=80'],
            ['name' => 'Dr. Michael Brown',  'specialty' => 'General Physician',  'experience' => '20 Years', 'is_available' => true,  'image' => 'https://images.unsplash.com/photo-1537368910025-700350fe46c7?w=400&q=80'],
            ['name' => 'Dr. Lisa Wang',      'specialty' => 'Ophthalmologist',    'experience' => '8 Years',  'is_available' => false, 'image' => 'https://images.unsplash.com/photo-1651008376811-b90baee60c1f?w=400&q=80'],
        ];

        foreach ($doctors as $i => $d) {
            Doctor::create(array_merge($d, ['sort_order' => $i + 1, 'is_active' => true]));
        }

        // Facilities
        $facilities = [
            ['icon' => '🏥', 'title' => 'Modern Operation Theatres',  'description' => 'State-of-the-art operation theatres equipped with the latest surgical technology.'],
            ['icon' => '🔬', 'title' => 'Advanced Diagnostics Lab',   'description' => 'Fully automated laboratory for accurate and fast test results.'],
            ['icon' => '🩻', 'title' => 'Radiology & Imaging',        'description' => 'MRI, CT scan, X-ray and ultrasound services with expert radiologists.'],
            ['icon' => '🚑', 'title' => '24/7 Emergency Services',    'description' => 'Round-the-clock emergency care with dedicated trauma specialists.'],
            ['icon' => '💊', 'title' => 'In-House Pharmacy',          'description' => 'On-site pharmacy stocked with all essential medicines and supplements.'],
            ['icon' => '🛏️', 'title' => 'Comfortable Patient Rooms',  'description' => 'Private and semi-private rooms with modern amenities for patient comfort.'],
        ];

        foreach ($facilities as $i => $f) {
            Facility::create(array_merge($f, ['sort_order' => $i + 1, 'is_active' => true]));
        }

        // Testimonials
        $testimonials = [
            ['name' => 'John Smith',   'role' => 'Patient', 'rating' => 5, 'content' => 'Excellent care and very professional staff. The doctors took their time to explain everything clearly. Highly recommend MediCare Hospital!'],
            ['name' => 'Mary Johnson', 'role' => 'Patient', 'rating' => 5, 'content' => 'I had my surgery here and the entire experience was smooth. The nurses were incredibly kind and attentive throughout my stay.'],
            ['name' => 'David Lee',    'role' => 'Patient', 'rating' => 4, 'content' => 'Great facilities and wonderful doctors. The emergency team responded quickly and efficiently. Truly a world-class hospital.'],
        ];

        foreach ($testimonials as $i => $t) {
            Testimonial::create(array_merge($t, ['sort_order' => $i + 1, 'is_active' => true]));
        }
    }
}
