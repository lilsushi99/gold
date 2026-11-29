<?php $__env->startSection('title', 'Portfolio'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
    <form method="get" class="d-flex gap-2 flex-wrap"><input class="form-control" style="width:230px" name="q" value="<?php echo e(request('q')); ?>" placeholder="Search projects…">
        <select class="form-select" style="width:170px" name="category" onchange="this.form.submit()"><option value="">All categories</option><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if(request('category') === $c): echo 'selected'; endif; ?>><?php echo e($c); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
        <select class="form-select" style="width:150px" name="status" onchange="this.form.submit()"><option value="">Any status</option><option value="published" <?php if(request('status') === 'published'): echo 'selected'; endif; ?>>Published</option><option value="draft" <?php if(request('status') === 'draft'): echo 'selected'; endif; ?>>Hidden</option></select>
        <button class="btn btn-outline-secondary">Search</button></form>
    <a class="btn btn-brand" href="<?php echo e(route('admin.projects.create')); ?>">+ New project</a></div>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0"><thead class="table-light"><tr><th></th><th>Project</th><th>Category</th><th>Status</th><th>Order</th><th></th></tr></thead><tbody>
<?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
<tr><td style="width:70px"><?php if($p->cover): ?><img src="<?php echo e($p->cover->url); ?>" alt="" style="width:60px;height:44px;object-fit:cover;border-radius:6px"><?php endif; ?></td>
<td><a class="fw-semibold text-decoration-none" href="<?php echo e(route('admin.projects.edit', $p)); ?>"><?php echo e($p->title); ?></a><?php if($p->is_featured): ?><span class="badge text-bg-warning ms-1">Featured</span><?php endif; ?><div class="small text-muted"><?php echo e($p->client); ?><?php echo e($p->completed_on ? ' · ' . $p->completed_on->format('M Y') : ''); ?></div></td>
<td><?php echo e($p->category); ?></td><td><span class="badge text-bg-<?php echo e($p->status === 'published' ? 'success' : 'secondary'); ?>"><?php echo e($p->status === 'published' ? 'Published' : 'Hidden'); ?></span></td><td><?php echo e($p->position); ?></td>
<td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="<?php echo e(url($p->path())); ?>?preview=1" target="_blank" rel="noopener"><?php echo e($p->status === 'published' ? 'View' : 'Preview'); ?></a> <a class="btn btn-sm btn-brand" href="<?php echo e(route('admin.projects.edit', $p)); ?>">Edit</a></td></tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="6" class="text-center text-muted py-4">No projects yet.</td></tr><?php endif; ?></tbody></table></div></div>
<div class="mt-3"><?php echo e($projects->links('pagination::bootstrap-5')); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/gold/resources/views/admin/projects/index.blade.php ENDPATH**/ ?>