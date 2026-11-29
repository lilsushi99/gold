<?php $__env->startSection('title', $user ? 'Edit user' : 'New user'); ?>
<?php $__env->startSection('content'); ?>
<form class="card" style="max-width:640px" method="post" action="<?php echo e($user ? route('admin.users.update', $user) : route('admin.users.store')); ?>" data-loading><?php echo csrf_field(); ?> <?php if($user): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
<div class="card-body">
    <?php $__currentLoopData = [['name', 'Full name', 'text'], ['email', 'Email address', 'email']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$f, $l, $t]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="mb-3"><label class="form-label fw-semibold"><?php echo e($l); ?></label><input type="<?php echo e($t); ?>" name="<?php echo e($f); ?>" class="form-control <?php $__errorArgs = [$f];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old($f, $user?->$f)); ?>" required maxlength="190"><?php $__errorArgs = [$f];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <div class="mb-3"><label class="form-label fw-semibold">Role</label><select name="role_id" class="form-select <?php $__errorArgs = ['role_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
        <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($r->id); ?>" <?php if(old('role_id', $user?->role_id) == $r->id): echo 'selected'; endif; ?>><?php echo e($r->name); ?><?php echo e($r->description ? ' - ' . $r->description : ''); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select><?php $__errorArgs = ['role_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
    <div class="mb-3"><label class="form-label fw-semibold"><?php echo e($user ? 'Set a new password (optional)' : 'Password (optional)'); ?></label><input type="password" name="password" class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" autocomplete="new-password"><?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        <div class="form-text"><?php echo e($user ? 'Leave empty to keep the current password. A new password must be changed at next login.' : 'Leave empty to generate a temporary password. The user must choose their own at first login.'); ?> At least 10 characters with upper and lower case letters and a number.</div></div>
    <?php if($user): ?><div class="form-check mb-3"><input type="checkbox" name="is_active" value="1" id="act" class="form-check-input" <?php if(old('is_active', $user->is_active)): echo 'checked'; endif; ?>><label class="form-check-label" for="act">Account is active (can log in)</label><?php $__errorArgs = ['is_active'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger small"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div><?php endif; ?>
    <button class="btn btn-brand" type="submit"><?php echo e($user ? 'Save user' : 'Create user'); ?></button> <a class="btn btn-link" href="<?php echo e(route('admin.users.index')); ?>">Cancel</a>
</div></form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/gold/resources/views/admin/users/form.blade.php ENDPATH**/ ?>