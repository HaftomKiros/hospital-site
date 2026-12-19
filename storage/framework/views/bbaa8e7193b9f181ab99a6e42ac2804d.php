<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'label'    => '',
    'title'    => '',
    'subtitle' => '',
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'label'    => '',
    'title'    => '',
    'subtitle' => '',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="relative overflow-hidden text-white text-center"
     style="background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 50%, #2563eb 100%);
            padding: clamp(2.5rem,6vw,4rem) 1rem;">

    
    <div style="position:absolute;inset:0;pointer-events:none;overflow:hidden;">
        <?php $__currentLoopData = [
            ['-60px','-60px','240px'],
            ['auto','-80px','300px'],
            ['40%','-40px','180px'],
            ['-40px','auto','200px'],
            ['auto','auto','260px'],
            ['30%','auto','150px'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$left,$top,$size]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div style="
            position:absolute;
            <?php echo e($top !== 'auto' ? 'top:'.$top.';' : 'bottom:'.($left === 'auto' ? '-60px' : '-40px').';'); ?>

            <?php echo e($left !== 'auto' ? 'left:'.$left.';' : 'right:-80px;'); ?>

            width:<?php echo e($size); ?>;height:<?php echo e($size); ?>;
            border-radius:50%;
            border:1.5px solid rgba(255,255,255,0.12);
            background:transparent;"></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        
        <div style="position:absolute;top:-30px;left:-30px;width:160px;height:160px;border-radius:50%;border:1.5px solid rgba(255,255,255,0.08);"></div>
        <div style="position:absolute;bottom:-20px;right:15%;width:120px;height:120px;border-radius:50%;border:1.5px solid rgba(255,255,255,0.1);"></div>
        <div style="position:absolute;top:20%;right:-50px;width:200px;height:200px;border-radius:50%;border:1.5px solid rgba(255,255,255,0.07);"></div>
        <div style="position:absolute;bottom:10%;left:20%;width:100px;height:100px;border-radius:50%;border:1.5px solid rgba(255,255,255,0.09);"></div>
    </div>

    
    <div style="position:relative;z-index:1;">
        <?php if($label): ?>
        <div style="display:inline-block;
                    background:rgba(255,255,255,0.15);
                    border:1px solid rgba(255,255,255,0.25);
                    color:#fff;
                    font-size:.7rem;font-weight:700;
                    letter-spacing:.12em;text-transform:uppercase;
                    padding:.45rem 1.1rem;border-radius:50px;
                    margin-bottom:1rem;">
            <?php echo e($label); ?>

        </div>
        <?php endif; ?>

        <h1 style="font-size:clamp(1.6rem,4vw,2.4rem);font-weight:900;
                   color:#fff;line-height:1.2;
                   margin:0 auto .75rem;max-width:700px;">
            <?php echo e($title); ?>

        </h1>

        <?php if($subtitle): ?>
        <p style="font-size:clamp(.85rem,2vw,1rem);color:rgba(191,219,254,0.9);
                  max-width:560px;margin:0 auto;line-height:1.6;">
            <?php echo e($subtitle); ?>

        </p>
        <?php endif; ?>

        <?php echo e($slot); ?>

    </div>
</div>
<?php /**PATH C:\Users\IN-TECH\Desktop\hospital-site\resources\views/components/page-banner.blade.php ENDPATH**/ ?>