<?php $sep = $settings['site_title_separator'] ?? ' - '; ?>

<?php $__env->startSection('title', 'News & Events' . $sep . ($settings['site_name'] ?? 'Semere Primary Hospital')); ?>

<?php $__env->startSection('content'); ?>


<?php if (isset($component)) { $__componentOriginalb00c7f6baf7ea834a0251f4153d10b8b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb00c7f6baf7ea834a0251f4153d10b8b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-banner','data' => ['label' => 'Stay Informed','title' => 'News &amp; Events','subtitle' => 'Latest news, upcoming events and health tips from '.e($settings['site_name'] ?? 'Semere Primary Hospital').'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-banner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Stay Informed','title' => 'News &amp; Events','subtitle' => 'Latest news, upcoming events and health tips from '.e($settings['site_name'] ?? 'Semere Primary Hospital').'']); ?>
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

<section class="py-10 sm:py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

        
        <div class="flex flex-wrap gap-2 mb-8">
            <a href="<?php echo e(route('news')); ?>"
               class="px-4 py-2 rounded-xl text-sm font-semibold transition
                      <?php echo e(!isset($activeCategory) ? 'bg-blue-600 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-blue-50 border border-slate-200'); ?>">
                All
            </a>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $catKey => $catLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('news.category', $catKey)); ?>"
               class="px-4 py-2 rounded-xl text-sm font-semibold transition
                      <?php echo e((isset($activeCategory) && $activeCategory === $catKey) ? 'bg-blue-600 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-blue-50 border border-slate-200'); ?>">
                <?php echo e($catLabel); ?>

            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <?php if($articles->count()): ?>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php $__currentLoopData = $articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('news.show', $article->slug)); ?>"
               class="bg-white rounded-2xl overflow-hidden card-hover border border-gray-100 group flex flex-col">

                
                <div class="relative h-48 overflow-hidden bg-gradient-to-br from-blue-100 to-blue-200">
                    <?php if($article->image): ?>
                    <img src="<?php echo e($article->image); ?>" alt="<?php echo e($article->getLocalTitle()); ?>"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <?php else: ?>
                    <div class="w-full h-full flex items-center justify-center">
                        <i class="fas fa-newspaper text-blue-300 text-5xl"></i>
                    </div>
                    <?php endif; ?>

                    
                    <span class="absolute top-3 left-3 <?php echo e($article->category_color); ?> text-xs font-bold px-3 py-1 rounded-full">
                        <?php echo e($article->category_label); ?>

                    </span>

                    
                    <?php if($article->event_date): ?>
                    <div class="absolute top-3 right-3 bg-white rounded-xl px-3 py-1.5 text-center shadow-sm">
                        <div class="text-blue-600 font-black text-sm leading-tight"><?php echo e($article->event_date->format('d')); ?></div>
                        <div class="text-slate-500 text-[10px] font-semibold uppercase"><?php echo e($article->event_date->format('M')); ?></div>
                    </div>
                    <?php endif; ?>
                </div>

                
                <div class="p-5 flex-1 flex flex-col">
                    <div class="flex items-center gap-2 text-xs text-slate-400 mb-2">
                        <i class="fas fa-user text-[10px]"></i>
                        <span><?php echo e($article->author ?? 'Semere Primary Hospital'); ?></span>
                        <span>·</span>
                        <span><?php echo e($article->published_at ? $article->published_at->format('M d, Y') : ''); ?></span>
                    </div>
                    <h3 class="font-bold text-gray-900 text-sm sm:text-base mb-2 group-hover:text-primary-600 transition-colors line-clamp-2">
                        <?php echo e($article->getLocalTitle()); ?>

                    </h3>
                    <p class="text-gray-500 text-xs sm:text-sm leading-relaxed line-clamp-3 flex-1">
                        <?php echo e($article->getLocalExcerpt()); ?>

                    </p>

                    <?php if($article->event_location): ?>
                    <div class="flex items-center gap-1.5 text-xs text-slate-400 mt-3">
                        <i class="fas fa-map-marker-alt text-primary-400 text-[10px]"></i>
                        <span><?php echo e($article->event_location); ?></span>
                    </div>
                    <?php endif; ?>

                    <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-100">
                        <span class="text-xs text-blue-600 font-semibold flex items-center gap-1">
                            Read more <i class="fas fa-arrow-right text-[10px]"></i>
                        </span>
                        <span class="text-xs text-slate-400 flex items-center gap-1">
                            <i class="fas fa-eye text-[10px]"></i> <?php echo e($article->views); ?>

                        </span>
                    </div>
                </div>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <?php if($articles->hasPages()): ?>
        <div class="mt-8"><?php echo e($articles->links()); ?></div>
        <?php endif; ?>

        <?php else: ?>
        <div class="text-center py-16 bg-white rounded-2xl border border-gray-100">
            <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-newspaper text-blue-300 text-2xl"></i>
            </div>
            <h3 class="font-bold text-gray-700 mb-2">No articles found</h3>
            <p class="text-gray-400 text-sm">Check back soon for the latest news and events.</p>
        </div>
        <?php endif; ?>

    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\IN-TECH\Desktop\hospital-site\resources\views/news/index.blade.php ENDPATH**/ ?>