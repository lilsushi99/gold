<div class="sec-1-portfolio-details-1 overflow-hidden pt-150 pb-100"><div class="container">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-9">
                                <h1 class="fz-ds-1 lh-1 fw-500 d-flex mb-0"><?php echo e($project->title); ?><sup class="fz-80 fw-400 top-0">®</sup></h1>
                                <h2 class="h5 fw-600 mb-0"><?php echo e($project->summary); ?></h2>
                            </div>
                            <div class="col-md-3 ms-auto text-md-end">
                                <?php if($project->project_url): ?><a href="<?php echo e($project->project_url); ?>" target="_blank" rel="noopener" class="border-bottom-900 d-inline-block">
                                    <span class="at-btn common-black text-uppercase bg-transparent mb-10 rounded-0 p-0">
                                        <span class="text-uppercase">
                                            <span class="text-1">live demo</span>
                                            <span class="text-2">live demo</span>
                                        </span>
                                        <i>
                                            <svg width="11" height="11" viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M0.21967 9.40717C-0.0732232 9.70006 -0.0732232 10.1749 0.21967 10.4678C0.512563 10.7607 0.987437 10.7607 1.28033 10.4678L0.21967 9.40717ZM10.6875 0.75C10.6875 0.335786 10.3517 2.97145e-09 9.9375 1.50485e-07L3.1875 -2.70983e-07C2.77329 -2.70983e-07 2.4375 0.335786 2.4375 0.75C2.4375 1.16421 2.77329 1.5 3.1875 1.5H9.1875V7.5C9.1875 7.91421 9.52329 8.25 9.9375 8.25C10.3517 8.25 10.6875 7.91421 10.6875 7.5L10.6875 0.75ZM0.75 9.9375L1.28033 10.4678L10.4678 1.28033L9.9375 0.75L9.40717 0.21967L0.21967 9.40717L0.75 9.9375Z" fill="currentColor"></path>
                                            </svg>
                                            <svg width="11" height="11" viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M0.21967 9.40717C-0.0732232 9.70006 -0.0732232 10.1749 0.21967 10.4678C0.512563 10.7607 0.987437 10.7607 1.28033 10.4678L0.21967 9.40717ZM10.6875 0.75C10.6875 0.335786 10.3517 2.97145e-09 9.9375 1.50485e-07L3.1875 -2.70983e-07C2.77329 -2.70983e-07 2.4375 0.335786 2.4375 0.75C2.4375 1.16421 2.77329 1.5 3.1875 1.5H9.1875V7.5C9.1875 7.91421 9.52329 8.25 9.9375 8.25C10.3517 8.25 10.6875 7.91421 10.6875 7.5L10.6875 0.75ZM0.75 9.9375L1.28033 10.4678L10.4678 1.28033L9.9375 0.75L9.40717 0.21967L0.21967 9.40717L0.75 9.9375Z" fill="currentColor"></path>
                                            </svg>
                                        </i>
                                    </span>
                                </a><?php endif; ?>
                            </div>
                            <div class="col-12">
                                <div class="border-bottom-100 pb-30"></div>
                            </div>
                        </div>
                        <div class="row mt-50">
                            <div class="col-lg-5">
                                <div class="sec-2-home-5__card sec-2-home-5__card--list d-flex align-items-center">
                                    <ul class="sec-2-home-5__list list-unstyled mb-0">
                                        <li class="sec-2-home-5__list-item">
                                            <h3 class="h6 mb-0 fw-600">Introduction</h3>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <?php if($project->client): ?><div class="d-flex justify-content-between border-bottom-100 py-4">
                                    <p class="fz-font-md neutral-900 mb-0">Client</p>
                                    <p class="fz-font-lg fw-600 mb-0 neutral-900"><?php echo e($project->client); ?></p>
                                </div><?php endif; ?>
                                <?php if($project->completed_on?->format('Y')): ?><div class="d-flex justify-content-between border-bottom-100 py-4">
                                    <p class="fz-font-md neutral-900 mb-0">Release Date</p>
                                    <p class="fz-font-lg fw-600 mb-0 neutral-900"><?php echo e($project->completed_on?->format('Y')); ?></p>
                                </div><?php endif; ?>
                                <?php if($project->role): ?><div class="d-flex justify-content-between border-bottom-100 py-4">
                                    <p class="fz-font-md neutral-900 mb-0">Role</p>
                                    <p class="fz-font-lg fw-600 mb-0 neutral-900"><?php echo e($project->role); ?></p>
                                </div><?php endif; ?>
                                <?php if($project->duration): ?><div class="d-flex justify-content-between border-bottom-100 py-4">
                                    <p class="fz-font-md neutral-900 mb-0">Duration</p>
                                    <p class="fz-font-lg fw-600 mb-0 neutral-900"><?php echo e($project->duration); ?></p>
                                </div><?php endif; ?>
                                <?php if($project->intro): ?><p class="fz-font-2xl fw-400 neutral-900 mt-40"><?php echo e($project->intro); ?></p><?php endif; ?>
                            </div>
                        </div>
                    </div><?php if($gallery->isNotEmpty()): ?><div class="swiper about-me-slider-active pt-60 mb-60 at-item-anime-area">
                        <div class="swiper-wrapper"><?php $__currentLoopData = $gallery; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="swiper-slide">
                                <div class="about-me-slider-thumb at-item-anime marque">
                                    <img class="w-100 rounded-4" src="<?php echo e($img->url); ?>" alt="<?php echo e($img->alt_text ?: $project->title); ?>">
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="about-me-slider-thumb at-item-anime marque">
                                    <img class="w-100 rounded-4" src="<?php echo e($img->url); ?>" alt="<?php echo e($img->alt_text ?: $project->title); ?>">
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="about-me-slider-thumb at-item-anime marque">
                                    <img class="w-100 rounded-4" src="<?php echo e($img->url); ?>" alt="<?php echo e($img->alt_text ?: $project->title); ?>">
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="about-me-slider-thumb at-item-anime marque">
                                    <img class="w-100 rounded-4" src="<?php echo e($img->url); ?>" alt="<?php echo e($img->alt_text ?: $project->title); ?>">
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="about-me-slider-thumb at-item-anime marque">
                                    <img class="w-100 rounded-4" src="<?php echo e($img->url); ?>" alt="<?php echo e($img->alt_text ?: $project->title); ?>">
                                </div>
                            </div>
                        </div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
                    </div><?php endif; ?><div class="container"><div class="row"><div class="col-lg-5">
                                <div class="sec-2-home-5__card sec-2-home-5__card--list d-flex align-items-center">
                                    <ul class="sec-2-home-5__list list-unstyled mb-0">
                                        <li class="sec-2-home-5__list-item">
                                            <h4 class="h6 mb-0 fw-600">Overview</h4>
                                        </li>
                                    </ul>
                                </div>
                            </div><div class="col-lg-7"><div class="project-content fz-font-xl neutral-900"><?php echo $project->contentHtml; ?></div><?php if($project->quote): ?><div class="py-3 border-bottom-100"></div><div class="testimonial-author d-flex align-items-start mb-0 gap-4 pt-60 w-75">
                                    <div>
                                        <div class="testimonial-left-img size-50 rounded-3 overflow-hidden">
                                            <img src="assets/imgs/template/avatar/avatar-20.webp" alt="orisa">
                                        </div>
                                    </div>
                                    <div class="testimonial-content">
                                        <p class="fz-3xl neutral-900 fw-400">“<?php echo e($project->quote); ?>”</p>
                                        <p class="h6 testimonial-content-author-name fw-600 mb-0 fz-font-md"><?php echo e($project->quote_author); ?></p>
                                        <p class="testimonial-content-author-position m-0 fz-font-label"><?php echo e($project->quote_role); ?></p>
                                    </div>
                                </div><?php endif; ?></div></div></div></div><?php if($related->isNotEmpty()): ?><div class="sec-2-portfolio-details-1 overflow-hidden pt-100 pb-100 bg-neutral-50"><div class="container"><div class="row"><div class="col-12">
                                <span class="at-btn common-black text-uppercase bg-transparent mb-10 rounded-0 p-0">
                                    <span class="text-uppercase">
                                        <span class="text-1">Related projects</span>
                                        <span class="text-2">Related projects</span>
                                    </span>
                                    <i>
                                        <svg width="11" height="11" viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M0.21967 9.40717C-0.0732232 9.70006 -0.0732232 10.1749 0.21967 10.4678C0.512563 10.7607 0.987437 10.7607 1.28033 10.4678L0.21967 9.40717ZM10.6875 0.75C10.6875 0.335786 10.3517 2.97145e-09 9.9375 1.50485e-07L3.1875 -2.70983e-07C2.77329 -2.70983e-07 2.4375 0.335786 2.4375 0.75C2.4375 1.16421 2.77329 1.5 3.1875 1.5H9.1875V7.5C9.1875 7.91421 9.52329 8.25 9.9375 8.25C10.3517 8.25 10.6875 7.91421 10.6875 7.5L10.6875 0.75ZM0.75 9.9375L1.28033 10.4678L10.4678 1.28033L9.9375 0.75L9.40717 0.21967L0.21967 9.40717L0.75 9.9375Z" fill="currentColor"></path>
                                        </svg>
                                        <svg width="11" height="11" viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M0.21967 9.40717C-0.0732232 9.70006 -0.0732232 10.1749 0.21967 10.4678C0.512563 10.7607 0.987437 10.7607 1.28033 10.4678L0.21967 9.40717ZM10.6875 0.75C10.6875 0.335786 10.3517 2.97145e-09 9.9375 1.50485e-07L3.1875 -2.70983e-07C2.77329 -2.70983e-07 2.4375 0.335786 2.4375 0.75C2.4375 1.16421 2.77329 1.5 3.1875 1.5H9.1875V7.5C9.1875 7.91421 9.52329 8.25 9.9375 8.25C10.3517 8.25 10.6875 7.91421 10.6875 7.5L10.6875 0.75ZM0.75 9.9375L1.28033 10.4678L10.4678 1.28033L9.9375 0.75L9.40717 0.21967L0.21967 9.40717L0.75 9.9375Z" fill="currentColor"></path>
                                        </svg>
                                    </i>
                                </span>
                            </div></div><div class="row mt-30"><?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="col-lg-4 col-md-6">
                                <div class="alt-portfolio-item at-hover-item mb-30">
                                    <a href="<?php echo e($rel->path()); ?>" class="alt-portfolio-thumb p-relative fix d-block">
                                        <img class="w-100 scale-img-from-to" data-value-1="1.5" data-value-2="1" src="<?php echo e($rel->cover?->url); ?>" alt="<?php echo e($rel->title); ?>">
                                        <div class="alt-portfolio-btn">
                                            <div class="content">
                                                <span class="bg-transparent text-uppercase border px-3 py-1 rounded-pill text-white fz-font-label"><?php echo e($rel->category); ?></span>
                                                <h2 class="fw-400 fz-font-3xl text-white mb-0 mt-20"><?php echo e($rel->summary); ?></h2>
                                                <p class="text-white fz-font-md mb-0 mt-10 text-truncate-2 des"><?php echo e(\Illuminate\Support\Str::limit(strip_tags((string) $rel->intro), 110)); ?></p>
                                            </div>
                                        </div>
                                    </a>
                                    <div class="alt-portfolio-content d-flex justify-content-between mt-15">
                                        <h3 class="h5 alt-portfolio-title mb-0"><a href="<?php echo e($rel->path()); ?>" class="common-underline"><?php echo e($rel->title); ?></a></h3>
                                        <span class="alt-portfolio-plus neutral-950">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="11" viewBox="0 0 12 11" fill="none">
                                                <path d="M4.512 10.8V0H6.984V10.8H4.512ZM0 6.6V4.2H11.52V6.6H0Z" fill="currentColor" />
                                            </svg>
                                        </span>
                                    </div>

                                </div>
                            </div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div></div></div><?php endif; ?>
<?php /**PATH /home/claude/gold/resources/views/portfolio/show.blade.php ENDPATH**/ ?>