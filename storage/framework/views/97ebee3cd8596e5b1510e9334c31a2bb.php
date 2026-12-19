
<?php
    $sep  = $settings['site_title_separator'] ?? ' - ';
    $lat  = $settings['site_lat']      ?? '12.7920';
    $lng  = $settings['site_lng']      ?? '39.5580';
    $zoom = $settings['site_map_zoom'] ?? '16';
    $name = $settings['site_name']     ?? 'Semere Primary Hospital';
    $addr = $settings['site_address']  ?? 'Alamata, Ethiopia';
?>

<?php $__env->startSection('title', __('site.page_contact') . $sep . $name); ?>

<?php $__env->startPush('styles'); ?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #hospitalMap { height: 100%; width: 100%; min-height: 420px; border-radius: 0; }
    .leaflet-popup-content-wrapper {
        border-radius: 16px !important;
        box-shadow: 0 8px 32px rgba(0,0,0,.18) !important;
        padding: 0 !important;
        overflow: hidden;
    }
    .leaflet-popup-content { margin: 0 !important; width: auto !important; }
    .leaflet-popup-tip-container { margin-top: -1px; }
    .map-popup { padding: 16px 20px; min-width: 220px; }
    .map-popup h4 { font-size: .9rem; font-weight: 800; color: #111827; margin: 0 0 4px; }
    .map-popup p  { font-size: .78rem; color: #6b7280; margin: 0 0 10px; }
    .map-popup a  {
        display: inline-flex; align-items: center; gap: 6px;
        background: #2563eb; color: #fff; font-size: .75rem; font-weight: 700;
        padding: 7px 14px; border-radius: 10px; text-decoration: none;
    }
    .map-popup a:hover { background: #1d4ed8; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<?php if (isset($component)) { $__componentOriginalb00c7f6baf7ea834a0251f4153d10b8b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb00c7f6baf7ea834a0251f4153d10b8b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-banner','data' => ['label' => 'Contact Us','title' => ''.e(__('site.page_contact')).'','subtitle' => ''.e(__('site.page_contact_sub')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-banner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Contact Us','title' => ''.e(__('site.page_contact')).'','subtitle' => ''.e(__('site.page_contact_sub')).'']); ?>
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


<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid lg:grid-cols-3 gap-6 sm:gap-8">

            
            <div class="space-y-4">
                <?php $__currentLoopData = [
                    ['fas fa-map-marker-alt','bg-blue-100','text-blue-600',  __('site.our_location'),   $addr],
                    ['fas fa-phone',         'bg-green-100','text-green-600', __('site.phone'),          $settings['site_phone'] ?? ''],
                    ['fas fa-envelope',      'bg-red-100',  'text-red-600',   __('site.email'),          $settings['site_email'] ?? ''],
                    ['fas fa-clock',         'bg-amber-100','text-amber-600', __('site.working_hours'),  $settings['site_hours'] ?? ''],
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon,$bg,$tc,$label,$val]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm flex gap-4 items-start
                            hover:shadow-md transition-shadow">
                    <div class="w-11 h-11 <?php echo e($bg); ?> <?php echo e($tc); ?> rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="<?php echo e($icon); ?>"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-sm mb-0.5"><?php echo e($label); ?></h3>
                        <p class="text-gray-500 text-xs leading-relaxed"><?php echo e($val); ?></p>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                
                <?php if(!empty($settings['social_facebook']) || !empty($settings['social_twitter']) || !empty($settings['social_instagram'])): ?>
                <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
                    <h3 class="font-bold text-gray-900 text-sm mb-3">Follow Us</h3>
                    <div class="flex gap-3">
                        <?php if(!empty($settings['social_facebook'])): ?>
                        <a href="<?php echo e($settings['social_facebook']); ?>" target="_blank"
                           class="w-9 h-9 bg-blue-600 text-white rounded-xl flex items-center justify-center hover:bg-blue-700 transition">
                            <i class="fab fa-facebook-f text-sm"></i>
                        </a>
                        <?php endif; ?>
                        <?php if(!empty($settings['social_twitter'])): ?>
                        <a href="<?php echo e($settings['social_twitter']); ?>" target="_blank"
                           class="w-9 h-9 bg-sky-500 text-white rounded-xl flex items-center justify-center hover:bg-sky-600 transition">
                            <i class="fab fa-twitter text-sm"></i>
                        </a>
                        <?php endif; ?>
                        <?php if(!empty($settings['social_instagram'])): ?>
                        <a href="<?php echo e($settings['social_instagram']); ?>" target="_blank"
                           class="w-9 h-9 bg-pink-500 text-white rounded-xl flex items-center justify-center hover:bg-pink-600 transition">
                            <i class="fab fa-instagram text-sm"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            
            <div class="lg:col-span-2">
                <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-gray-100">
                    <h2 class="text-xl font-bold text-gray-900 mb-6"><?php echo e(__('site.send_message')); ?></h2>

                    <?php if(session('success')): ?>
                    <div class="bg-green-50 border border-green-200 text-green-800 p-4 rounded-xl mb-5 flex items-center gap-3 text-sm">
                        <i class="fas fa-check-circle text-green-500 text-lg"></i>
                        <?php echo e(session('success')); ?>

                    </div>
                    <?php endif; ?>

                    <form action="<?php echo e(route('contact.store')); ?>" method="POST" class="space-y-4">
                        <?php echo csrf_field(); ?>
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    <?php echo e(__('site.full_name')); ?> <span class="text-red-400">*</span>
                                </label>
                                <input type="text" name="name" required value="<?php echo e(old('name')); ?>"
                                       placeholder="<?php echo e(__('site.full_name')); ?>"
                                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm
                                              focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition
                                              <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    <?php echo e(__('site.email_address')); ?> <span class="text-red-400">*</span>
                                </label>
                                <input type="email" name="email" required value="<?php echo e(old('email')); ?>"
                                       placeholder="your@email.com"
                                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm
                                              focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition
                                              <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5"><?php echo e(__('site.phone_number')); ?></label>
                                <input type="tel" name="phone" value="<?php echo e(old('phone')); ?>"
                                       placeholder="+251 911 000 000"
                                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm
                                              focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5"><?php echo e(__('site.subject')); ?></label>
                                <input type="text" name="subject" value="<?php echo e(old('subject')); ?>"
                                       placeholder="How can we help?"
                                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm
                                              focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                <?php echo e(__('site.message')); ?> <span class="text-red-400">*</span>
                            </label>
                            <textarea name="message" rows="5" required
                                      placeholder="Write your message here..."
                                      class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm
                                             focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition resize-none
                                             <?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old('message')); ?></textarea>
                            <?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <button type="submit"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3.5 rounded-xl
                                       font-bold text-sm flex items-center justify-center gap-2
                                       transition shadow-sm hover:shadow-md">
                            <i class="fas fa-paper-plane"></i> <?php echo e(__('site.send_btn')); ?>

                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>


<section class="bg-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

        
        <div class="text-center mb-8">
            <span class="inline-flex items-center gap-2 bg-blue-50 text-blue-600 text-xs font-bold
                         uppercase tracking-widest px-4 py-1.5 rounded-full mb-3">
                <i class="fas fa-map-marker-alt text-xs"></i> Find Us
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900">Our Location</h2>
            <p class="text-gray-500 text-sm mt-2"><?php echo e($addr); ?></p>
        </div>

        
        <div class="rounded-3xl overflow-hidden shadow-xl border border-gray-100"
             style="height:480px; position:relative;">

            
            <div id="hospitalMap"></div>

            
            <div style="position:absolute; bottom:24px; left:24px; z-index:1000;
                        background:#fff; border-radius:20px;
                        box-shadow:0 8px 32px rgba(0,0,0,.18);
                        padding:18px 22px; min-width:220px; max-width:280px;">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-hospital text-white text-sm"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-900 text-sm leading-tight"><?php echo e($name); ?></p>
                        <p class="text-xs text-gray-400"><?php echo e($addr); ?></p>
                    </div>
                </div>
                <div class="flex items-center gap-1.5 text-xs text-green-600 font-semibold mb-3">
                    <span class="w-2 h-2 bg-green-500 rounded-full inline-block"></span>
                    Open Now · Emergency 24/7
                </div>
                <a href="https://www.google.com/maps/dir/?api=1&destination=<?php echo e($lat); ?>,<?php echo e($lng); ?>"
                   target="_blank"
                   class="flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700
                          text-white text-xs font-bold py-2.5 rounded-xl transition w-full">
                    <i class="fas fa-directions"></i> Get Directions
                </a>
            </div>

        </div>

    </div>
</section>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function() {
    var lat  = <?php echo e((float)$lat); ?>;
    var lng  = <?php echo e((float)$lng); ?>;
    var zoom = <?php echo e((int)$zoom); ?>;
    var name = <?php echo json_encode($name); ?>;
    var addr = <?php echo json_encode($addr); ?>;

    // Init map
    var map = L.map('hospitalMap', {
        center: [lat, lng],
        zoom:   zoom,
        zoomControl: false,
        scrollWheelZoom: false,
    });

    // Zoom control top-right
    L.control.zoom({ position: 'topright' }).addTo(map);

    // Tile layer — OpenStreetMap (free, no key)
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
        maxZoom: 19,
    }).addTo(map);

    // Custom blue marker
    var markerHtml = '<div style="'
        + 'width:42px;height:42px;border-radius:50% 50% 50% 0;'
        + 'background:linear-gradient(135deg,#1d4ed8,#2563eb);'
        + 'transform:rotate(-45deg);'
        + 'box-shadow:0 4px 16px rgba(29,78,216,.5);'
        + 'display:flex;align-items:center;justify-content:center;'
        + '">'
        + '<i class="fas fa-hospital" style="transform:rotate(45deg);color:#fff;font-size:16px;"></i>'
        + '</div>';

    var icon = L.divIcon({
        html: markerHtml,
        className: '',
        iconSize:   [42, 42],
        iconAnchor: [21, 42],
        popupAnchor:[0, -48],
    });

    // Marker + popup
    var popup = '<div class="map-popup">'
        + '<h4>' + name + '</h4>'
        + '<p>' + addr + '</p>'
        + '<a href="https://www.google.com/maps/dir/?api=1&destination=' + lat + ',' + lng + '" target="_blank">'
        + '<i class="fas fa-directions"></i> Get Directions</a>'
        + '</div>';

    L.marker([lat, lng], { icon: icon })
        .addTo(map)
        .bindPopup(popup, { maxWidth: 280 })
        .openPopup();

    // Pulse circle around hospital
    L.circle([lat, lng], {
        color:       '#2563eb',
        fillColor:   '#3b82f6',
        fillOpacity: 0.08,
        weight:      1.5,
        radius:      150,
    }).addTo(map);

})();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\IN-TECH\Desktop\hospital-site\resources\views/contact.blade.php ENDPATH**/ ?>