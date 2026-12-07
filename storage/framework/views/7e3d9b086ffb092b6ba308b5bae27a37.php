<?php $__env->startSection('title', 'Order History — ChizCuit Order'); ?>

<?php $__env->startSection('content'); ?>
<header class="oh">
    <a href="<?php echo e(route('menus.index')); ?>" aria-label="Kembali">←</a>
    <b>Order History</b>
</header>
<main class="cw" style="padding-top:14px">
    <div class="nav">
        <a href="<?php echo e(route('orders.index', ['tab' => 'now'])); ?>" aria-pressed="<?php echo e($tab !== 'history' ? 'true' : 'false'); ?>">Pesanan Saya<?php echo e($activeCount ? ' (' . $activeCount . ')' : ''); ?></a>
        <a href="<?php echo e(route('orders.index', ['tab' => 'history'])); ?>" aria-pressed="<?php echo e($tab === 'history' ? 'true' : 'false'); ?>">Riwayat Order</a>
    </div>
    <?php if($orders->isEmpty()): ?>
    <p class="empty"><?php echo e($tab === 'history' ? 'Belum ada riwayat order.' : 'Tidak ada pesanan yang sedang berjalan.'); ?></p>
    <?php else: ?>
        <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php echo $__env->make('partials.order-card', ['order' => $order, 'admin' => false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\SEMESTER 5\ChizCuit-Laravel\resources\views/orders/index.blade.php ENDPATH**/ ?>