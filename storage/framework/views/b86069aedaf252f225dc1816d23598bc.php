<?php $__env->startSection('title', 'Pesanan Diterima — ChizCuit Order'); ?>

<?php $__env->startSection('content'); ?>
<main class="cw">
    <div class="ok">
        <div class="e">🎉</div>
        <h3>Terima kasih!</h3>
        <p>Pesananmu sedang kami siapkan.</p>
        <div class="code"><?php echo e($order->code); ?></div>
        <p><?php echo e($order->typeLabel()); ?> · <?php echo e(rupiah($order->total)); ?> · <?php echo e($order->payment_method); ?></p>
    </div>
    <a class="cta" href="<?php echo e(route('orders.index')); ?>" style="display:block;text-align:center">Lihat order history</a>
    <p style="text-align:center;margin-top:12px"><a href="<?php echo e(route('orders.show', $order)); ?>" style="color:#d4558a;font-weight:700">Lacak Pesanan</a></p>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\SEMESTER 5\ChizCuit-Laravel\resources\views/orders/success.blade.php ENDPATH**/ ?>