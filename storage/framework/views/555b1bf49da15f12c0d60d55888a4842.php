
<?php $sep = $settings['site_title_separator'] ?? ' - '; ?>

<?php $__env->startSection('title', 'Visiting Hours' . $sep . ($settings['site_name'] ?? 'Semere Primary Hospital')); ?>

<?php $__env->startSection('content'); ?>

<?php if (isset($component)) { $__componentOriginalb00c7f6baf7ea834a0251f4153d10b8b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb00c7f6baf7ea834a0251f4153d10b8b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-banner','data' => ['label' => 'Patient Guide','title' => 'Visiting Hours','subtitle' => 'Know when you can visit your loved ones at '.e($settings['site_name'] ?? 'Semere Primary Hospital').'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-banner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Patient Guide','title' => 'Visiting Hours','subtitle' => 'Know when you can visit your loved ones at '.e($settings['site_name'] ?? 'Semere Primary Hospital').'']); ?>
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
    <div class="max-w-4xl mx-auto px-4 sm:px-6">

        
        <div class="text-center mb-12">
            <span class="section-badge"><i class="fas fa-clock text-xs"></i> Opening Hours</span>
            <h2 class="text-2xl font-extrabold text-gray-900 mt-4">Hospital Hours</h2>
        </div>

        <div class="grid sm:grid-cols-3 gap-5 mb-8">
            <?php $__currentLoopData = [
                ['fas fa-hospital','bg-blue-600 text-white',   'Outpatient (OPD)',  'Mon â€“ Sat','8:00 AM â€“ 8:00 PM','Closed on public holidays (emergency always open)'],
                ['fas fa-ambulance','bg-red-500 text-white',   'Emergency Unit',    'Every Day','24 Hours / 7 Days','Never closed â€” always staffed and ready'],
                ['fas fa-flask','bg-green-600 text-white',     'Laboratory',        'Mon â€“ Sat','7:30 AM â€“ 6:00 PM','Urgent tests available outside normal hours'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon,$bg,$name,$days,$hours,$note]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="rounded-2xl overflow-hidden shadow-sm border border-gray-100 card-hover">
                <div class="<?php echo e($bg); ?> p-5 text-center">
                    <i class="<?php echo e($icon); ?> text-3xl mb-2"></i>
                    <h3 class="font-bold text-lg"><?php echo e($name); ?></h3>
                </div>
                <div class="p-5 text-center bg-white">
                    <div class="text-gray-500 text-sm mb-1"><?php echo e($days); ?></div>
                    <div class="text-2xl font-extrabold text-gray-900 mb-2"><?php echo e($hours); ?></div>
                    <p class="text-gray-400 text-xs"><?php echo e($note); ?></p>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <div class="bg-gray-50 rounded-3xl p-8 border border-gray-100 mb-10">
            <h2 class="text-xl font-extrabold text-gray-900 mb-6 flex items-center gap-3">
                <span class="w-9 h-9 bg-blue-100 rounded-xl flex items-center justify-center"><i class="fas fa-users text-blue-600 text-sm"></i></span>
                Inpatient Visiting Schedule
            </h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-blue-600 text-white">
                            <th class="px-5 py-3 text-left font-semibold rounded-tl-xl">Ward</th>
                            <th class="px-5 py-3 text-left font-semibold">Morning Visit</th>
                            <th class="px-5 py-3 text-left font-semibold">Afternoon Visit</th>
                            <th class="px-5 py-3 text-left font-semibold rounded-tr-xl">Max Visitors</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php $__currentLoopData = [
                            ['General Ward',          '10:00 AM â€“ 12:00 PM','4:00 PM â€“ 6:00 PM','2 visitors'],
                            ['Maternity Ward',        '10:00 AM â€“ 12:00 PM','4:00 PM â€“ 6:00 PM','Spouse only outside hours'],
                            ['Pediatrics Ward',       'Parent stays 24/7',  'Parent stays 24/7','1 parent at all times'],
                            ['Surgical Ward',         '10:00 AM â€“ 11:30 AM','5:00 PM â€“ 6:30 PM','1 visitor only'],
                            ['Private Rooms',         'Flexible',           'Flexible',          '2 visitors at a time'],
                            ['ICU / HDU',             'By arrangement only','By arrangement only','1 immediate family member'],
                        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$ward,$morning,$afternoon,$max]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="hover:bg-blue-50/40">
                            <td class="px-5 py-3.5 font-semibold text-gray-800"><?php echo e($ward); ?></td>
                            <td class="px-5 py-3.5 text-gray-600"><?php echo e($morning); ?></td>
                            <td class="px-5 py-3.5 text-gray-600"><?php echo e($afternoon); ?></td>
                            <td class="px-5 py-3.5">
                                <span class="bg-blue-100 text-blue-700 text-xs font-semibold px-2.5 py-1 rounded-full"><?php echo e($max); ?></span>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>

        
        <div class="grid md:grid-cols-2 gap-6">
            <div class="bg-blue-50 rounded-2xl p-6 border border-blue-100">
                <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-check-circle text-blue-500"></i> Visitor Guidelines
                </h3>
                <ul class="space-y-2 text-sm text-gray-600">
                    <?php $__currentLoopData = ['Sign in at the reception before visiting','Wash or sanitise your hands before entering a ward','Speak quietly and avoid disturbing other patients','Bring small, practical gifts (not flowers in clinical areas)','Follow all instructions from nursing staff','Respect patient privacy at all times']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="flex items-start gap-2"><i class="fas fa-check text-blue-400 mt-0.5 flex-shrink-0 text-xs"></i><?php echo e($rule); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
            <div class="bg-red-50 rounded-2xl p-6 border border-red-100">
                <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-times-circle text-red-500"></i> Please Do Not
                </h3>
                <ul class="space-y-2 text-sm text-gray-600">
                    <?php $__currentLoopData = ['Visit if you are unwell, have a fever or cough','Bring food without checking with the nursing staff','Use mobile phones loudly in wards','Disturb other patients in their beds','Bring children under 10 years into clinical wards','Exceed the allowed number of visitors per patient']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="flex items-start gap-2"><i class="fas fa-times text-red-400 mt-0.5 flex-shrink-0 text-xs"></i><?php echo e($rule); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        </div>

        
        <div class="mt-10 bg-slate-50 rounded-2xl p-6 border border-slate-200 flex flex-wrap gap-4 items-center justify-between">
            <div>
                <h3 class="font-bold text-gray-900">Need More Information?</h3>
                <p class="text-gray-500 text-sm">Call our reception for specific ward enquiries.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="tel:<?php echo e($settings['site_phone'] ?? ''); ?>" class="btn-primary text-white px-5 py-2.5 rounded-xl font-semibold text-sm flex items-center gap-2">
                    <i class="fas fa-phone"></i> <?php echo e($settings['site_phone'] ?? 'Call Us'); ?>

                </a>
                <a href="<?php echo e(route('contact')); ?>" class="bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 px-5 py-2.5 rounded-xl font-semibold text-sm flex items-center gap-2 transition">
                    <i class="fas fa-envelope"></i> Contact Us
                </a>
            </div>
        </div>

    </div>
</section>

<?php $__env->stopSection(); ?>






<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\IN-TECH\Desktop\hospital-site\resources\views/guide/visiting-hours.blade.php ENDPATH**/ ?>