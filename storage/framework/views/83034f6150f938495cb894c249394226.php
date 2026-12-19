
<?php $sep = $settings['site_title_separator'] ?? ' - '; ?>
<?php $__env->startSection('title', __('site.page_services') . $sep . ($settings['site_name'] ?? 'Semere Primary Hospital')); ?>

<?php $__env->startSection('content'); ?>

<?php if (isset($component)) { $__componentOriginalb00c7f6baf7ea834a0251f4153d10b8b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb00c7f6baf7ea834a0251f4153d10b8b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-banner','data' => ['label' => 'Our Services','title' => ''.e(__('site.page_services')).'','subtitle' => 'Comprehensive healthcare services tailored to your needs']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-banner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Our Services','title' => ''.e(__('site.page_services')).'','subtitle' => 'Comprehensive healthcare services tailored to your needs']); ?>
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


<section class="bg-white border-b border-gray-100 sticky top-0 z-40 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4">

        
        <div class="relative mb-4">
            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
            <input type="text"
                   id="svcSearch"
                   placeholder="Search services..."
                   oninput="filterServices()"
                   class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-2xl text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition bg-gray-50">
        </div>

        
        <div class="flex flex-wrap gap-2" id="deptTabs">
            <button onclick="filterDept('all')" id="tab-all"
                    class="dept-tab active-tab px-4 py-2 rounded-full text-sm font-semibold transition-all border border-blue-600 bg-blue-600 text-white">
                All
                <span class="ml-1 text-xs opacity-80">(<?php echo e($services->count()); ?>)</span>
            </button>

            <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $deptCount = $services->where('department_id', $dept->id)->count(); ?>
            <?php if($deptCount > 0): ?>
            <button onclick="filterDept(<?php echo e($dept->id); ?>)" id="tab-<?php echo e($dept->id); ?>"
                    class="dept-tab px-4 py-2 rounded-full text-sm font-semibold transition-all border border-gray-200 bg-white text-gray-600 hover:border-blue-400 hover:text-blue-600">
                <?php echo e($dept->getLocalTitle()); ?>

                <span class="ml-1 text-xs opacity-60">(<?php echo e($deptCount); ?>)</span>
            </button>
            <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php if($services->whereNull('department_id')->count() > 0): ?>
            <button onclick="filterDept('general')" id="tab-general"
                    class="dept-tab px-4 py-2 rounded-full text-sm font-semibold transition-all border border-gray-200 bg-white text-gray-600 hover:border-blue-400 hover:text-blue-600">
                General
                <span class="ml-1 text-xs opacity-60">(<?php echo e($services->whereNull('department_id')->count()); ?>)</span>
            </button>
            <?php endif; ?>
        </div>
    </div>
</section>


<section class="py-10 sm:py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

        
        <div id="noResults" style="display:none;" class="text-center py-20">
            <i class="fas fa-search text-4xl text-gray-200 mb-4"></i>
            <p class="text-gray-400 font-medium">No services match your search.</p>
            <button onclick="document.getElementById('svcSearch').value=''; filterServices();"
                    class="mt-4 text-blue-500 text-sm hover:underline">Clear search</button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5" id="svcGrid">
            <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="svc-card bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-lg transition-all group flex flex-col overflow-hidden"
                 data-dept="<?php echo e($service->department_id ?? 'general'); ?>"
                 data-search="<?php echo e(strtolower($service->getLocalTitle() . ' ' . $service->getLocalDescription() . ' ' . ($service->department?->getLocalTitle() ?? ''))); ?>">

                
                <div class="h-1 bg-gradient-to-r from-blue-600 to-blue-400 w-0 group-hover:w-full transition-all duration-500"></div>

                <div class="p-6 flex-1 flex flex-col">
                    
                    <?php if($service->department): ?>
                    <div class="mb-3">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-blue-50 text-blue-600 text-xs font-semibold">
                            <i class="fas fa-hospital-alt text-[9px]"></i>
                            <?php echo e($service->department->getLocalTitle()); ?>

                        </span>
                    </div>
                    <?php endif; ?>

                    
                    <div class="mb-4">
                        <div class="w-14 h-14 bg-blue-50 group-hover:bg-blue-100 rounded-2xl flex items-center justify-center transition-colors">
                            <?php if(str_starts_with($service->icon ?? '', 'fa')): ?>
                                <i class="<?php echo e($service->icon); ?> text-blue-600 text-2xl"></i>
                            <?php else: ?>
                                <span class="text-3xl"><?php echo e($service->icon ?? '🏥'); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    
                    <h3 class="text-base font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors leading-snug">
                        <?php echo e($service->getLocalTitle()); ?>

                    </h3>

                    
                    <p class="text-gray-500 text-sm leading-relaxed flex-1 line-clamp-3 mb-5">
                        <?php echo e($service->getLocalDescription()); ?>

                    </p>

                    
                    <div class="flex gap-2 mt-auto pt-4 border-t border-gray-100">
                        <a href="<?php echo e(route('appointment')); ?>?service=<?php echo e(urlencode($service->getLocalTitle())); ?>"
                           class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-2.5 rounded-xl flex items-center justify-center gap-1.5 transition-all shadow-sm hover:shadow-md">
                            <i class="fas fa-calendar-check text-[10px]"></i> Book Now
                        </a>
                        <button type="button"
                                onclick="openSvcModal(<?php echo e($service->id); ?>)"
                                class="px-3 py-2.5 bg-gray-100 hover:bg-blue-600 text-gray-500 hover:text-white text-xs font-bold rounded-xl flex items-center gap-1.5 transition-all">
                            <i class="fas fa-info-circle text-xs"></i>
                            <span class="hidden sm:inline">Details</span>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>


