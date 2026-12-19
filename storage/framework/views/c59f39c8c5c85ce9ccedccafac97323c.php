<?php $sep = $settings['site_title_separator'] ?? ' - '; ?>

<?php $__env->startSection('title', $article->getLocalTitle() . $sep . ($settings['site_name'] ?? 'Semere Primary Hospital')); ?>

<?php $__env->startSection('content'); ?>


<div style="background:linear-gradient(135deg,#1e3a8a 0%,#1d4ed8 50%,#2563eb 100%);position:relative;overflow:hidden;padding:2.5rem 1rem;">
    <div style="position:absolute;inset:0;pointer-events:none;">
        <div style="position:absolute;top:-60px;left:-60px;width:240px;height:240px;border-radius:50%;border:1.5px solid rgba(255,255,255,0.1);"></div>
        <div style="position:absolute;bottom:-80px;right:-80px;width:300px;height:300px;border-radius:50%;border:1.5px solid rgba(255,255,255,0.1);"></div>
        <div style="position:absolute;top:20%;right:-50px;width:180px;height:180px;border-radius:50%;border:1.5px solid rgba(255,255,255,0.08);"></div>
    </div>
    <div class="max-w-4xl mx-auto">
        
        <div class="flex items-center gap-2 text-blue-300 text-xs mb-3">
            <a href="<?php echo e(route('home')); ?>" class="hover:text-white transition">Home</a>
            <i class="fas fa-chevron-right text-[8px]"></i>
            <a href="<?php echo e(route('news')); ?>" class="hover:text-white transition">News & Events</a>
            <i class="fas fa-chevron-right text-[8px]"></i>
            <span class="text-white truncate max-w-xs"><?php echo e($article->getLocalTitle()); ?></span>
        </div>
        <div class="flex flex-wrap items-center gap-3 mb-3">
            <span class="<?php echo e($article->category_color); ?> text-xs font-bold px-3 py-1 rounded-full">
                <?php echo e($article->category_label); ?>

            </span>
            <?php if($article->event_date): ?>
            <span class="bg-white/20 text-white text-xs font-semibold px-3 py-1 rounded-full flex items-center gap-1.5">
                <i class="fas fa-calendar text-xs"></i>
                <?php echo e($article->event_date->format('F d, Y')); ?>

            </span>
            <?php endif; ?>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold mb-2 leading-tight"><?php echo e($article->getLocalTitle()); ?></h1>
        <div class="flex flex-wrap items-center gap-4 text-blue-200 text-xs">
            <span class="flex items-center gap-1.5"><i class="fas fa-user text-[10px]"></i><?php echo e($article->author ?? 'Semere Primary Hospital'); ?></span>
            <span class="flex items-center gap-1.5"><i class="fas fa-calendar text-[10px]"></i><?php echo e($article->published_at?->format('M d, Y')); ?></span>
            <span class="flex items-center gap-1.5"><i class="fas fa-eye text-[10px]"></i><?php echo e($article->views); ?> views</span>
        </div>
    </div>
</div>

