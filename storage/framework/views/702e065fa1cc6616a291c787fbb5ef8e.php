
                <div class="sec-1-portfolio-1 overflow-hidden pt-150 pb-110 border-bottom-100 ">
                    <div class="container pb-60">
                        <div class="row align-items-end">
                            <div class="col-xxl-8 col-lg-7">
                                <h1 class="fz-ds-1 fw-500"><?php echo e($s['s1']); ?></h1>
                            </div>
                            <div class="col-xxl-3 col-lg-5 ms-lg-auto">
                                <p class="fz-font-lg neutral-900 text-lg-end"><?php echo e($s['s2']); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="container position-relative">
                        <div class="row align-items-center">
                            <div class="col-lg-8">
                                <div class="filter-portfolio d-flex flex-wrap align-items-center gap-2"><?php if (isset($component)) { $__componentOriginal274b68fa8029d56d23eb5fb4142d14c9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal274b68fa8029d56d23eb5fb4142d14c9 = $attributes; } ?>
<?php $component = App\View\Components\CmsPortfolioFilters::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('cms-portfolio-filters'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\CmsPortfolioFilters::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal274b68fa8029d56d23eb5fb4142d14c9)): ?>
<?php $attributes = $__attributesOriginal274b68fa8029d56d23eb5fb4142d14c9; ?>
<?php unset($__attributesOriginal274b68fa8029d56d23eb5fb4142d14c9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal274b68fa8029d56d23eb5fb4142d14c9)): ?>
<?php $component = $__componentOriginal274b68fa8029d56d23eb5fb4142d14c9; ?>
<?php unset($__componentOriginal274b68fa8029d56d23eb5fb4142d14c9); ?>
<?php endif; ?></div>
                            </div>
                            <div class="col-lg-2 ms-auto text-end mt-lg-0 mt-3">
                                <div class="d-flex justify-content-end">
                                    <select class="at-select">
                                        <?php $__currentLoopData = ($g['g1'] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($it['t1']); ?>"><?php echo e($it['t2']); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 pb-30"></div>
                        </div>
                        <h2 class="position-absolute p-0 m-0 overflow-hidden" style="width:1px;height:1px;clip:rect(0,0,0,0);white-space:nowrap;border:0;"><?php echo e($s['s3']); ?></h2>
                        <div class="row g-4 justify-content-center">
                            <?php if (isset($component)) { $__componentOriginal9fb75e2ee9a1861dc7d293d1ce0f2c1d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9fb75e2ee9a1861dc7d293d1ce0f2c1d = $attributes; } ?>
<?php $component = App\View\Components\CmsPortfolioGrid::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('cms-portfolio-grid'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\CmsPortfolioGrid::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9fb75e2ee9a1861dc7d293d1ce0f2c1d)): ?>
<?php $attributes = $__attributesOriginal9fb75e2ee9a1861dc7d293d1ce0f2c1d; ?>
<?php unset($__attributesOriginal9fb75e2ee9a1861dc7d293d1ce0f2c1d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9fb75e2ee9a1861dc7d293d1ce0f2c1d)): ?>
<?php $component = $__componentOriginal9fb75e2ee9a1861dc7d293d1ce0f2c1d; ?>
<?php unset($__componentOriginal9fb75e2ee9a1861dc7d293d1ce0f2c1d); ?>
<?php endif; ?>
                            <div class="col-12 text-center">
                                <a class="at-btn" href="#">
                                    <span>
                                        <span class="text-1"><?php echo e($s['s4']); ?></span>
                                        <span class="text-2"><?php echo e($s['s5']); ?></span>
                                    </span>
                                    <i>
                                        <svg width="11" height="11" viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M0.21967 9.40717C-0.0732232 9.70006 -0.0732232 10.1749 0.21967 10.4678C0.512563 10.7607 0.987437 10.7607 1.28033 10.4678L0.21967 9.40717ZM10.6875 0.75C10.6875 0.335786 10.3517 2.97145e-09 9.9375 1.50485e-07L3.1875 -2.70983e-07C2.77329 -2.70983e-07 2.4375 0.335786 2.4375 0.75C2.4375 1.16421 2.77329 1.5 3.1875 1.5H9.1875V7.5C9.1875 7.91421 9.52329 8.25 9.9375 8.25C10.3517 8.25 10.6875 7.91421 10.6875 7.5L10.6875 0.75ZM0.75 9.9375L1.28033 10.4678L10.4678 1.28033L9.9375 0.75L9.40717 0.21967L0.21967 9.40717L0.75 9.9375Z" fill="currentColor"></path>
                                        </svg>
                                        <svg width="11" height="11" viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M0.21967 9.40717C-0.0732232 9.70006 -0.0732232 10.1749 0.21967 10.4678C0.512563 10.7607 0.987437 10.7607 1.28033 10.4678L0.21967 9.40717ZM10.6875 0.75C10.6875 0.335786 10.3517 2.97145e-09 9.9375 1.50485e-07L3.1875 -2.70983e-07C2.77329 -2.70983e-07 2.4375 0.335786 2.4375 0.75C2.4375 1.16421 2.77329 1.5 3.1875 1.5H9.1875V7.5C9.1875 7.91421 9.52329 8.25 9.9375 8.25C10.3517 8.25 10.6875 7.91421 10.6875 7.5L10.6875 0.75ZM0.75 9.9375L1.28033 10.4678L10.4678 1.28033L9.9375 0.75L9.40717 0.21967L0.21967 9.40717L0.75 9.9375Z" fill="currentColor"></path>
                                        </svg>
                                    </i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
<?php /**PATH /home/claude/gold/resources/views/sections/portfolio_main.blade.php ENDPATH**/ ?>