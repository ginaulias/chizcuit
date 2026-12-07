<?php $__env->startSection('admin-content'); ?>
<div class="stats">
    <div class="st"><b><?php echo e($totalOrders); ?></b><span>Total pesanan</span></div>
    <div class="st"><b><?php echo e($newOrders); ?></b><span>Pesanan baru</span></div>
    <div class="st"><b><?php echo e($runningOrders); ?></b><span>Sedang berjalan</span></div>
</div>
<h2>Pesanan terbaru</h2>
<?php if($latestOrders->isEmpty()): ?>
<p class="empty">Belum ada pesanan masuk.</p>
<?php else: ?>
    <?php $__currentLoopData = $latestOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php echo $__env->make('partials.order-card', ['order' => $order, 'admin' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\SEMESTER 5\ChizCuit-Laravel\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>