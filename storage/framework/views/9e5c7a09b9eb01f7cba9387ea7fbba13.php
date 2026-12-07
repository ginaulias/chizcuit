<?php $__env->startSection('title', 'Lacak Pesanan ' . $order->code . ' — ChizCuit Order'); ?>

<?php $__env->startSection('content'); ?>
<header class="oh">
    <a href="<?php echo e(route('orders.index')); ?>" aria-label="Kembali">←</a>
    <b>Detail Pesanan</b>
</header>
<main class="cw" style="padding-top:14px">
    <?php echo $__env->make('partials.order-card', ['order' => $order, 'admin' => false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="oc">
        <h3 style="margin-top:0">Rincian</h3>
        <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="ci">
            <div><?php echo e($item->menu_name); ?><br><small><?php echo e(rupiah($item->price)); ?> × <?php echo e($item->quantity); ?></small></div>
            <b><?php echo e(rupiah($item->lineTotal())); ?></b>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <div class="sum"><span>Subtotal</span><span><?php echo e(rupiah($order->subtotal)); ?></span></div>
        <div class="sum"><span>Pajak 10%</span><span><?php echo e(rupiah($order->tax)); ?></span></div>
        <?php if($order->delivery_fee): ?>
        <div class="sum"><span>Ongkir</span><span><?php echo e(rupiah($order->delivery_fee)); ?></span></div>
        <?php endif; ?>
        <div class="sum t"><span>Total</span><span><?php echo e(rupiah($order->total)); ?></span></div>
    </div>
    <?php if($order->canBeCancelled()): ?>
    <div class="oc">
        <h3 style="margin-top:0">Batalkan <?php echo e($order->code); ?></h3>
        <form method="POST" action="<?php echo e(route('orders.cancel', $order)); ?>">
            <?php echo csrf_field(); ?>
            <label for="cancel_reason" style="margin-top:0">Alasan pembatalan (wajib)</label>
            <textarea class="f" id="cancel_reason" name="cancel_reason" rows="3" placeholder="Contoh: berubah pikiran"><?php echo e(old('cancel_reason')); ?></textarea>
            <?php $__errorArgs = ['cancel_reason'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="err-text"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            <button class="cta" type="submit" style="margin-top:10px">Konfirmasi pembatalan</button>
        </form>
    </div>
    <?php endif; ?>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\SEMESTER 5\ChizCuit-Laravel\resources\views/orders/show.blade.php ENDPATH**/ ?>