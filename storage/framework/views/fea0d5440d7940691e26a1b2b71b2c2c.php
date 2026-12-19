
<?php $sep = $settings['site_title_separator'] ?? ' - '; ?>

<?php $__env->startSection('title', __('site.page_about') . $sep . ($settings['site_name'] ?? 'Semere Primary Hospital')); ?>

<?php $__env->startSection('content'); ?>


<?php if (isset($component)) { $__componentOriginalb00c7f6baf7ea834a0251f4153d10b8b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb00c7f6baf7ea834a0251f4153d10b8b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-banner','data' => ['label' => 'About Us','title' => ''.e(__('site.page_about')).'','subtitle' => ''.e(($settings['site_name'] ?? 'Semere Primary Hospital') . ' - ' . ls($settings,'site_tagline')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-banner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'About Us','title' => ''.e(__('site.page_about')).'','subtitle' => ''.e(($settings['site_name'] ?? 'Semere Primary Hospital') . ' - ' . ls($settings,'site_tagline')).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb00c7f6baf7ea834a0251f4153d10b8b)): ?>
<?php $attributes = $__attributesOriginalb00c7f6baf7ea834a0251f4153d10b8b; ?>
<?php unset($__attributesOriginalb00c7f6baf7ea834a0251f4153d10b8b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb00c7f6baf7ea834a0251f4153d10b8b)): ?>
<?php $component = $__componentOriginalb00c7f6baf7ea834a0251f4153d10b8b; ?>
<?php unset($__componentOriginalb00c7f6baf7ea834a0251f4153d10b8b); ?>
<?php endif; ?>


<section class="py-10 sm:py-8 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">

            <div class="relative">
                <div class="rounded-3xl overflow-hidden shadow-2xl h-72 sm:h-96 lg:h-[500px]">
                    <img src="<?php echo e($settings['about_image'] ?? 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?w=800&q=80'); ?>"
                         alt="About <?php echo e($settings['site_name'] ?? ''); ?>" class="w-full h-full object-cover">
                </div>
                <div class="absolute -bottom-5 right-4 sm:-bottom-6 sm:-right-6 bg-primary-600 text-white rounded-2xl p-4 sm:p-6 text-center shadow-xl">
                    <div class="text-2xl sm:text-2xl font-extrabold"><?php echo e($settings['about_stat1_num'] ?? '15+'); ?></div>
                    <div class="text-xs sm:text-sm opacity-90"><?php echo e(ls($settings,'about_stat1_lbl','Years of Service')); ?></div>
                </div>
            </div>

            <div class="space-y-5 mt-8 lg:mt-0">
                <span class="section-badge">
                    <i class="fas fa-info-circle text-xs"></i>
                    <?php echo e(ls($settings,'about_badge','About Us')); ?>

                </span>
                <h2 class="text-2xl sm:text-2xl font-extrabold text-gray-900 leading-tight">
                    <?php echo e(ls($settings,'about_heading','Dedicated to Your Health & Well-Being')); ?>

                </h2>
                <p class="text-gray-600 leading-relaxed sm:text-lg"><?php echo e(ls($settings,'about_description')); ?></p>
                <p class="text-gray-600 leading-relaxed"><?php echo e(ls($settings,'about_mission')); ?></p>

                <div class="grid grid-cols-3 gap-3 sm:gap-4 py-2">
                    <?php $__currentLoopData = [
                        [$settings['about_stat2_num'] ?? '50+',  ls($settings,'about_stat2_lbl','Medical Specialists')],
                        [$settings['about_stat3_num'] ?? '30K+', ls($settings,'about_stat3_lbl','Patients Served')],
                        [$settings['about_stat4_num'] ?? '15+',  ls($settings,'about_stat4_lbl','Departments')],
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$num,$lbl]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="text-center p-3 sm:p-4 bg-blue-50 rounded-2xl">
                        <div class="text-2xl sm:text-2xl font-extrabold text-primary-600"><?php echo e($num); ?></div>
                        <div class="text-xs text-gray-500 mt-1"><?php echo e($lbl); ?></div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </div>
