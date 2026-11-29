
<?php $s = $seo; $ogImg = $s?->og_image_id ? \App\Models\Media::find($s->og_image_id) : null; ?>
<div class="card mb-3" id="seo-panel"><div class="card-header bg-white fw-semibold">Search engines &amp; social sharing</div>
<div class="card-body">
    <div class="border rounded p-3 mb-3 bg-light" aria-label="Search result preview">
        <div class="small text-muted mb-1">How this page may look on Google (a guide only)</div>
        <div id="sp-title" style="color:#1a0dab;font-size:1.1rem;line-height:1.3"></div>
        <div id="sp-url" style="color:#006621;font-size:.85rem"><?php echo e($previewUrl); ?></div>
        <div id="sp-desc" style="color:#545454;font-size:.88rem"></div>
        <div id="sp-hints" class="small mt-2"></div>
    </div>
    <div class="mb-3"><label class="form-label small fw-semibold">Search title <span class="text-muted fw-normal" id="c-title"></span></label>
        <input class="form-control" id="seo-title" name="seo[title]" value="<?php echo e(old('seo.title', $s?->title)); ?>" maxlength="255" placeholder="<?php echo e($fallbackTitle); ?>"></div>
    <div class="mb-3"><label class="form-label small fw-semibold">Meta description <span class="text-muted fw-normal" id="c-desc"></span></label>
        <textarea class="form-control" id="seo-desc" name="seo[description]" rows="2" maxlength="500"><?php echo e(old('seo.description', $s?->description)); ?></textarea></div>
    <div class="row"><div class="col-md-6 mb-3"><label class="form-label small fw-semibold">Keywords <span class="text-muted fw-normal">(optional)</span></label><input class="form-control" name="seo[keywords]" value="<?php echo e(old('seo.keywords', $s?->keywords)); ?>" maxlength="500"></div>
    <div class="col-md-6 mb-3"><label class="form-label small fw-semibold">Canonical address <span class="text-muted fw-normal">(only if this content lives elsewhere)</span></label><input class="form-control <?php $__errorArgs = ['seo.canonical_url'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="seo[canonical_url]" value="<?php echo e(old('seo.canonical_url', $s?->canonical_url)); ?>" placeholder="https://…"><?php $__errorArgs = ['seo.canonical_url'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div></div>
    <div class="d-flex gap-4 mb-3">
        <div class="form-check"><input class="form-check-input" type="checkbox" name="seo[noindex]" value="1" id="seo-noindex" <?php if(old('seo.noindex', $s && ! $s->robots_index)): echo 'checked'; endif; ?>><label class="form-check-label small" for="seo-noindex">Hide from search engines (noindex)</label></div>
        <div class="form-check"><input class="form-check-input" type="checkbox" name="seo[nofollow]" value="1" id="seo-nofollow" <?php if(old('seo.nofollow', $s && ! $s->robots_follow)): echo 'checked'; endif; ?>><label class="form-check-label small" for="seo-nofollow">Do not follow links (nofollow)</label></div></div>
    <hr><div class="fw-semibold small mb-2">Social sharing (Facebook, LinkedIn, X…)</div>
    <div class="row"><div class="col-md-6 mb-3"><label class="form-label small fw-semibold">Sharing title</label><input class="form-control" name="seo[og_title]" value="<?php echo e(old('seo.og_title', $s?->og_title)); ?>" maxlength="255"></div>
    <div class="col-md-6 mb-3"><label class="form-label small fw-semibold">Card style</label><select class="form-select" name="seo[twitter_card]"><option value="">Site default</option><?php $__currentLoopData = ['summary_large_image' => 'Large image', 'summary' => 'Small image']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(old('seo.twitter_card', $s?->twitter_card) === $k): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div></div>
    <div class="mb-3"><label class="form-label small fw-semibold">Sharing description</label><textarea class="form-control" name="seo[og_description]" rows="2" maxlength="500"><?php echo e(old('seo.og_description', $s?->og_description)); ?></textarea></div>
    <div class="mb-1"><label class="form-label small fw-semibold">Sharing image</label>
        <div class="cms-image-field" data-store-id><img src="<?php echo e($ogImg?->url); ?>" class="<?php echo e($ogImg ? '' : 'd-none'); ?> mb-2 d-block" alt=""><div class="cms-image-empty small text-muted mb-2 <?php echo e($ogImg ? 'd-none' : ''); ?>">Uses the cover image or site default</div>
            <input type="hidden" name="seo[og_image_id]" value="<?php echo e(old('seo.og_image_id', $s?->og_image_id)); ?>" data-value><button type="button" class="btn btn-sm btn-outline-secondary" data-pick>Choose image</button> <button type="button" class="btn btn-sm btn-link text-danger" data-clear>Remove</button></div></div>
</div></div>
<?php $__env->startPush('scripts'); ?><script>
(function(){var t=document.getElementById('seo-title'),d=document.getElementById('seo-desc'),ft=<?php echo json_encode($fallbackTitle, 15, 512) ?>,
 pt=document.getElementById('sp-title'),pd=document.getElementById('sp-desc'),h=document.getElementById('sp-hints'),
 srcT=document.querySelector('[data-seo-title-source]'),srcD=document.querySelector('[data-seo-desc-source]');
function up(){var title=t.value||(srcT?srcT.value:'')||ft,desc=d.value||(srcD?srcD.value:'');pt.textContent=title.length>60?title.slice(0,57)+'…':title;pd.textContent=desc.length>160?desc.slice(0,157)+'…':desc;
 document.getElementById('c-title').textContent=t.value.length+' / 60';document.getElementById('c-desc').textContent=d.value.length+' / 160';
 var m=[];if(title.length<25)m.push('Title is short - aim for 30-60 characters.');if(title.length>60)m.push('Title is long - Google may cut it off.');
 if(!desc)m.push('No description - search engines will pick text from the page.');else if(desc.length<70)m.push('Description is short - aim for 70-160 characters.');else if(desc.length>160)m.push('Description is long - it will be cut off.');
 h.innerHTML=m.map(function(x){return '<div class="text-warning-emphasis">⚠ '+x+'</div>'}).join('')||'<div class="text-success">✓ Looks good.</div>';}
[t,d,srcT,srcD].forEach(function(e){e&&e.addEventListener('input',up)});up();})();
</script><?php $__env->stopPush(); ?>
<?php /**PATH /home/claude/gold/resources/views/admin/partials/seo-fields.blade.php ENDPATH**/ ?>