<?php $__env->startSection('title', 'Website Settings'); ?>
<?php $__env->startSection('content'); ?>
<ul class="nav nav-tabs mb-3">
    <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => [$label]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li class="nav-item"><a class="nav-link <?php echo e($k === $group ? 'active' : ''); ?>" href="<?php echo e(route('admin.settings.index', ['tab' => $k])); ?>"><?php echo e($label); ?></a></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</ul>
<?php if($errors->any()): ?><div class="alert alert-danger"><ul class="mb-0"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div><?php endif; ?>
<form class="card" style="max-width:820px" method="post" action="<?php echo e(route('admin.settings.update', $group)); ?>" data-loading><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
    <div class="card-body">
    <?php $__currentLoopData = $groups[$group][1]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => [$label, $kind, $help]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php $val = old($key, $values[$key] ?? ''); ?>
        <div class="mb-3">
            <?php if($kind === 'bool'): ?>
                <div class="form-check"><input type="checkbox" class="form-check-input" name="<?php echo e($key); ?>" value="1" id="s-<?php echo e($key); ?>" <?php if($val == '1'): echo 'checked'; endif; ?>><label class="form-check-label fw-semibold small" for="s-<?php echo e($key); ?>"><?php echo e($label); ?></label></div>
            <?php else: ?>
                <label class="form-label small fw-semibold" for="s-<?php echo e($key); ?>"><?php echo e($label); ?></label>
                <?php if($kind === 'media'): ?>
                    <?php $m = $val ? ($media[$val] ?? null) : null; ?>
                    <div class="cms-image-field" data-store-id>
                        <img src="<?php echo e($m?->url); ?>" class="<?php echo e($m ? '' : 'd-none'); ?> mb-2 d-block" alt="">
                        <div class="cms-image-empty small text-muted mb-2 <?php echo e($m ? 'd-none' : ''); ?>">Not set</div>
                        <input type="hidden" id="s-<?php echo e($key); ?>" name="<?php echo e($key); ?>" value="<?php echo e($val); ?>" data-value>
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-pick>Choose image</button> <button type="button" class="btn btn-sm btn-link text-danger" data-clear>Remove</button></div>
                <?php elseif($kind === 'textarea'): ?><textarea id="s-<?php echo e($key); ?>" name="<?php echo e($key); ?>" class="form-control" rows="3" maxlength="2000"><?php echo e($val); ?></textarea>
                <?php elseif($kind === 'code'): ?><textarea id="s-<?php echo e($key); ?>" name="<?php echo e($key); ?>" class="form-control font-monospace small" rows="4" maxlength="10000" <?php if(! $isSuper): echo 'disabled'; endif; ?>><?php echo e($val); ?></textarea>
                <?php elseif(str_starts_with($kind, 'select:')): ?><select id="s-<?php echo e($key); ?>" name="<?php echo e($key); ?>" class="form-select"><?php $__currentLoopData = explode('|', substr($kind, 7)); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($o); ?>" <?php if($val === $o): echo 'selected'; endif; ?>><?php echo e(ucfirst(str_replace('_', ' ', $o))); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                <?php else: ?><input id="s-<?php echo e($key); ?>" type="<?php echo e($kind === 'email' ? 'email' : 'text'); ?>" name="<?php echo e($key); ?>" value="<?php echo e($val); ?>" class="form-control" maxlength="2000"><?php endif; ?>
            <?php endif; ?>
            <?php if($help): ?><div class="form-text"><?php echo e($help); ?></div><?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <button class="btn btn-brand" type="submit">Save <?php echo e(strtolower($groups[$group][0])); ?> settings</button>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/gold/resources/views/admin/settings/index.blade.php ENDPATH**/ ?>