</section>


<?php if($doctors->count()): ?>
<section class="py-10 sm:py-8 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-8 sm:mb-10">
            <span class="section-badge">
                <i class="fas fa-user-md text-xs"></i>
                <?php echo e(ls($settings,'about_team_badge','Our Team')); ?>

            </span>
            <h2 class="text-2xl sm:text-2xl font-extrabold text-gray-900 mt-4">
                <?php echo e(ls($settings,'about_team_heading','Meet Our Medical Team')); ?>

            </h2>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            <?php $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doctor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-white rounded-2xl overflow-hidden card-hover border border-gray-100 group">
                <div class="relative overflow-hidden h-40 sm:h-56">
                    <img src="<?php echo e($doctor->image ?? 'https://ui-avatars.com/api/?name='.urlencode($doctor->name).'&background=1a56db&color=fff&size=400'); ?>"
                         alt="<?php echo e($doctor->name); ?>"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <?php if($doctor->is_available): ?>
                    <span class="absolute top-2 right-2 sm:top-3 sm:right-3 bg-green-500 text-white text-xs font-semibold px-2 py-0.5 sm:px-3 sm:py-1 rounded-full">
                        <?php echo e(__('site.available')); ?>

                    </span>
                    <?php endif; ?>
                </div>
                <div class="p-3 sm:p-5 text-center">
                    <h3 class="font-bold text-gray-900 text-sm sm:text-base"><?php echo e($doctor->name); ?></h3>
                    <p class="text-primary-600 text-xs sm:text-sm font-medium"><?php echo e($doctor->getLocalSpecialty()); ?></p>
                    <p class="text-gray-400 text-xs mt-1 hidden sm:block"><?php echo e($doctor->experience); ?></p>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php endif; ?>


<section class="py-10 sm:py-8 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-8 sm:mb-10">
            <span class="section-badge">
                <i class="fas fa-star text-xs"></i>
                <?php echo e(__('site.core_values')); ?>

            </span>
            <h2 class="text-2xl sm:text-2xl font-extrabold text-gray-900 mt-4">
                <?php echo e(ls($settings,'about_values_heading','Our Core Values')); ?>

            </h2>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            <?php $__currentLoopData = [1,2,3,4]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $defaults = [
                    1 => ['fas fa-heart',     'text-red-500',    'Compassion', 'We treat every patient with empathy, dignity and respect.'],
                    2 => ['fas fa-medal',     'text-yellow-500', 'Excellence', 'We strive for the highest standards in medical care and service.'],
                    3 => ['fas fa-shield-alt','text-blue-500',   'Integrity',  'Transparency and ethical practice guide every decision we make.'],
                    4 => ['fas fa-lightbulb', 'text-green-500',  'Innovation', 'We embrace the latest research and technology for better outcomes.'],
                ];
                $icon  = $settings['value'.$i.'_icon']  ?? $defaults[$i][0];
                $color = $settings['value'.$i.'_color'] ?? $defaults[$i][1];
                $title = ls($settings, 'value'.$i.'_title', $defaults[$i][2]);
                $desc  = ls($settings, 'value'.$i.'_desc',  $defaults[$i][3]);
            ?>
            <div class="bg-gray-50 rounded-2xl p-5 sm:p-7 text-center card-hover border border-gray-100">
                <div class="w-12 h-12 sm:w-14 sm:h-14 bg-white rounded-2xl shadow-sm flex items-center justify-center mx-auto mb-3 sm:mb-4">
                    <i class="<?php echo e($icon); ?> <?php echo e($color); ?> text-xl sm:text-2xl"></i>
                </div>
                <h3 class="font-bold text-gray-900 mb-1 sm:mb-2 text-sm sm:text-base"><?php echo e($title); ?></h3>
                <p class="text-gray-500 text-xs sm:text-sm leading-relaxed"><?php echo e($desc); ?></p>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>






<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\IN-TECH\Desktop\hospital-site\resources\views/about.blade.php ENDPATH**/ ?>