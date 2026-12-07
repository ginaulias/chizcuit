
<?php $qty = ($cart[$menu->id] ?? 0); ?>
<?php if(!$menu->is_available): ?>
<span class="sold">Stok habis</span>
<?php elseif($qty > 0): ?>
<div class="qty">
    <form method="POST" action="<?php echo e(route('cart.update', $menu)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
        <input type="hidden" name="qty" value="<?php echo e($qty - 1); ?>">
        <button type="submit" aria-label="Kurangi">−</button>
    </form>
    <span><?php echo e($qty); ?></span>
    <form method="POST" action="<?php echo e(route('cart.add', $menu)); ?>"><?php echo csrf_field(); ?>
        <button type="submit" aria-label="Tambah">+</button>
    </form>
</div>
<?php else: ?>
<form method="POST" action="<?php echo e(route('cart.add', $menu)); ?>"><?php echo csrf_field(); ?>
    <button class="tam" type="submit">Tambah</button>
</form>
<?php endif; ?>
<?php /**PATH C:\SEMESTER 5\ChizCuit-Laravel\resources\views/partials/menu-qty.blade.php ENDPATH**/ ?>