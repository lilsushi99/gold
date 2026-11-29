<?php $__env->startSection('title', 'Users & Roles'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
    <form method="get" class="d-flex gap-2"><input class="form-control" style="width:240px" name="q" value="<?php echo e(request('q')); ?>" placeholder="Search users…">
        <select class="form-select" style="width:200px" name="role" onchange="this.form.submit()"><option value="">All roles</option><?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($r->id); ?>" <?php if(request('role') == $r->id): echo 'selected'; endif; ?>><?php echo e($r->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
        <button class="btn btn-outline-secondary">Search</button></form>
    <div class="d-flex gap-2"><?php if(auth()->user()->isSuperAdmin()): ?><a class="btn btn-outline-dark" href="<?php echo e(route('admin.roles.index')); ?>">Manage roles</a><?php endif; ?><a class="btn btn-brand" href="<?php echo e(route('admin.users.create')); ?>">+ New user</a></div>
</div>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0"><thead class="table-light"><tr><th>Name</th><th>Role</th><th>Status</th><th>Last login</th><th></th></tr></thead><tbody>
<?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr><td><div class="fw-semibold"><?php echo e($u->name); ?> <?php if($u->id === auth()->id()): ?><span class="badge text-bg-light">You</span><?php endif; ?></div><div class="small text-muted"><?php echo e($u->email); ?></div></td>
<td><?php echo e($u->role?->name ?? '-'); ?></td><td><span class="badge text-bg-<?php echo e($u->is_active ? 'success' : 'secondary'); ?>"><?php echo e($u->is_active ? 'Active' : 'Deactivated'); ?></span></td>
<td class="small text-muted"><?php echo e($u->last_login_at?->diffForHumans() ?? 'Never'); ?></td>
<td class="text-end text-nowrap"><?php if(! ($u->isSuperAdmin() && ! auth()->user()->isSuperAdmin())): ?><a class="btn btn-sm btn-brand" href="<?php echo e(route('admin.users.edit', $u)); ?>">Edit</a>
<?php if($u->id !== auth()->id()): ?><form class="d-inline" method="post" action="<?php echo e(route('admin.users.destroy', $u)); ?>" data-confirm="Delete <?php echo e($u->name); ?>? They will no longer be able to log in."><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-sm btn-outline-danger">Delete</button></form><?php endif; ?> <?php endif; ?></td></tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tbody></table></div></div>
<div class="mt-3"><?php echo e($users->links('pagination::bootstrap-5')); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/gold/resources/views/admin/users/index.blade.php ENDPATH**/ ?>