<section class="py-10 sm:py-12 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">
        <div class="grid lg:grid-cols-3 gap-8">

            
            <div class="lg:col-span-2 space-y-6">

                
                <?php if($article->image): ?>
                <div class="rounded-2xl overflow-hidden shadow-sm">
                    <img src="<?php echo e($article->image); ?>" alt="<?php echo e($article->getLocalTitle()); ?>"
                         class="w-full h-64 sm:h-80 object-cover">
                </div>
                <?php endif; ?>

                
                <?php if($article->event_date || $article->event_location): ?>
                <div class="bg-blue-50 border border-blue-100 rounded-2xl p-5 flex flex-wrap gap-5">
                    <?php if($article->event_date): ?>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-calendar text-white text-sm"></i>
                        </div>
                        <div>
                            <div class="text-xs text-blue-500 font-semibold uppercase">Date</div>
                            <div class="font-bold text-blue-900 text-sm"><?php echo e($article->event_date->format('l, F d, Y')); ?></div>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php if($article->event_location): ?>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-map-marker-alt text-white text-sm"></i>
                        </div>
                        <div>
                            <div class="text-xs text-blue-500 font-semibold uppercase">Location</div>
                            <div class="font-bold text-blue-900 text-sm"><?php echo e($article->event_location); ?></div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                
                <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-100 shadow-sm">
                    <?php if($article->getLocalExcerpt()): ?>
                    <p class="text-gray-600 text-base font-medium leading-relaxed mb-5 pb-5 border-b border-gray-100">
                        <?php echo e($article->getLocalExcerpt()); ?>

                    </p>
                    <?php endif; ?>
                    <?php if($article->getLocalBody()): ?>
                    <div class="prose prose-sm sm:prose max-w-none text-gray-700 leading-relaxed">
                        <?php echo nl2br(e($article->getLocalBody())); ?>

                    </div>
                    <?php else: ?>
                    <p class="text-gray-500 text-sm italic">Full article content coming soon.</p>
                    <?php endif; ?>
                </div>

                
                <div class="flex flex-wrap justify-between items-center gap-3">
                    <a href="<?php echo e(route('news')); ?>" class="btn btn-ghost btn-sm">
                        <i class="fas fa-arrow-left"></i> Back to News
                    </a>
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-slate-400 font-semibold">Share:</span>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e(urlencode(request()->url())); ?>"
                           target="_blank" class="w-8 h-8 bg-blue-600 hover:bg-blue-700 text-white rounded-lg flex items-center justify-center transition">
                            <i class="fab fa-facebook-f text-xs"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url=<?php echo e(urlencode(request()->url())); ?>&text=<?php echo e(urlencode($article->getLocalTitle())); ?>"
                           target="_blank" class="w-8 h-8 bg-sky-500 hover:bg-sky-600 text-white rounded-lg flex items-center justify-center transition">
                            <i class="fab fa-twitter text-xs"></i>
                        </a>
                        <a href="https://wa.me/?text=<?php echo e(urlencode($article->getLocalTitle() . ' ' . request()->url())); ?>"
                           target="_blank" class="w-8 h-8 bg-green-500 hover:bg-green-600 text-white rounded-lg flex items-center justify-center transition">
                            <i class="fab fa-whatsapp text-xs"></i>
                        </a>
                    </div>
                </div>
            </div>

            
            <div class="space-y-5">

                
                <div class="bg-gradient-to-br from-blue-600 to-blue-800 rounded-2xl p-6 text-white text-center">
                    <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-calendar-check text-xl"></i>
                    </div>
                    <h3 class="font-bold mb-2">Book an Appointment</h3>
                    <p class="text-blue-100 text-xs mb-4">Consult with our experienced doctors today.</p>
                    <a href="<?php echo e(route('appointment')); ?>" class="bg-white text-blue-700 hover:bg-blue-50 px-5 py-2.5 rounded-xl font-bold text-sm block transition">
                        Book Now
                    </a>
                </div>

                
                <?php if($related->count()): ?>
                <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
                    <h3 class="font-bold text-slate-800 text-sm mb-4">Related Articles</h3>
                    <div class="space-y-4">
                        <?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('news.show', $rel->slug)); ?>"
                           class="flex gap-3 group hover:bg-slate-50 rounded-xl p-2 transition -m-2">
                            <?php if($rel->image): ?>
                            <img src="<?php echo e($rel->image); ?>" alt="<?php echo e($rel->getLocalTitle()); ?>"
                                 class="w-14 h-14 rounded-xl object-cover flex-shrink-0">
                            <?php else: ?>
                            <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-newspaper text-blue-300 text-lg"></i>
                            </div>
                            <?php endif; ?>
                            <div class="flex-1 min-w-0">
                                <span class="<?php echo e($rel->category_color); ?> text-[10px] font-bold px-1.5 py-0.5 rounded-full"><?php echo e($rel->category_label); ?></span>
                                <p class="text-sm font-semibold text-slate-800 mt-1 group-hover:text-blue-600 transition line-clamp-2">
                                    <?php echo e($rel->getLocalTitle()); ?>

                                </p>
                                <p class="text-xs text-slate-400 mt-0.5"><?php echo e($rel->published_at?->format('M d, Y')); ?></p>
                            </div>
                        </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\IN-TECH\Desktop\hospital-site\resources\views/news/show.blade.php ENDPATH**/ ?>