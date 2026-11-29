<?php $__env->startSection('title', $role ? 'Edit role' : 'New role'); ?>
<?php $__env->startSection('content'); ?>
<form class="card" style="max-width:760px" method="post" action="<?php echo e($role ? route('admin.roles.update', $role) : route('admin.roles.store')); ?>" data-loading><?php echo csrf_field(); ?> <?php if($role): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
<div class="card-body">
    <div class="mb-3"><label class="form-label fw-semibold">Role name</label><input name="name" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('name', $role?->name)); ?>" required maxlength="60"><?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
    <div class="mb-3"><label class="form-label fw-semibold">Description</label><input name="description" class="form-control" value="<?php echo e(old('description', $role?->description)); ?>" maxlength="255"></div>
    <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group => $perms): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="mb-3"><div class="fw-semibold small text-uppercase text-muted mb-1"><?php echo e($group); ?></div>
        <?php $__currentLoopData = $perms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="form-check"><input class="form-check-input" type="checkbox" name="permissions[]" value="<?php echo e($p->id); ?>" id="p<?php echo e($p->id); ?>" <?php if(in_array($p->id, old('permissions', $granted ?? []))): echo 'checked'; endif; ?>><label class="form-check-label" for="p<?php echo e($p->id); ?>"><?php echo e($p->label); ?></label></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <button class="btn btn-brand" type="submit">Save role</button> <a class="btn btn-link" href="<?php echo e(route('admin.roles.index')); ?>">Cancel</a>
</div></form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/gold/resources/views/admin/roles/form.blade.php ENDPATH**/ ?>