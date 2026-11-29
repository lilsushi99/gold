<a href="#" class="at-btn filter-btn btn-sm active" data-filter="all">All Work</a>
<?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slug => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <a href="#" class="at-btn filter-btn btn-sm" data-filter="<?php echo e($slug); ?>"><?php echo e($label); ?></a>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php /**PATH /home/claude/gold/resources/views/components/cms-portfolio-filters.blade.php ENDPATH**/ ?>