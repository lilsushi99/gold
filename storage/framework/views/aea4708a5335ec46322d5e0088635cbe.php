<div class="mg-portfolio-item anim-zoomin-wrap col-xxl-6 col-lg-7" data-category="<?php echo e($project->category_slug); ?>">
    <div class="mg-portfolio-thumb  anim-zoomin not-hide-cursor">
        <a class="cursor-hide" href="<?php echo e($project->path()); ?>">
            <img data-speed=".8" class="w-100" src="<?php echo e($project->cover?->url); ?>" alt="<?php echo e($project->cover?->alt_text ?: $project->title); ?>" />
        </a>
    </div>
    <div class="mg-portfolio-content cs-portfolio-content d-flex align-items-center flex-wrap flex-md-nowrap justify-content-between">
        <div class="w-md-75">
            <h3 class="h5 cs-portfolio-title at-title-anim fix mr-20 at-ff-sequel-semi-bold">
                <a href="<?php echo e($project->path()); ?>" class="at-title-text"><?php echo e($project->title); ?></a>
            </h3>
            <p class="fz-font-lg neutral-500"><?php echo e($project->summary); ?></p>
        </div>
        <div class="cs-portfolio-tag">
            <ul class="d-flex justify-content-md-end flex-wrap text-nowrap"><?php $__currentLoopData = ($project->tags ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><a href="#"><?php echo e($tag); ?></a></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
        </div>
    </div>
</div>
<?php /**PATH /home/claude/gold/resources/views/components/cms-portfolio-item.blade.php ENDPATH**/ ?>