<div id="svcModalBg"
     onclick="closeSvcModal()"
     style="display:none; position:fixed; inset:0; z-index:9998;
            background:rgba(10,20,60,0.78);
            backdrop-filter:blur(8px); -webkit-backdrop-filter:blur(8px);">
</div>


<div id="svcModalCard"
     style="display:none; position:fixed; top:50%; left:50%; z-index:9999;
            transform:translate(-50%,-50%) scale(.88); opacity:0;
            transition:transform .28s cubic-bezier(.34,1.4,.64,1), opacity .22s ease;
            width:min(400px,calc(100vw - 32px)); background:#fff;
            border-radius:28px; box-shadow:0 32px 80px rgba(0,0,0,.35);
            overflow:hidden; text-align:center;">

    
    <button onclick="closeSvcModal()"
            style="position:absolute; top:14px; right:14px; z-index:1;
                   width:34px; height:34px; border-radius:12px;
                   background:rgba(0,0,0,.07); border:none; cursor:pointer;
                   display:flex; align-items:center; justify-content:center; color:#6b7280;">
        <i class="fas fa-times" style="font-size:13px;"></i>
    </button>

    <div style="padding:32px 28px 0;">
        
        <div id="svcMDept" style="margin-bottom:12px; min-height:24px;"></div>

        
        <div id="svcMIcon"
             style="width:72px; height:72px; border-radius:50%;
                    border:2px solid #bfdbfe; background:#eff6ff;
                    display:flex; align-items:center; justify-content:center;
                    margin:0 auto 20px;">
            <i class="fas fa-stethoscope" style="font-size:28px; color:#2563eb;"></i>
        </div>

        
        <h2 id="svcMTitle"
            style="font-size:1.2rem; font-weight:800; color:#111827;
                   line-height:1.3; margin:0 0 10px;">
            Service Name
        </h2>

        
        <p id="svcMDesc"
           style="font-size:.875rem; color:#6b7280; line-height:1.7;
                  margin:0 0 20px;">
            Service description here.
        </p>

        
        <div style="display:flex; flex-wrap:wrap; gap:8px; justify-content:center; margin-bottom:24px;">
            <span style="display:inline-flex; align-items:center; gap:5px;
                         background:#eff6ff; color:#1d4ed8; font-size:.72rem;
                         font-weight:600; padding:7px 14px; border-radius:50px;">
                <i class="fas fa-clock" style="font-size:10px;"></i> Mon–Sat, 8am–8pm
            </span>
            <span style="display:inline-flex; align-items:center; gap:5px;
                         background:#f0fdf4; color:#15803d; font-size:.72rem;
                         font-weight:600; padding:7px 14px; border-radius:50px;">
                <i class="fas fa-ambulance" style="font-size:10px;"></i> Emergency: 24/7
            </span>
            <span style="display:inline-flex; align-items:center; gap:5px;
                         background:#faf5ff; color:#7c3aed; font-size:.72rem;
                         font-weight:600; padding:7px 14px; border-radius:50px;">
                <i class="fas fa-user-md" style="font-size:10px;"></i> Expert Specialists
            </span>
        </div>
    </div>

    <div style="height:1px; background:#f3f4f6; margin:0 24px 20px;"></div>

    
    <div style="padding:0 24px 24px; display:flex; flex-direction:column; gap:10px;">
        <a id="svcMBookBtn" href="<?php echo e(route('appointment')); ?>"
           style="display:block; width:100%; background:#2563eb; color:#fff;
                  font-weight:700; font-size:.9rem; padding:14px;
                  border-radius:16px; text-decoration:none;
                  box-shadow:0 4px 16px rgba(37,99,235,.35); transition:background .18s;">
            <i class="fas fa-calendar-check" style="margin-right:8px;"></i> Book Appointment
        </a>
        <button onclick="closeSvcModal()"
                style="background:none; border:none; color:#9ca3af;
                       font-size:.85rem; font-weight:500;
                       padding:8px; cursor:pointer; transition:color .15s;">
            Cancel
        </button>
    </div>
</div>


