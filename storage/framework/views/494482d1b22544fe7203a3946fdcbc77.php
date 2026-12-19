

<?php $sep = $settings['site_title_separator'] ?? ' - '; ?>
<?php $__env->startSection('title', ($settings['site_name'] ?? 'Semere Primary Hospital') . $sep . ($settings['site_tagline'] ?? 'Quality Care, Healthy Community')); ?>

<?php $__env->startSection('content'); ?>

<?php $heroStyle = $settings['hero_style'] ?? 'circles'; ?>


<?php if($heroStyle === 'circles'): ?>
<section class="hero-gradient min-h-[88vh] flex items-center relative overflow-hidden">
    <div class="absolute top-10 right-0 w-[500px] h-[500px] bg-blue-200 rounded-full opacity-25 blur-3xl pointer-events-none translate-x-1/3"></div>
    <div class="absolute bottom-0 left-0 w-80 h-80 bg-blue-100 rounded-full opacity-40 blur-2xl pointer-events-none -translate-x-1/4"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-12 sm:py-16 w-full">
        <div class="grid lg:grid-cols-2 gap-10 xl:gap-16 items-center">

            
            <div class="space-y-6 text-center lg:text-left">
                <span class="section-badge mx-auto lg:mx-0">
                    <i class="fas fa-shield-alt text-xs"></i>
                    <?php echo e(ls($settings,'hero_badge')); ?>

                </span>
                <h1 class="text-3xl sm:text-4xl xl:text-5xl font-extrabold text-gray-900 leading-tight tracking-tight">
                    <?php echo e(ls($settings,'hero_heading1','Your Health')); ?>

                    <span class="text-red-500 font-black">+</span><br>
                    <span class="text-primary-600"><?php echo e(ls($settings,'hero_heading2','Our Commitment')); ?></span>
                </h1>
                <p class="text-gray-500 text-base sm:text-lg leading-relaxed max-w-lg mx-auto lg:mx-0">
                    <?php echo e(ls($settings,'hero_description')); ?>

                </p>
                <div class="flex flex-wrap justify-center lg:justify-start gap-3 pt-1">
                    <a href="<?php echo e(route('appointment')); ?>" class="btn-primary text-white px-7 py-4 rounded-2xl font-bold flex items-center gap-2 text-sm sm:text-base shadow-lg">
                        <i class="fas fa-calendar-check"></i>
                        <?php echo e(ls($settings,'hero_btn_text','Book Appointment')); ?>

                    </a>
                    <a href="<?php echo e(route('services')); ?>" class="bg-white border-2 border-gray-200 text-gray-700 hover:border-primary-600 hover:text-primary-600 px-7 py-4 rounded-2xl font-bold flex items-center gap-2 text-sm sm:text-base transition shadow-sm">
                        <i class="fas fa-info-circle"></i> Our Services
                    </a>
                </div>
                <div class="flex items-center justify-center lg:justify-start gap-4 pt-2">
                    <div class="flex -space-x-2.5">
                        <?php $__currentLoopData = ['https://i.pravatar.cc/40?img=11','https://i.pravatar.cc/40?img=12','https://i.pravatar.cc/40?img=13','https://i.pravatar.cc/40?img=14']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $av): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <img src="<?php echo e($av); ?>" class="w-9 h-9 rounded-full border-2 border-white object-cover shadow" alt="patient">
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <div>
                        <div class="flex gap-0.5 mb-0.5"><?php for($i=0;$i<5;$i++): ?><i class="fas fa-star star text-xs"></i><?php endfor; ?></div>
                        <p class="text-xs text-gray-500 font-medium">
                            Trusted by <strong class="text-gray-700"><?php echo e($settings['hero_trusted'] ?? '20,000+'); ?></strong> Patients
                            &bull; <strong class="text-gray-700"><?php echo e($settings['hero_rating'] ?? '4.8'); ?></strong> Rating
                        </p>
                    </div>
                </div>
            </div>

            
            <div class="relative flex items-center justify-center mt-8 lg:mt-0 select-none" style="min-height:420px;">
                <div class="absolute w-[340px] h-[340px] sm:w-[400px] sm:h-[400px] lg:w-[440px] lg:h-[440px] rounded-full border-2 border-dashed border-primary-600/20 animate-spin" style="animation-duration:30s;"></div>
                <div class="absolute w-[310px] h-[310px] sm:w-[370px] sm:h-[370px] lg:w-[410px] lg:h-[410px] rounded-full border border-blue-100"></div>
                <div class="relative w-64 h-64 sm:w-72 sm:h-72 lg:w-80 lg:h-80 rounded-full overflow-hidden shadow-2xl border-4 border-white z-10">
                    <img src="<?php echo e($settings['hero_image'] ?? 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=700&q=80'); ?>"
                         alt="Healthcare" class="w-full h-full object-cover">
                </div>
                <div class="absolute top-2 right-8 sm:right-12 w-24 h-24 sm:w-28 sm:h-28 rounded-full overflow-hidden border-4 border-white shadow-xl z-20">
                    <img src="<?php echo e($settings['hero_image2'] ?? 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=400&q=80'); ?>"
                         alt="Doctor" class="w-full h-full object-cover">
                </div>
                <div class="absolute bottom-4 left-6 sm:left-10 w-20 h-20 sm:w-24 sm:h-24 rounded-full overflow-hidden border-4 border-white shadow-xl z-20">
                    <img src="<?php echo e($settings['hero_image3'] ?? 'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?w=400&q=80'); ?>"
                         alt="Medical team" class="w-full h-full object-cover">
                </div>
                <div class="absolute -bottom-2 right-4 sm:right-8 bg-white rounded-2xl shadow-xl px-4 py-3 flex items-center gap-3 z-30 border border-gray-100">
                    <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-check-circle text-green-500 text-lg"></i>
                    </div>
                    <div>
                        <div class="font-extrabold text-gray-900 text-base leading-tight"><?php echo e($settings['hero_satisfaction'] ?? '99.8%'); ?></div>
                        <div class="text-xs text-gray-400"><?php echo e($settings['hero_satisfaction_lbl'] ?? 'Patient Satisfaction'); ?></div>
                    </div>
                </div>
                <div class="absolute top-6 left-2 sm:left-4 bg-primary-600 text-white rounded-2xl shadow-xl px-4 py-3 z-30">
                    <div class="font-extrabold text-xl leading-tight"><?php echo e($settings['about_stat1_num'] ?? '15+'); ?></div>
                    <div class="text-xs text-blue-200"><?php echo e($settings['about_stat1_lbl'] ?? 'Years of Service'); ?></div>
                </div>
                <div class="absolute top-1/2 -translate-y-1/2 -right-2 sm:right-0 bg-white rounded-2xl shadow-xl px-3 py-2.5 z-30 border border-gray-100 flex items-center gap-2">
                    <div class="w-8 h-8 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-user-md text-primary-600 text-sm"></i>
                    </div>
                    <div>
                        <div class="font-extrabold text-gray-900 text-sm leading-tight"><?php echo e($settings['about_stat2_num'] ?? '50+'); ?></div>
                        <div class="text-[11px] text-gray-400"><?php echo e($settings['about_stat2_lbl'] ?? 'Specialists'); ?></div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="bg-white rounded-3xl shadow-xl px-6 py-5 mt-14 sm:mt-16 grid sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-gray-100">
            <?php $__currentLoopData = [
                ['fas fa-ambulance','bg-blue-100','text-blue-600','24/7 Emergency Care','Round-the-clock care for any medical emergency.'],
                ['fas fa-user-md','bg-green-100','text-green-600','Experienced Medical Team','Highly qualified doctors and healthcare experts.'],
                ['fas fa-heart','bg-red-100','text-red-500','Patient Focused Service','We care about you and your family\'s well-being.'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon,$ibg,$icol,$title,$desc]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="flex items-center gap-4 py-4 sm:py-0 sm:px-6 first:sm:pl-0 last:sm:pr-0">
                <div class="w-10 h-10 <?php echo e($ibg); ?> rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="<?php echo e($icon); ?> <?php echo e($icol); ?> text-lg"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 text-sm sm:text-base"><?php echo e($title); ?></h3>
                    <p class="text-xs sm:text-sm text-gray-500 mt-0.5"><?php echo e($desc); ?></p>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>


<?php elseif($heroStyle === 'slider'): ?>
<section class="relative min-h-[88vh] flex items-center overflow-hidden" id="heroSlider">

    
    <?php
    $slides = [
        ['image' => $settings['hero_slide1_image'] ?? 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=1200&q=80', 'badge' => $settings['hero_slide1_badge'] ?? 'Quality Care'],
        ['image' => $settings['hero_slide2_image'] ?? 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?w=1200&q=80', 'badge' => $settings['hero_slide2_badge'] ?? 'Advanced Technology'],
        ['image' => $settings['hero_slide3_image'] ?? 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=1200&q=80',   'badge' => $settings['hero_slide3_badge'] ?? 'Expert Medical Team'],
    ];
    ?>

    <?php $__currentLoopData = $slides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $si => $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="hero-slide absolute inset-0 transition-opacity duration-700 <?php echo e($si === 0 ? 'opacity-100' : 'opacity-0 pointer-events-none'); ?>"
         id="slide-<?php echo e($si); ?>">
        <img src="<?php echo e($slide['image']); ?>" alt="Slide <?php echo e($si+1); ?>"
             class="w-full h-full object-cover absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-950/80 via-blue-900/60 to-transparent"></div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 py-16 w-full">
        <div class="max-w-2xl">

            
            <div id="slideBadge" class="inline-flex items-center gap-2 bg-white/20 backdrop-blur text-white text-xs font-bold uppercase tracking-widest px-4 py-2 rounded-full mb-5 transition-all duration-500">
                <i class="fas fa-shield-alt text-xs"></i>
                <span id="slideBadgeText"><?php echo e($slides[0]['badge']); ?></span>
            </div>

            <h1 class="text-3xl sm:text-4xl xl:text-5xl font-extrabold text-white leading-tight tracking-tight mb-5">
                <?php echo e(ls($settings,'hero_heading1','Your Health')); ?>

                <span class="text-red-400 font-black">+</span><br>
                <span class="text-blue-200"><?php echo e(ls($settings,'hero_heading2','Our Commitment')); ?></span>
            </h1>
            <p class="text-blue-200 text-sm leading-relaxed mb-7 max-w-lg">
                <?php echo e(ls($settings,'hero_description')); ?>

            </p>

            <div class="flex flex-wrap gap-3 mb-10">
                <a href="<?php echo e(route('appointment')); ?>" class="btn-primary text-white px-7 py-4 rounded-2xl font-bold flex items-center gap-2 text-sm sm:text-base shadow-lg">
                    <i class="fas fa-calendar-check"></i>
                    <?php echo e(ls($settings,'hero_btn_text','Book Appointment')); ?>

                </a>
                <a href="<?php echo e(route('services')); ?>" class="bg-white/15 backdrop-blur border border-white/30 text-white hover:bg-white/25 px-7 py-4 rounded-2xl font-bold flex items-center gap-2 text-sm sm:text-base transition">
                    <i class="fas fa-info-circle"></i> Our Services
                </a>
            </div>

            
            <div class="flex items-center gap-4">
                <div class="flex -space-x-2.5">
                    <?php $__currentLoopData = ['https://i.pravatar.cc/40?img=11','https://i.pravatar.cc/40?img=12','https://i.pravatar.cc/40?img=13','https://i.pravatar.cc/40?img=14']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $av): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <img src="<?php echo e($av); ?>" class="w-9 h-9 rounded-full border-2 border-white/50 object-cover" alt="patient">
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div>
                    <div class="flex gap-0.5"><?php for($i=0;$i<5;$i++): ?><i class="fas fa-star text-amber-400 text-xs"></i><?php endfor; ?></div>
                    <p class="text-xs text-blue-200 font-medium">Trusted by <strong class="text-white"><?php echo e($settings['hero_trusted'] ?? '20,000+'); ?></strong> Patients</p>
                </div>
            </div>
        </div>
    </div>

    
    <button onclick="changeSlide(-1)"
            class="absolute left-4 top-1/2 -translate-y-1/2 z-20 w-11 h-11 bg-white/20 hover:bg-white/40 backdrop-blur rounded-full flex items-center justify-center text-white transition">
        <i class="fas fa-chevron-left text-sm"></i>
    </button>
    <button onclick="changeSlide(1)"
            class="absolute right-4 top-1/2 -translate-y-1/2 z-20 w-11 h-11 bg-white/20 hover:bg-white/40 backdrop-blur rounded-full flex items-center justify-center text-white transition">
        <i class="fas fa-chevron-right text-sm"></i>
    </button>

    
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-20 flex gap-2.5">
        <?php $__currentLoopData = $slides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $si => $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <button onclick="goToSlide(<?php echo e($si); ?>)" id="dot-<?php echo e($si); ?>"
                class="transition-all duration-300 rounded-full <?php echo e($si===0 ? 'w-7 h-2.5 bg-white' : 'w-2.5 h-2.5 bg-white/50 hover:bg-white/70'); ?>"></button>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <div class="absolute bottom-8 right-6 z-20 text-white/60 text-xs font-semibold">
        <span id="slideCounter">1</span> / <?php echo e(count($slides)); ?>

    </div>

</section>


<div class="bg-white shadow-xl">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-gray-100 py-5">
            <?php $__currentLoopData = [
                ['fas fa-ambulance','bg-blue-100','text-blue-600','24/7 Emergency Care','Round-the-clock care for any medical emergency.'],
                ['fas fa-user-md','bg-green-100','text-green-600','Experienced Medical Team','Highly qualified doctors and healthcare experts.'],
                ['fas fa-heart','bg-red-100','text-red-500','Patient Focused Service','We care about you and your family\'s well-being.'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon,$ibg,$icol,$title,$desc]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="flex items-center gap-4 py-4 sm:py-0 sm:px-6 first:sm:pl-0 last:sm:pr-0">
                <div class="w-10 h-10 <?php echo e($ibg); ?> rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="<?php echo e($icon); ?> <?php echo e($icol); ?> text-lg"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 text-sm sm:text-base"><?php echo e($title); ?></h3>
                    <p class="text-xs sm:text-sm text-gray-500 mt-0.5"><?php echo e($desc); ?></p>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>
<?php endif; ?>


<?php if($heroStyle === 'split'): ?>
<?php
$splitSlides = [
    [
        'bg'        => '#EBF4FF',
        'accent'    => '#1a56db',
        'badge'     => $settings['hero_slide1_badge'] ?? 'Quality Care. Healthy Community.',
        'title'     => ls($settings,'hero_heading1','Your Health') . ' + ' . ls($settings,'hero_heading2','Our Commitment'),
        'subtitle'  => ls($settings,'hero_description'),
        'cta1_txt'  => ls($settings,'hero_btn_text','Book Appointment'),
        'cta1_url'  => route('appointment'),
        'cta1_icon' => 'fas fa-calendar-check',
        'cta2_txt'  => 'Find a Doctor',
        'cta2_url'  => route('doctors'),
        'cta2_icon' => 'fas fa-user-md',
        'image'     => $settings['hero_image'] ?? 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=900&q=80',
        'stat_num'  => $settings['about_stat2_num'] ?? '50+',
        'stat_lbl'  => $settings['about_stat2_lbl'] ?? 'Medical Specialists',
        'stat_icon' => 'fas fa-user-md',
    ],
    [
        'bg'        => '#F0F7FF',
        'accent'    => '#1a56db',
        'badge'     => $settings['hero_slide2_badge'] ?? 'Trusted for Our Expertise.',
        'title'     => 'Expert Doctors & Specialists',
        'subtitle'  => 'Our experienced team of physicians delivers world-class care with compassion and precision.',
        'cta1_txt'  => 'Meet Our Doctors',
        'cta1_url'  => route('doctors'),
        'cta1_icon' => 'fas fa-user-md',
        'cta2_txt'  => 'Book Appointment',
        'cta2_url'  => route('appointment'),
        'cta2_icon' => 'fas fa-calendar-check',
        'image'     => $settings['hero_image2'] ?? 'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?w=900&q=80',
        'stat_num'  => $settings['about_stat1_num'] ?? '15+',
        'stat_lbl'  => $settings['about_stat1_lbl'] ?? 'Years of Service',
        'stat_icon' => 'fas fa-award',
    ],
    [
        'bg'        => '#EEF6FF',
        'accent'    => '#1a56db',
        'badge'     => $settings['hero_slide3_badge'] ?? 'Chosen for Our Care.',
        'title'     => 'Advanced Facilities & Modern Care',
        'subtitle'  => 'State-of-the-art equipment and a 24/7 emergency unit â€” all under one roof for your complete care.',
        'cta1_txt'  => 'View Departments',
        'cta1_url'  => route('facilities'),
        'cta1_icon' => 'fas fa-building',
        'cta2_txt'  => 'Emergency: 24/7',
        'cta2_url'  => route('contact'),
        'cta2_icon' => 'fas fa-ambulance',
        'image'     => $settings['hero_image3'] ?? 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=900&q=80',
        'stat_num'  => $settings['about_stat3_num'] ?? '30K+',
        'stat_lbl'  => $settings['about_stat3_lbl'] ?? 'Patients Served',
        'stat_icon' => 'fas fa-heart',
    ],
];
?>

<div id="heroSplitSlider" class="relative overflow-hidden" style="min-height:520px;">

    <?php $__currentLoopData = $splitSlides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $si => $sl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="split-slide transition-opacity duration-700 ease-in-out
                <?php echo e($si === 0 ? 'opacity-100 relative' : 'opacity-0 absolute inset-0 pointer-events-none'); ?>"
         id="split-<?php echo e($si); ?>"
         style="background-color:<?php echo e($sl['bg']); ?>; min-height:520px;">

        <div class="max-w-screen-xl mx-auto px-6 sm:px-10 grid lg:grid-cols-2 items-stretch min-h-[520px]">

            
            <div class="flex flex-col justify-center py-8 lg:py-12 lg:pr-12 text-left space-y-5">
                <p class="text-sm font-black tracking-widest uppercase" style="color:<?php echo e($sl['accent']); ?>">
                    // <?php echo e($sl['badge']); ?>

                </p>
                <h1 class="text-2xl sm:text-3xl xl:text-4xl font-black text-gray-900 leading-tight">
                    <?php echo e($sl['title']); ?>

                </h1>
                <p class="text-gray-500 text-sm sm:text-base leading-relaxed max-w-md">
                    <?php echo e($sl['subtitle']); ?>

                </p>
                <div class="flex flex-wrap gap-3 pt-1">
                    <a href="<?php echo e($sl['cta1_url']); ?>"
                       class="inline-flex items-center gap-2 text-white font-bold text-sm px-6 py-3 rounded-xl shadow-md transition-all hover:-translate-y-0.5 hover:shadow-lg"
                       style="background-color:<?php echo e($sl['accent']); ?>">
                        <i class="<?php echo e($sl['cta1_icon']); ?>"></i> <?php echo e($sl['cta1_txt']); ?>

                    </a>
                    <a href="<?php echo e($sl['cta2_url']); ?>"
                       class="inline-flex items-center gap-2 bg-white font-bold text-sm px-6 py-3 rounded-xl shadow-sm border-2 transition-all hover:shadow-md"
                       style="color:<?php echo e($sl['accent']); ?>; border-color:<?php echo e($sl['accent']); ?>">
                        <i class="<?php echo e($sl['cta2_icon']); ?>"></i> <?php echo e($sl['cta2_txt']); ?>

                    </a>
                </div>
                <div class="inline-flex items-center gap-3 bg-white rounded-2xl px-4 py-3 shadow-sm border border-gray-100 w-fit">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background-color:<?php echo e($sl['accent']); ?>18">
                        <i class="<?php echo e($sl['stat_icon']); ?> text-sm" style="color:<?php echo e($sl['accent']); ?>"></i>
                    </div>
                    <div>
                        <div class="text-lg font-black text-gray-900 leading-tight"><?php echo e($sl['stat_num']); ?></div>
                        <div class="text-xs text-gray-400 font-medium"><?php echo e($sl['stat_lbl']); ?></div>
                    </div>
                </div>
            </div>

            
            <div class="hidden lg:block relative overflow-hidden" style="min-height:520px;">
                <div class="absolute inset-0" style="clip-path: polygon(6% 0%, 100% 0%, 100% 100%, 0% 100%);">
                    <img src="<?php echo e($sl['image']); ?>" alt="<?php echo e($sl['title']); ?>" class="w-full h-full object-cover object-center">
                    <div class="absolute inset-0" style="background:linear-gradient(to right,<?php echo e($sl['bg']); ?>AA 0%,transparent 25%)"></div>
                </div>
                <div class="absolute bottom-5 right-5 bg-white/80 backdrop-blur rounded-full px-3 py-1 text-xs font-bold shadow-sm">
                    <span style="color:<?php echo e($sl['accent']); ?>"><?php echo e($si+1); ?></span><span class="text-gray-400"> / <?php echo e(count($splitSlides)); ?></span>
                </div>
            </div>

            
            <div class="lg:hidden w-full h-48 overflow-hidden rounded-2xl mb-8 mt-2">
                <img src="<?php echo e($sl['image']); ?>" alt="<?php echo e($sl['title']); ?>" class="w-full h-full object-cover">
            </div>

        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    
    <button onclick="splitSlide(-1)"
            class="absolute left-3 sm:left-5 top-1/2 -translate-y-1/2 z-30 w-10 h-10 bg-white hover:bg-primary-600 hover:text-white text-gray-500 rounded-full shadow-md border border-gray-200 flex items-center justify-center transition-all">
        <i class="fas fa-chevron-left text-sm"></i>
    </button>
    <button onclick="splitSlide(1)"
            class="absolute right-3 sm:right-5 top-1/2 -translate-y-1/2 z-30 w-10 h-10 bg-white hover:bg-primary-600 hover:text-white text-gray-500 rounded-full shadow-md border border-gray-200 flex items-center justify-center transition-all">
        <i class="fas fa-chevron-right text-sm"></i>
    </button>

    
    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-30 flex items-center gap-2">
        <?php $__currentLoopData = $splitSlides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $si => $sl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <button onclick="goSplit(<?php echo e($si); ?>)" id="sdot-<?php echo e($si); ?>"
                class="rounded-full transition-all duration-300 <?php echo e($si===0 ? 'w-7 h-2.5 bg-primary-600' : 'w-2.5 h-2.5 bg-gray-300 hover:bg-primary-400'); ?>">
        </button>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

</div>


<div class="bg-white border-t border-gray-100 shadow-sm">
    <div class="max-w-screen-xl mx-auto px-6 sm:px-10">
        <div class="grid sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-gray-100 py-5">
            <?php $__currentLoopData = [
                ['fas fa-clock',   'text-blue-600',  'bg-blue-50',  '24/7 Emergency Care',    'Round-the-clock care for any medical emergency.'],
                ['fas fa-user-md', 'text-green-600', 'bg-green-50', 'Experienced Medical Team','Highly qualified doctors dedicated to your well-being.'],
                ['fas fa-heart',   'text-red-500',   'bg-red-50',   'Patient Focused Service', 'We care about you and your family at every step.'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon,$col,$bg,$title,$desc]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="flex items-center gap-4 py-4 sm:py-0 sm:px-8 first:sm:pl-0 last:sm:pr-0">
                <div class="w-11 h-11 <?php echo e($bg); ?> rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="<?php echo e($icon); ?> <?php echo e($col); ?> text-lg"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 text-sm"><?php echo e($title); ?></h3>
                    <p class="text-xs text-gray-500 mt-0.5 leading-relaxed"><?php echo e($desc); ?></p>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>
<?php endif; ?>

<section class="py-10 sm:py-8 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">
            <div class="relative">
                <div class="rounded-3xl overflow-hidden shadow-2xl h-72 sm:h-96 lg:h-[480px]">
                    <img src="<?php echo e($settings['about_image'] ?? 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?w=800&q=80'); ?>"
                         alt="About us" class="w-full h-full object-cover">
                </div>
                
                <div class="absolute -bottom-5 right-4 sm:-bottom-6 sm:-right-6 bg-primary-600 text-white rounded-2xl p-4 sm:p-6 text-center shadow-xl">
                    <div class="text-2xl sm:text-2xl font-extrabold"><?php echo e($settings['about_stat1_num'] ?? '28+'); ?></div>
                    <div class="text-xs sm:text-sm opacity-90"><?php echo e(ls($settings, 'about_stat1_lbl', 'Years of Experience')); ?></div>
                </div>
            </div>
            <div class="space-y-5 mt-8 lg:mt-0">
                <span class="section-badge"><i class="fas fa-info-circle text-xs"></i><?php echo e(ls($settings, 'about_badge', 'About Us')); ?></span>
                <h2 class="text-2xl sm:text-2xl font-extrabold text-gray-900 leading-tight"><?php echo e(ls($settings, 'about_heading', 'Caring for Your Health')); ?></h2>
                <p class="text-gray-600 leading-relaxed"><?php echo e(ls($settings, 'about_description')); ?></p>
                <p class="text-gray-600 leading-relaxed"><?php echo e(ls($settings, 'about_mission')); ?></p>
                <div class="grid grid-cols-3 gap-3 sm:gap-4 py-2">
                    <?php $__currentLoopData = [
                        [$settings['about_stat2_num'] ?? '150+',ls($settings, 'about_stat2_lbl', 'Expert Doctors')],
                        [$settings['about_stat3_num'] ?? '50K+',ls($settings, 'about_stat3_lbl', 'Happy Patients')],
                        [$settings['about_stat4_num'] ?? '25+',ls($settings, 'about_stat4_lbl', 'Departments')],
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$num,$lbl]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="text-center p-3 sm:p-4 bg-blue-50 rounded-2xl">
                        <div class="text-2xl sm:text-2xl font-extrabold text-primary-600"><?php echo e($num); ?></div>
                        <div class="text-xs text-gray-500 mt-1"><?php echo e($lbl); ?></div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <a href="<?php echo e(route('about')); ?>" class="btn-primary text-white px-6 sm:px-8 py-3 sm:py-3.5 rounded-xl font-semibold inline-flex items-center gap-2">
                    Learn More <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>


<section class="py-10 sm:py-8 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-8 sm:mb-10">
            <span class="section-badge"><i class="fas fa-stethoscope text-xs"></i> Our Services</span>
            <h2 class="text-2xl sm:text-2xl font-extrabold text-gray-900 mt-4">Comprehensive Medical Services</h2>
            <p class="text-gray-500 mt-3 max-w-xl mx-auto text-sm sm:text-base">World-class healthcare across a broad range of specialties, all under one roof.</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
            <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-white rounded-2xl p-6 sm:p-7 card-hover border border-gray-100">
                <div class="text-3xl sm:text-4xl mb-4"><?php echo e($service->icon); ?></div>
                <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-2"><?php echo e($service->getLocalTitle()); ?></h3>
                <p class="text-gray-500 text-sm leading-relaxed"><?php echo e($service->getLocalDescription()); ?></p>
                <a href="<?php echo e(route('services')); ?>" class="mt-4 inline-flex items-center gap-2 text-primary-600 font-semibold text-sm hover:gap-3 transition-all">
                    Learn More <i class="fas fa-arrow-right text-xs"></i>
                </a>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="text-center mt-8 sm:mt-10">
            <a href="<?php echo e(route('services')); ?>" class="btn-primary text-white px-6 sm:px-8 py-3 sm:py-3.5 rounded-xl font-semibold inline-flex items-center gap-2">
                View All Services <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>


<section class="py-10 sm:py-8 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-8 sm:mb-10">
            <span class="section-badge"><i class="fas fa-user-md text-xs"></i> Our Doctors</span>
            <h2 class="text-2xl sm:text-2xl font-extrabold text-gray-900 mt-4">Meet Our Expert Team</h2>
            <p class="text-gray-500 mt-3 max-w-xl mx-auto text-sm sm:text-base">Highly qualified and experienced physicians dedicated to your well-being.</p>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            <?php $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doctor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-white rounded-2xl overflow-hidden card-hover border border-gray-100 group">
                <div class="relative overflow-hidden h-40 sm:h-56">
                    <img src="<?php echo e($doctor->image ?? 'https://via.placeholder.com/400x300'); ?>"
                         alt="<?php echo e($doctor->name); ?>"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <?php if($doctor->is_available): ?>
                    <span class="absolute top-2 right-2 sm:top-3 sm:right-3 bg-green-500 text-white text-xs font-semibold px-2 py-0.5 sm:px-3 sm:py-1 rounded-full">Available</span>
                    <?php else: ?>
                    <span class="absolute top-2 right-2 sm:top-3 sm:right-3 bg-gray-400 text-white text-xs font-semibold px-2 py-0.5 sm:px-3 sm:py-1 rounded-full">Busy</span>
                    <?php endif; ?>
                </div>
                <div class="p-3 sm:p-5">
                    <h3 class="font-bold text-gray-900 text-sm sm:text-base"><?php echo e($doctor->name); ?></h3>
                    <p class="text-primary-600 text-xs sm:text-sm font-medium"><?php echo e($doctor->getLocalSpecialty()); ?></p>
                    <p class="text-gray-400 text-xs mt-1 hidden sm:block"><i class="fas fa-briefcase mr-1"></i><?php echo e($doctor->experience); ?></p>
                    <a href="<?php echo e(route('appointment')); ?>" class="mt-3 w-full bg-blue-50 hover:bg-primary-600 hover:text-white text-primary-600 py-2 rounded-xl text-xs sm:text-sm font-semibold text-center block transition">
                        Book Now
                    </a>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="text-center mt-8 sm:mt-10">
            <a href="<?php echo e(route('doctors')); ?>" class="btn-primary text-white px-6 sm:px-8 py-3 sm:py-3.5 rounded-xl font-semibold inline-flex items-center gap-2">
                View All Doctors <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>


<section class="py-10 sm:py-8 bg-primary-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-10 sm:mb-12">
            <span class="bg-white/20 text-white text-xs font-bold uppercase tracking-widest px-4 py-2 rounded-full inline-block">
                <?php echo e($settings['why_heading'] ?? 'Why Choose Us'); ?>

            </span>
            <h2 class="text-2xl sm:text-2xl font-extrabold mt-4">
                <?php echo e(ls($settings, 'why_subheading', 'Our Commitment to Excellence')); ?>

            </h2>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            <?php $__currentLoopData = [1,2,3,4]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $wDefIcons = ['fas fa-award','fas fa-flask','fas fa-hands-helping','fas fa-shield-alt'];
                $wDefTitles = ['Accredited Hospital','Advanced Technology','Compassionate Care','Safe & Secure'];
                $wDefDescs  = [
                    'Fully certified and accredited by national health authorities.',
                    'Cutting-edge equipment for precise diagnosis and treatment.',
                    'Patient well-being is at the heart of everything we do.',
                    'Highest standards of safety and hygiene maintained always.',
                ];
                $wIcon  = $settings['why'.$i.'_icon']  ?? $wDefIcons[$i-1];
                $wTitle = ls($settings, 'why'.$i.'_title', $wDefTitles[$i-1]);
                $wDesc  = ls($settings, 'why'.$i.'_desc',  $wDefDescs[$i-1]);
            ?>
            <div class="bg-white/10 hover:bg-white/20 rounded-2xl p-5 sm:p-7 text-center transition">
                <div class="w-12 h-12 sm:w-14 sm:h-14 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-3 sm:mb-4">
                    <i class="<?php echo e($wIcon); ?> text-xl sm:text-2xl"></i>
                </div>
                <h3 class="font-bold text-sm sm:text-lg mb-1 sm:mb-2"><?php echo e($wTitle); ?></h3>
                <p class="text-blue-100 text-xs sm:text-sm leading-relaxed hidden sm:block"><?php echo e($wDesc); ?></p>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>


<section class="py-10 sm:py-8 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-8 sm:mb-10">
            <span class="section-badge"><i class="fas fa-building text-xs"></i> Facilities</span>
            <h2 class="text-2xl sm:text-2xl font-extrabold text-gray-900 mt-4">World-Class Facilities</h2>
            <p class="text-gray-500 mt-3 max-w-xl mx-auto text-sm sm:text-base">State-of-the-art infrastructure designed for the best patient experience.</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
            <?php $__currentLoopData = $facilities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $facility): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-white rounded-2xl p-5 sm:p-7 card-hover border border-gray-100 flex gap-4 items-start">
                <div class="text-3xl sm:text-4xl flex-shrink-0"><?php echo e($facility->icon); ?></div>
                <div>
                    <h3 class="font-bold text-gray-900 mb-1 sm:mb-2 text-sm sm:text-base"><?php echo e($facility->getLocalTitle()); ?></h3>
                    <p class="text-gray-500 text-xs sm:text-sm leading-relaxed"><?php echo e($facility->getLocalDescription()); ?></p>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="text-center mt-8 sm:mt-10">
            <a href="<?php echo e(route('facilities')); ?>" class="btn-primary text-white px-6 sm:px-8 py-3 sm:py-3.5 rounded-xl font-semibold inline-flex items-center gap-2">
                View All Facilities <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>


<?php if($testimonials->count()): ?>
<section class="py-10 sm:py-8 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-8 sm:mb-10">
            <span class="section-badge"><i class="fas fa-quote-left text-xs"></i> Testimonials</span>
            <h2 class="text-2xl sm:text-2xl font-extrabold text-gray-900 mt-4">What Our Patients Say</h2>
        </div>
        <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-5 sm:gap-6">
            <?php $__currentLoopData = $testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-gray-50 rounded-2xl p-5 sm:p-7 card-hover border border-gray-100">
                <div class="flex gap-1 mb-3 sm:mb-4">
                    <?php for($i=0;$i<$t->rating;$i++): ?><i class="fas fa-star star text-sm"></i><?php endfor; ?>
                    <?php for($i=$t->rating;$i<5;$i++): ?><i class="fas fa-star text-gray-200 text-sm"></i><?php endfor; ?>
                </div>
                <p class="text-gray-600 leading-relaxed italic mb-4 sm:mb-6 text-sm">"<?php echo e($t->getLocalContent()); ?>"</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 sm:w-11 sm:h-11 bg-primary-600 rounded-full flex items-center justify-center flex-shrink-0">
                        <span class="text-white font-bold text-sm sm:text-base"><?php echo e(substr($t->name,0,1)); ?></span>
                    </div>
                    <div>
                        <div class="font-semibold text-gray-900 text-sm sm:text-base"><?php echo e($t->name); ?></div>
                        <div class="text-xs text-gray-400"><?php echo e($t->getLocalRole()); ?></div>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php $latestNews = \App\Models\News::published()->take(3)->get(); ?>
<?php if($latestNews->count()): ?>
<section class="py-10 sm:py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex justify-between items-center mb-8">
            <div>
                <span class="section-badge"><i class="fas fa-newspaper text-xs"></i> Latest Updates</span>
                <h2 class="text-2xl font-extrabold text-gray-900 mt-3">News &amp; Events</h2>
            </div>
            <a href="<?php echo e(route('news')); ?>" class="text-sm text-primary-600 hover:text-primary-700 font-semibold flex items-center gap-1">
                View all <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>
        <div class="grid sm:grid-cols-3 gap-5">
            <?php $__currentLoopData = $latestNews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('news.show', $n->slug)); ?>"
               class="bg-white rounded-2xl overflow-hidden card-hover border border-gray-100 group flex flex-col">
                <div class="relative h-40 overflow-hidden bg-blue-50">
                    <?php if($n->image): ?>
                    <img src="<?php echo e($n->image); ?>" alt="<?php echo e($n->getLocalTitle()); ?>"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <?php else: ?>
                    <div class="w-full h-full flex items-center justify-center">
                        <i class="fas fa-newspaper text-blue-200 text-4xl"></i>
                    </div>
                    <?php endif; ?>
                    <span class="absolute top-3 left-3 <?php echo e($n->category_color); ?> text-xs font-bold px-2.5 py-1 rounded-full">
                        <?php echo e($n->category_label); ?>

                    </span>
                </div>
                <div class="p-4 flex-1 flex flex-col">
                    <p class="text-xs text-gray-400 mb-1"><?php echo e($n->published_at?->format('M d, Y')); ?></p>
                    <h3 class="font-bold text-gray-900 text-sm mb-2 group-hover:text-primary-600 transition line-clamp-2 flex-1">
                        <?php echo e($n->getLocalTitle()); ?>

                    </h3>
                    <span class="text-xs text-primary-600 font-semibold flex items-center gap-1">
                        Read more <i class="fas fa-arrow-right text-[10px]"></i>
                    </span>
                </div>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php endif; ?>



<section class="py-10 sm:py-8 bg-gradient-to-br from-blue-900 via-blue-800 to-blue-700 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid lg:grid-cols-2 gap-10 sm:gap-12 items-center">
            <div>
                <span class="bg-white/20 text-white text-xs font-bold uppercase tracking-widest px-4 py-2 rounded-full inline-block mb-5 sm:mb-6">Book Appointment</span>
                <h2 class="text-2xl sm:text-2xl font-extrabold mb-3 sm:mb-4"><?php echo e(ls($settings, 'appt_heading', 'Book an Appointment')); ?></h2>
                <p class="text-blue-200 text-sm mb-6 sm:mb-8"><?php echo e(ls($settings, 'appt_subheading')); ?></p>
                <div class="flex flex-col gap-3">
                    <?php $__currentLoopData = [['fas fa-phone','Call Us',$settings['site_phone'] ?? ''],['fas fa-envelope','Email Us',$settings['site_email'] ?? ''],['fas fa-clock','Working Hours',$settings['site_hours'] ?? '']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon,$label,$val]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center gap-4 bg-white/10 rounded-xl px-4 sm:px-5 py-3 sm:py-4">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0"><i class="<?php echo e($icon); ?> text-sm sm:text-base"></i></div>
                        <div><div class="text-xs sm:text-sm text-blue-200"><?php echo e($label); ?></div><div class="font-semibold text-sm sm:text-base"><?php echo e($val); ?></div></div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            
            <div class="bg-white rounded-3xl p-6 sm:p-8 text-gray-800">
                <?php if(session('success')): ?>
                <div class="bg-green-50 border border-green-200 text-green-800 p-4 rounded-xl mb-6 flex items-center gap-3 text-sm">
                    <i class="fas fa-check-circle text-green-500"></i> <?php echo e(session('success')); ?>

                </div>
                <?php endif; ?>
                <h3 class="text-xl sm:text-2xl font-bold mb-5 sm:mb-6">Quick Appointment</h3>
                <form action="<?php echo e(route('appointment.store')); ?>" method="POST" class="space-y-4">
                    <?php echo csrf_field(); ?>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <input type="text" name="patient_name" placeholder="Your Name" required value="<?php echo e(old('patient_name')); ?>"
                               class="col-span-2 sm:col-span-1 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-600 w-full">
                        <input type="email" name="email" placeholder="Email Address" required value="<?php echo e(old('email')); ?>"
                               class="col-span-2 sm:col-span-1 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-600 w-full">
                    </div>
                    <input type="tel" name="phone" placeholder="Phone Number" required value="<?php echo e(old('phone')); ?>"
                           class="border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-600 w-full">
                    <select name="department" class="border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-600 w-full text-gray-500">
                        <option value="">Select Department</option>
                        <?php $__currentLoopData = \App\Models\Service::active()->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($s->title); ?>" <?php if(old('department')==$s->title): echo 'selected'; endif; ?>><?php echo e($s->title); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <input type="date" name="preferred_date" required value="<?php echo e(old('preferred_date')); ?>" min="<?php echo e(date('Y-m-d')); ?>"
                           class="border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-600 w-full">
                    <button type="submit" class="btn-primary text-white w-full py-3.5 sm:py-4 rounded-xl font-bold text-sm sm:text-base">
                        <i class="fas fa-calendar-check mr-2"></i> Book Appointment
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<?php if(($settings['hero_style'] ?? 'circles') === 'slider'): ?>
<script>
(function() {
    var current = 0;
    var total   = document.querySelectorAll('.hero-slide').length;
    var timer   = setInterval(function() { changeSlide(1); }, 5000);

    window.changeSlide = function(dir) {
        clearInterval(timer);
        goToSlide((current + dir + total) % total);
        timer = setInterval(function() { changeSlide(1); }, 5000);
    };

    window.goToSlide = function(n) {
        var oldSlide = document.getElementById('slide-' + current);
        var oldDot   = document.getElementById('dot-'   + current);
        if (oldSlide) { oldSlide.classList.replace('opacity-100','opacity-0'); oldSlide.classList.add('pointer-events-none'); oldSlide.classList.remove('relative'); oldSlide.classList.add('absolute'); }
        if (oldDot)   { oldDot.classList.remove('w-7','h-2.5','bg-primary-600'); oldDot.classList.add('w-2.5','h-2.5','bg-white/50'); }
        current = n;
        var newSlide = document.getElementById('slide-' + current);
        var newDot   = document.getElementById('dot-'   + current);
        if (newSlide) { newSlide.classList.replace('opacity-0','opacity-100'); newSlide.classList.remove('pointer-events-none'); }
        if (newDot)   { newDot.classList.add('w-7','h-2.5','bg-white'); newDot.classList.remove('w-2.5','h-2.5','bg-white/50'); }
        <?php $slideBadges = [ $settings['hero_slide1_badge'] ?? 'Quality Care', $settings['hero_slide2_badge'] ?? 'Advanced Technology', $settings['hero_slide3_badge'] ?? 'Expert Medical Team', ]; ?>
        var badges = <?php echo json_encode($slideBadges, 15, 512) ?>;
        var badgeEl   = document.getElementById('slideBadgeText');
        var counterEl = document.getElementById('slideCounter');
        if (badgeEl)   badgeEl.textContent   = badges[current] || '';
        if (counterEl) counterEl.textContent = current + 1;
    };
})();
</script>
<?php endif; ?>

<?php if(($settings['hero_style'] ?? 'circles') === 'split'): ?>
<script>
(function() {
    var cur   = 0;
    var total = document.querySelectorAll('.split-slide').length;
    var timer = setInterval(function() { splitSlide(1); }, 5500);

    window.splitSlide = function(dir) {
        clearInterval(timer);
        goSplit((cur + dir + total) % total);
        timer = setInterval(function() { splitSlide(1); }, 5500);
    };

    window.goSplit = function(n) {
        var oldEl  = document.getElementById('split-' + cur);
        var oldDot = document.getElementById('sdot-'  + cur);
        if (oldEl) {
            oldEl.classList.replace('opacity-100','opacity-0');
            oldEl.classList.remove('relative');
            oldEl.classList.add('absolute','inset-0','pointer-events-none');
        }
        if (oldDot) {
            oldDot.classList.remove('w-7','h-2.5','bg-primary-600');
            oldDot.classList.add('w-2.5','h-2.5','bg-gray-300');
        }
        cur = n;
        var newEl  = document.getElementById('split-' + cur);
        var newDot = document.getElementById('sdot-'  + cur);
        if (newEl) {
            newEl.classList.replace('opacity-0','opacity-100');
            newEl.classList.remove('absolute','inset-0','pointer-events-none');
            newEl.classList.add('relative');
        }
        if (newDot) {
            newDot.classList.add('w-7','h-2.5','bg-primary-600');
            newDot.classList.remove('w-2.5','h-2.5','bg-gray-300');
        }
    };
})();
</script>
<?php endif; ?>
<?php $__env->stopPush(); ?>






<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\IN-TECH\Desktop\hospital-site\resources\views/home.blade.php ENDPATH**/ ?>