<?php $__env->startSection('title', 'Roles'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between mb-3"><p class="text-muted mb-0">A role is a set of permissions. Assign roles to users to control what they can do.</p><a class="btn btn-brand" href="<?php echo e(route('admin.roles.create')); ?>">+ New role</a></div>
<div class="card"><table class="table align-middle mb-0"><thead class="table-light"><tr><th>Role</th><th>Permissions</th><th>Users</th><th></th></tr></thead><tbody>
<?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td><div class="fw-semibold"><?php echo e($r->name); ?> <?php if($r->is_system): ?><span class="badge text-bg-light">Built-in</span><?php endif; ?></div><div class="small text-muted"><?php echo e($r->description); ?></div></td>
<td><?php echo e($r->slug === 'super-admin' ? 'Everything' : $r->permissions_count); ?></td><td><?php echo e($r->users_count); ?></td>
<td class="text-end text-nowrap"><?php if($r->slug !== 'super-admin'): ?><a class="btn btn-sm btn-brand" href="<?php echo e(route('admin.roles.edit', $r)); ?>">Edit permissions</a><?php endif; ?>
<?php if (! ($r->is_system)): ?><form class="d-inline" method="post" action="<?php echo e(route('admin.roles.destroy', $r)); ?>" data-confirm="Delete the role “<?php echo e($r->name); ?>”?"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-sm btn-outline-danger" <?php if($r->users_count): echo 'disabled'; endif; ?>>Delete</button></form><?php endif; ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tbody></table></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/gold/resources/views/admin/roles/index.blade.php ENDPATH**/ ?>