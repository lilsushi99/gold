
                <div class="sec-7-about py-5 overflow-hidden">
                    <div class="container py-5">
                        <div class="row g-5">
                            <div class="col-lg-4">
                                <span class="at-btn common-black text-uppercase bg-transparent mb-10 rounded-0 p-0">
                                    <span class="text-uppercase">
                                        <span class="text-1"><?php echo e($s['s1']); ?></span>
                                        <span class="text-2"><?php echo e($s['s2']); ?></span>
                                    </span>
                                    <i>
                                        <svg width="11" height="11" viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M0.21967 9.40717C-0.0732232 9.70006 -0.0732232 10.1749 0.21967 10.4678C0.512563 10.7607 0.987437 10.7607 1.28033 10.4678L0.21967 9.40717ZM10.6875 0.75C10.6875 0.335786 10.3517 2.97145e-09 9.9375 1.50485e-07L3.1875 -2.70983e-07C2.77329 -2.70983e-07 2.4375 0.335786 2.4375 0.75C2.4375 1.16421 2.77329 1.5 3.1875 1.5H9.1875V7.5C9.1875 7.91421 9.52329 8.25 9.9375 8.25C10.3517 8.25 10.6875 7.91421 10.6875 7.5L10.6875 0.75ZM0.75 9.9375L1.28033 10.4678L10.4678 1.28033L9.9375 0.75L9.40717 0.21967L0.21967 9.40717L0.75 9.9375Z" fill="currentColor" />
                                        </svg>
                                        <svg width="11" height="11" viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M0.21967 9.40717C-0.0732232 9.70006 -0.0732232 10.1749 0.21967 10.4678C0.512563 10.7607 0.987437 10.7607 1.28033 10.4678L0.21967 9.40717ZM10.6875 0.75C10.6875 0.335786 10.3517 2.97145e-09 9.9375 1.50485e-07L3.1875 -2.70983e-07C2.77329 -2.70983e-07 2.4375 0.335786 2.4375 0.75C2.4375 1.16421 2.77329 1.5 3.1875 1.5H9.1875V7.5C9.1875 7.91421 9.52329 8.25 9.9375 8.25C10.3517 8.25 10.6875 7.91421 10.6875 7.5L10.6875 0.75ZM0.75 9.9375L1.28033 10.4678L10.4678 1.28033L9.9375 0.75L9.40717 0.21967L0.21967 9.40717L0.75 9.9375Z" fill="currentColor" />
                                        </svg>
                                    </i>
                                </span>
                                <h3 class="section-title lh-1 reveal-text"><?php echo e($s['s3']); ?> <br> <?php echo e($s['s4']); ?></h3>
                                <h4 class="h6 fz-font-lg fw-500">
                                    <?php echo e($s['s5']); ?> <br class="d-none d-xxl-block"> <?php echo e($s['s6']); ?>

                                </h4>
                            </div>
                            <div class="col-lg-7 ms-lg-auto">
                                <div class="accordion pt-80" id="accordionExample">
                                    <div class="at-faq-item bg-neutral-0 border-100 scroll-move-up rounded-4">
                                        <div class="at-faq-header d-flex gap-2">
                                            <div class="box-number">
                                                <span class="at-faq-number"><?php echo e($s['s7']); ?></span>
                                            </div>
                                            <button class="at-faq-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne"><?php echo e($s['s8']); ?></button>
                                        </div>
                                        <div id="collapseOne" class="at-faq-collapse collapse show" data-bs-parent="#accordionExample">
                                            <div class="at-faq-body">
                                                <p><?php echo e($s['s9']); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <?php $__currentLoopData = ($g['g1'] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="at-faq-item bg-neutral-0 border-100 scroll-move-up rounded-4">
                                        <div class="at-faq-header d-flex gap-2">
                                            <div class="box-number">
                                                <span class="at-faq-number"><?php echo e($it['t1']); ?></span>
                                            </div>
                                            <button class="at-faq-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="<?php echo e($it['t2']); ?>" aria-expanded="false" aria-controls="<?php echo e($it['t3']); ?>"><?php echo e($it['t4']); ?></button>
                                        </div>
                                        <div id="<?php echo e($it['t5']); ?>" class="at-faq-collapse collapse" data-bs-parent="#accordionExample">
                                            <div class="at-faq-body">
                                                <p><?php echo e($it['t6']); ?></p>
                                            </div>
                                        </div>
                                    </div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            
<?php /**PATH /home/claude/gold/resources/views/sections/portfolio_cta.blade.php ENDPATH**/ ?>