<?php $__env->startSection('title', 'Navigation'); ?>
<?php $__env->startSection('content'); ?>
<p class="text-muted">This is the main menu shown in the website header. Items with sub-items become dropdown menus (up to three levels).</p>
<?php if($errors->any()): ?><div class="alert alert-danger"><ul class="mb-0"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div><?php endif; ?>
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card"><div class="card-header bg-white fw-semibold"><?php echo e($menu->name); ?></div>
        <div class="list-group list-group-flush">
        <?php $__empty_1 = true; $__currentLoopData = $tree; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php $it = $row['item']; ?>
            <div class="list-group-item <?php echo e($it->is_active ? '' : 'bg-light'); ?>" style="padding-left:<?php echo e(1 + $row['depth'] * 1.6); ?>rem">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <div class="me-auto"><span class="fw-semibold <?php echo e($it->is_active ? '' : 'text-muted'); ?>"><?php echo e($row['depth'] ? '↳ ' : ''); ?><?php echo e($it->label); ?></span>
                        <?php if (! ($it->is_active)): ?><span class="badge text-bg-secondary">Hidden</span><?php endif; ?>
                        <div class="small text-muted"><?php echo e($it->type === 'page' ? 'Page: ' . ($it->page?->title ?? '(page removed)') : $it->url); ?><?php echo e($it->target === '_blank' ? ' · new tab' : ''); ?></div></div>
                    <div class="btn-group btn-group-sm">
                        <form method="post" action="<?php echo e(route('admin.menus.items.move', [$menu, $it])); ?>"><?php echo csrf_field(); ?><input type="hidden" name="dir" value="up"><button class="btn btn-outline-secondary" <?php if($row['index'] === 0): echo 'disabled'; endif; ?> title="Move up">↑</button></form>
                        <form method="post" action="<?php echo e(route('admin.menus.items.move', [$menu, $it])); ?>"><?php echo csrf_field(); ?><input type="hidden" name="dir" value="down"><button class="btn btn-outline-secondary" <?php if($row['index'] === $row['siblings'] - 1): echo 'disabled'; endif; ?> title="Move down">↓</button></form></div>
                    <form method="post" action="<?php echo e(route('admin.menus.items.toggle', [$menu, $it])); ?>"><?php echo csrf_field(); ?><button class="btn btn-sm btn-outline-secondary"><?php echo e($it->is_active ? 'Hide' : 'Show'); ?></button></form>
                    <button class="btn btn-sm btn-brand" type="button" data-bs-toggle="collapse" data-bs-target="#edit-<?php echo e($it->id); ?>">Edit</button>
                    <form method="post" action="<?php echo e(route('admin.menus.items.destroy', [$menu, $it])); ?>" data-confirm="Remove “<?php echo e($it->label); ?>” from the menu<?php echo e($it->children->isNotEmpty() ? ' and all of its sub-items' : ''); ?>?"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-sm btn-outline-danger">Remove</button></form>
                </div>
                <div class="collapse mt-3" id="edit-<?php echo e($it->id); ?>"><form method="post" action="<?php echo e(route('admin.menus.items.update', [$menu, $it])); ?>" data-loading><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                    <?php echo $__env->make('admin.menus._form', ['item' => $it, 'prefix' => 'e' . $it->id], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <button class="btn btn-sm btn-brand mt-3" type="submit">Save item</button></form></div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="list-group-item text-muted">The menu is empty. Add your first item on the right.</div>
        <?php endif; ?>
        </div></div>
    </div>
    <div class="col-lg-5">
        <form class="card" method="post" action="<?php echo e(route('admin.menus.items.store', $menu)); ?>" data-loading><?php echo csrf_field(); ?>
            <div class="card-header bg-white fw-semibold">Add a menu item</div>
            <div class="card-body"><?php echo $__env->make('admin.menus._form', ['item' => null, 'prefix' => 'new'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <button class="btn btn-brand mt-3" type="submit">Add to menu</button></div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/gold/resources/views/admin/menus/show.blade.php ENDPATH**/ ?>