<section class="py-12 bg-gradient-to-br from-blue-900 to-blue-700 text-white text-center px-4">
    <div class="max-w-2xl mx-auto">
        <h2 class="text-2xl font-extrabold mb-3"><?php echo e(__('site.need_help')); ?></h2>
        <p class="text-blue-200 text-sm mb-6"><?php echo e(__('site.need_help_sub')); ?></p>
        <a href="<?php echo e(route('appointment')); ?>"
           class="bg-white text-blue-700 hover:bg-blue-50 px-8 py-3.5 rounded-xl font-bold text-sm inline-flex items-center gap-3 transition shadow-sm hover:shadow-md">
            <i class="fas fa-calendar-check"></i> <?php echo e(__('site.book_appointment_btn')); ?>

        </a>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// ── Service data ──────────────────────────────────────────
var SVC = {};
<?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
SVC[<?php echo e($service->id); ?>] = {
    title: <?php echo json_encode($service->getLocalTitle() ?? ''); ?>,
    desc:  <?php echo json_encode($service->getLocalDescription() ?? ''); ?>,
    icon:  <?php echo json_encode($service->icon ?? ''); ?>,
    dept:  <?php echo json_encode($service->department?->getLocalTitle() ?? ''); ?>,
    book:  <?php echo json_encode(route('appointment').'?service='.rawurlencode($service->getLocalTitle() ?? '')); ?>

};
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

// ── Department filter ─────────────────────────────────────
var activeDept = 'all';

function filterDept(id) {
    activeDept = id;
    // Update tab styles
    document.querySelectorAll('.dept-tab').forEach(function(btn) {
        btn.classList.remove('bg-blue-600','text-white','border-blue-600');
        btn.classList.add('bg-white','text-gray-600','border-gray-200');
    });
    var activeBtn = document.getElementById('tab-' + id);
    if (activeBtn) {
        activeBtn.classList.remove('bg-white','text-gray-600','border-gray-200');
        activeBtn.classList.add('bg-blue-600','text-white','border-blue-600');
    }
    applyFilters();
}

function filterServices() {
    applyFilters();
}

function applyFilters() {
    var query  = document.getElementById('svcSearch').value.toLowerCase().trim();
    var cards  = document.querySelectorAll('.svc-card');
    var shown  = 0;

    cards.forEach(function(card) {
        var dept   = card.getAttribute('data-dept');
        var search = card.getAttribute('data-search');

        var deptMatch = (activeDept === 'all') ||
                        (activeDept === 'general' && dept === 'general') ||
                        (String(activeDept) === String(dept));

        var searchMatch = (query === '') || search.includes(query);

        if (deptMatch && searchMatch) {
            card.style.display = '';
            shown++;
        } else {
            card.style.display = 'none';
        }
    });

    document.getElementById('noResults').style.display = shown === 0 ? 'block' : 'none';
}

// ── Modal open/close ──────────────────────────────────────
function openSvcModal(id) {
    var s = SVC[id];
    if (!s) return;

    // Department badge
    var deptEl = document.getElementById('svcMDept');
    if (s.dept) {
        deptEl.innerHTML = '<span style="display:inline-flex;align-items:center;gap:5px;' +
            'background:#eff6ff;color:#2563eb;font-size:.72rem;font-weight:700;' +
            'padding:5px 12px;border-radius:50px;">' +
            '<i class="fas fa-hospital-alt" style="font-size:9px;"></i>' + s.dept + '</span>';
    } else {
        deptEl.innerHTML = '';
    }

    // Icon
    var iconEl = document.getElementById('svcMIcon');
    if (s.icon && s.icon.substring(0, 2) === 'fa') {
        iconEl.innerHTML = '<i class="' + s.icon + '" style="font-size:28px;color:#2563eb;"></i>';
    } else {
        iconEl.innerHTML = '<span style="font-size:32px;line-height:1;">' + (s.icon || '🏥') + '</span>';
    }

    document.getElementById('svcMTitle').textContent = s.title;
    document.getElementById('svcMDesc').textContent  = s.desc;
    document.getElementById('svcMBookBtn').href      = s.book;

    var bg   = document.getElementById('svcModalBg');
    var card = document.getElementById('svcModalCard');
    bg.style.display   = 'block';
    card.style.display = 'block';
    document.body.style.overflow = 'hidden';

    requestAnimationFrame(function() {
        requestAnimationFrame(function() {
            card.style.transform = 'translate(-50%,-50%) scale(1)';
            card.style.opacity   = '1';
        });
    });
}

function closeSvcModal() {
    var bg   = document.getElementById('svcModalBg');
    var card = document.getElementById('svcModalCard');
    card.style.transform = 'translate(-50%,-50%) scale(.88)';
    card.style.opacity   = '0';
    setTimeout(function() {
        bg.style.display   = 'none';
        card.style.display = 'none';
        document.body.style.overflow = '';
    }, 240);
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeSvcModal();
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\IN-TECH\Desktop\hospital-site\resources\views/services.blade.php ENDPATH**/ ?>