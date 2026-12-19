
<?php $sep = $settings['site_title_separator'] ?? ' - '; ?>

<?php $__env->startSection('title', 'Health Tips' . $sep . ($settings['site_name'] ?? 'Semere Primary Hospital')); ?>

<?php $__env->startSection('content'); ?>

<?php if (isset($component)) { $__componentOriginalb00c7f6baf7ea834a0251f4153d10b8b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb00c7f6baf7ea834a0251f4153d10b8b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-banner','data' => ['label' => 'Patient Guide','title' => 'Health Tips','subtitle' => 'Practical advice to help you and your family stay healthy']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-banner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Patient Guide','title' => 'Health Tips','subtitle' => 'Practical advice to help you and your family stay healthy']); ?>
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
    <div class="max-w-5xl mx-auto px-4 sm:px-6">

        
        <div class="bg-gradient-to-br from-blue-600 to-blue-800 rounded-3xl p-8 sm:p-10 text-white mb-12 flex flex-col md:flex-row items-center gap-8">
            <div class="w-20 h-20 bg-white/20 rounded-2xl flex items-center justify-center flex-shrink-0">
                <i class="fas fa-heartbeat text-4xl"></i>
            </div>
            <div>
                <h2 class="text-2xl font-extrabold mb-2">Your Health Is Your Greatest Wealth</h2>
                <p class="text-blue-100 leading-relaxed">Small daily habits make the biggest difference. Exercise regularly, eat balanced meals, drink enough water, and visit your doctor for routine check-ups â€” even when you feel well. Prevention is always better than cure.</p>
            </div>
        </div>

        
        <div class="grid sm:grid-cols-2 gap-8">

            <?php $__currentLoopData = [
                ['fas fa-apple-alt','text-green-500','bg-green-50','Nutrition & Diet',[
                    'Eat plenty of fruits, vegetables and whole grains every day.',
                    'Limit sugar, salt, and processed foods.',
                    'Drink 8 glasses of water daily.',
                    'Eat smaller meals more frequently rather than large portions.',
                    'Breastfeed babies exclusively for the first 6 months.',
                ]],
                ['fas fa-running','text-blue-500','bg-blue-50','Physical Activity',[
                    'Aim for at least 30 minutes of moderate exercise most days.',
                    'Walking is one of the best and most accessible exercises.',
                    'Stretching and flexibility exercises prevent injuries.',
                    'Children need at least 60 minutes of physical activity daily.',
                    'Avoid sitting for long periods â€” take breaks to move around.',
                ]],
                ['fas fa-brain','text-purple-500','bg-purple-50','Mental Health',[
                    'Talk to someone you trust when you feel stressed or overwhelmed.',
                    'Get 7â€“8 hours of quality sleep every night.',
                    'Practice deep breathing or meditation to reduce stress.',
                    'Maintain social connections with family and friends.',
                    'Seek professional help if you feel persistently sad or anxious.',
                ]],
                ['fas fa-shield-virus','text-amber-500','bg-amber-50','Disease Prevention',[
                    'Wash your hands frequently with soap and water.',
                    'Keep all vaccinations up to date for yourself and your children.',
                    'Use mosquito nets and repellents to prevent malaria.',
                    'Cover your mouth and nose when coughing or sneezing.',
                    'Get regular health screenings for blood pressure, blood sugar and cholesterol.',
                ]],
                ['fas fa-baby','text-pink-500','bg-pink-50','Maternal & Child Health',[
                    'Attend all antenatal clinic appointments during pregnancy.',
                    'Take folic acid before and during early pregnancy.',
                    'Ensure children receive all recommended vaccinations.',
                    'Monitor your child\'s growth through regular clinic visits.',
                    'Seek medical attention immediately for fever in young children.',
                ]],
                ['fas fa-tooth','text-cyan-500','bg-cyan-50','Oral Health',[
                    'Brush teeth at least twice a day with fluoride toothpaste.',
                    'Floss daily to remove plaque between teeth.',
                    'Limit sugary drinks and snacks.',
                    'Visit a dentist for a check-up at least once a year.',
                    'Children\'s dental care starts as soon as the first tooth appears.',
                ]],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon,$col,$bg,$category,$tips]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="<?php echo e($bg); ?> rounded-2xl p-6 border border-gray-100 card-hover">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm">
                        <i class="<?php echo e($icon); ?> <?php echo e($col); ?> text-lg"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 text-base sm:text-lg"><?php echo e($category); ?></h3>
                </div>
                <ul class="space-y-2.5">
                    <?php $__currentLoopData = $tips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="flex items-start gap-2.5 text-sm text-gray-600">
                        <i class="fas fa-check-circle <?php echo e($col); ?> mt-0.5 flex-shrink-0 text-xs"></i>
                        <span><?php echo e($tip); ?></span>
                    </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </div>

        
        <div class="mt-12 bg-red-50 border border-red-200 rounded-3xl p-8">
            <div class="flex items-start gap-4 mb-5">
                <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
                <div>
                    <h3 class="text-xl font-extrabold text-red-800">Warning Signs â€” Seek Emergency Care Immediately</h3>
                    <p class="text-red-600 text-sm mt-1">Go to the emergency department or call us if you or someone you know experiences any of these:</p>
                </div>
            </div>
            <div class="grid sm:grid-cols-2 gap-3">
                <?php $__currentLoopData = ['Chest pain or difficulty breathing','Sudden severe headache or confusion','Heavy uncontrolled bleeding','Loss of consciousness or seizures','High fever with stiff neck','Severe burns or poisoning','Stroke symptoms (face drooping, arm weakness, speech difficulty)','Severe allergic reaction (swelling of throat or face)']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sign): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-start gap-2 text-sm text-red-700">
                    <i class="fas fa-times-circle text-red-500 mt-0.5 flex-shrink-0"></i>
                    <span><?php echo e($sign); ?></span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="tel:<?php echo e($settings['site_phone'] ?? ''); ?>" class="btn-primary text-white px-6 py-3 rounded-xl font-bold flex items-center gap-2">
                    <i class="fas fa-phone"></i> Call Emergency: <?php echo e($settings['site_phone'] ?? ''); ?>

                </a>
                <a href="<?php echo e(route('contact')); ?>" class="bg-red-100 hover:bg-red-200 text-red-700 px-6 py-3 rounded-xl font-bold flex items-center gap-2 transition">
                    <i class="fas fa-map-marker-alt"></i> Find Us
                </a>
            </div>
        </div>

    </div>
</section>

<?php $__env->stopSection(); ?>






<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\IN-TECH\Desktop\hospital-site\resources\views/guide/health-tips.blade.php ENDPATH**/ ?>