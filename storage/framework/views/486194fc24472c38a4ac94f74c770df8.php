<?php $__env->startSection('admin-content'); ?>
<h2>Tambah menu</h2>
<form method="POST" action="<?php echo e(route('admin.menus.store')); ?>">
    <?php echo csrf_field(); ?>
    <div class="nf">
        <input class="f" type="text" name="name" value="<?php echo e(old('name')); ?>" placeholder="Nama menu" required>
        <select class="f" name="category">
            <?php $__currentLoopData = ['ChizCuit', 'Bogel ChizCuit']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($cat); ?>" <?php echo e(old('category', 'ChizCuit') === $cat ? 'selected' : ''); ?>><?php echo e($cat); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <input class="f" type="number" name="price" value="<?php echo e(old('price')); ?>" placeholder="Harga" min="1000" required>
    </div>
    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="err-text"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    <?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="err-text"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    <button class="cta" type="submit" style="max-width:240px">Simpan menu</button>
</form>
<h2>Daftar menu</h2>
<?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div class="ar">
    <span class="nm">
        <?php if($menu->imageUrl()): ?><img class="th" src="<?php echo e($menu->imageUrl()); ?>" alt=""><?php else: ?>🍰 <?php endif; ?><?php echo e($menu->name); ?><br>
        <small style="color:var(--mut)"><?php echo e($menu->category); ?></small>
    </span>
    <form method="POST" action="<?php echo e(route('admin.menus.update', $menu)); ?>">
        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        <input type="hidden" name="name" value="<?php echo e($menu->name); ?>">
        <input type="hidden" name="category" value="<?php echo e($menu->category); ?>">
        <input type="hidden" name="description" value="<?php echo e($menu->description); ?>">
        <input type="hidden" name="is_available" value="<?php echo e($menu->is_available ? 1 : 0); ?>">
        <input type="hidden" name="is_recommended" value="<?php echo e($menu->is_recommended ? 1 : 0); ?>">
        <input type="number" name="price" value="<?php echo e($menu->price); ?>" min="1000" aria-label="Harga <?php echo e($menu->name); ?>" onchange="this.form.submit()">
    </form>
    <form method="POST" action="<?php echo e(route('admin.menus.toggle-stock', $menu)); ?>"><?php echo csrf_field(); ?>
        <button class="add" type="submit" style="<?php echo e($menu->is_available ? '' : 'background:var(--mut)'); ?>"><?php echo e($menu->is_available ? 'Tersedia' : 'Habis'); ?></button>
    </form>
    <form method="POST" action="<?php echo e(route('admin.menus.destroy', $menu)); ?>" onsubmit="return confirm('Hapus menu <?php echo e($menu->name); ?>?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
        <button type="submit" aria-label="Hapus" style="font-size:18px">🗑️</button>
    </form>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<p style="margin-top:10px"><a href="<?php echo e(route('admin.menus.create')); ?>" style="color:#d4558a;font-weight:700">+ Tambah menu lengkap (dengan deskripsi &amp; rekomendasi)</a></p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\SEMESTER 5\ChizCuit-Laravel\resources\views/admin/menus/index.blade.php ENDPATH**/ ?>