
<?php $sep = $settings['site_title_separator'] ?? ' - '; ?>

<?php $__env->startSection('title', 'FAQ' . $sep . ($settings['site_name'] ?? 'Semere Primary Hospital')); ?>

<?php $__env->startSection('content'); ?>

<?php if (isset($component)) { $__componentOriginalb00c7f6baf7ea834a0251f4153d10b8b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb00c7f6baf7ea834a0251f4153d10b8b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-banner','data' => ['label' => 'Patient Guide','title' => 'Frequently Asked Questions','subtitle' => 'Quick answers to the most common questions from our patients']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-banner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Patient Guide','title' => 'Frequently Asked Questions','subtitle' => 'Quick answers to the most common questions from our patients']); ?>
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
    <div class="max-w-3xl mx-auto px-4 sm:px-6">

        <?php
        $faqs = [
            'Appointments' => [
                ['How do I book an appointment?', 'You can book an appointment online through our website by clicking "Book Appointment", by calling us on ' . ($settings['site_phone'] ?? 'our phone number') . ', or by visiting the registration desk in person.'],
                ['Can I walk in without an appointment?', 'Yes, we accept walk-in patients for outpatient consultations. However, booking in advance is recommended to reduce your waiting time.'],
                ['How early should I arrive for my appointment?', 'We recommend arriving at least 15 minutes before your scheduled appointment time to complete registration.'],
                ['Can I cancel or reschedule my appointment?', 'Yes. Please call us at least 24 hours in advance so we can offer the slot to another patient.'],
            ],
            'Services & Treatment' => [
                ['What services does the hospital offer?', 'We offer outpatient consultations, inpatient admission, emergency care, laboratory services, pharmacy, maternal and child health, imaging (X-ray and ultrasound), and surgical services.'],
                ['Does the hospital handle emergencies?', 'Yes. Our emergency unit is open 24 hours a day, 7 days a week. For life-threatening emergencies, come directly to the emergency entrance.'],
                ['Are specialist consultations available?', 'Yes. We have specialists in General Medicine, Pediatrics, Gynecology & Obstetrics, Surgery, Dental Care, and Ophthalmology.'],
                ['Do you have a pharmacy on-site?', 'Yes, our in-house pharmacy is stocked with essential medicines and is open during hospital working hours.'],
            ],
            'Payments & Insurance' => [
                ['What payment methods are accepted?', 'We accept cash, mobile money, and bank transfers. Insurance and government health scheme coverage is also accepted with prior authorisation.'],
                ['Can I get a receipt for my payment?', 'Yes. An itemised receipt is issued for every payment made at the billing desk.'],
                ['What if I cannot afford the full cost of treatment?', 'Please speak to our social welfare officer at the reception. We have provisions to assist patients who face financial hardship.'],
            ],
            'Visiting & Admission' => [
                ['What are the visiting hours for admitted patients?', 'General visiting hours are from 10:00 AM to 12:00 PM and 4:00 PM to 6:00 PM. ICU/special wards may have restricted access.'],
                ['What should I bring when being admitted?', 'Bring your national ID, any existing medical records, a list of your current medications, personal hygiene items, and comfortable clothing.'],
                ['Are family members allowed to stay with an admitted patient?', 'One carer per patient is allowed to stay overnight in most wards. The hospital provides basic amenities for carers.'],
                ['Can I request a specific doctor?', 'You can express a preference during booking and we will do our best to accommodate your request, subject to availability.'],
            ],
        ];
        ?>

        <div class="space-y-8" id="faq-accordion">
            <?php $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category => $questions): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div>
                <h2 class="text-lg font-extrabold text-gray-900 mb-4 flex items-center gap-2">
                    <span class="w-2 h-6 bg-blue-600 rounded-full"></span>
                    <?php echo e($category); ?>

                </h2>
                <div class="space-y-3">
                    <?php $__currentLoopData = $questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $qi => $qa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $id = 'faq_'.preg_replace('/\W+/','_',strtolower($category)).'_'.$qi; ?>
                    <div class="border border-gray-200 rounded-2xl overflow-hidden">
                        <button type="button"
                                onclick="toggleFaq('<?php echo e($id); ?>')"
                                class="w-full flex items-center justify-between gap-4 px-5 py-4 text-left bg-gray-50 hover:bg-blue-50 transition-colors">
                            <span class="font-semibold text-gray-800 text-sm sm:text-base"><?php echo e($qa[0]); ?></span>
                            <i class="fas fa-chevron-down text-gray-400 text-xs flex-shrink-0 transition-transform" id="<?php echo e($id); ?>_icon"></i>
                        </button>
                        <div id="<?php echo e($id); ?>" class="hidden px-5 py-4 text-gray-600 text-sm leading-relaxed bg-white">
                            <?php echo e($qa[1]); ?>

                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <div class="mt-12 bg-blue-50 rounded-3xl p-8 border border-blue-100 text-center">
            <div class="w-14 h-14 bg-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-question-circle text-white text-2xl"></i>
            </div>
            <h3 class="text-xl font-extrabold text-gray-900 mb-2">Still Have a Question?</h3>
            <p class="text-gray-500 mb-6">Our team is happy to help. Contact us and we will get back to you as soon as possible.</p>
            <div class="flex flex-wrap justify-center gap-3">
                <a href="tel:<?php echo e($settings['site_phone'] ?? ''); ?>" class="btn-primary text-white px-6 py-3 rounded-xl font-bold flex items-center gap-2">
                    <i class="fas fa-phone"></i> <?php echo e($settings['site_phone'] ?? 'Call Us'); ?>

                </a>
                <a href="<?php echo e(route('contact')); ?>" class="bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 px-6 py-3 rounded-xl font-bold flex items-center gap-2 transition">
                    <i class="fas fa-envelope"></i> Send a Message
                </a>
            </div>
        </div>

    </div>
</section>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function toggleFaq(id) {
    const content = document.getElementById(id);
    const icon    = document.getElementById(id + '_icon');
    const isOpen  = !content.classList.contains('hidden');
    // Close all
    document.querySelectorAll('[id^="faq_"]').forEach(function(el) {
        if (!el.id.endsWith('_icon')) {
            el.classList.add('hidden');
        }
    });
    document.querySelectorAll('[id$="_icon"]').forEach(function(el) {
        el.style.transform = '';
    });
    // Open clicked if it was closed
    if (!isOpen) {
        content.classList.remove('hidden');
        icon.style.transform = 'rotate(180deg)';
    }
}
</script>
<?php $__env->stopPush(); ?>






<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\IN-TECH\Desktop\hospital-site\resources\views/guide/faq.blade.php ENDPATH**/ ?>