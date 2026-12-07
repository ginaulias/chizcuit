
<?php if($menu->imageUrl()): ?>
<img src="<?php echo e($menu->imageUrl()); ?>" alt="<?php echo e($menu->name); ?>" <?php if(isset($imgClass)): ?> class="<?php echo e($imgClass); ?>" <?php endif; ?>>
<?php else: ?>
<div class="pic b1" aria-hidden="true">🍰</div>
<?php endif; ?>
<?php /**PATH C:\SEMESTER 5\ChizCuit-Laravel\resources\views/partials/menu-pic.blade.php ENDPATH**/ ?>