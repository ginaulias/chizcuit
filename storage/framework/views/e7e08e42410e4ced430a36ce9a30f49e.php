
<?php
    $timeLabel = time_label($order->type, $order->time_slot);
    $courierLabel = $order->courier ? (config('chizcuit.courier_labels')[$order->courier] ?? $order->courier) : '';
?>
<div class="oc">
    <div class="hd"><b><?php echo e($order->code); ?> · <?php echo e($order->customer_name); ?></b><span class="badge b-<?php echo e(explode(' ', $order->status)[0]); ?>"><?php echo e($order->status); ?></span></div>
    <small><?php echo e($order->type); ?><?php echo e($order->type === 'Pickup' ? ' · ' . $timeLabel : ' · ' . $courierLabel . ' · ' . $timeLabel); ?> · <?php echo e($order->payment_method); ?> · <?php echo e($order->created_at->format('d/m/Y')); ?> <?php echo e($order->created_at->format('H.i')); ?></small>
    <small><?php echo e($order->items->map(fn($i) => $i->quantity . '× ' . $i->menu_name)->join(', ')); ?></small>
    <?php if($order->type === 'Delivery' && $order->address): ?>
    <small>📍 <?php echo e($order->address); ?></small>
    <?php endif; ?>
    <?php if(!empty($admin)): ?>
    <small>📞 <?php echo e($order->phone); ?></small>
    <?php endif; ?>
    <b style="display:block;margin-top:6px"><?php echo e(rupiah($order->total)); ?></b>
    <?php if(empty($admin) && !in_array($order->status, ['Selesai', 'Dibatalkan'], true)): ?>
        <?php if($order->type === 'Delivery'): ?>
            <?php
                $trkIndex = array_search($order->status, ['Baru', 'Diproses', 'Dikirim', 'Selesai'], true);
                $trkIndex = $trkIndex === false ? 0 : $trkIndex;
                $trkLabels = ['Pesanan diterima', 'Disiapkan', 'Dikirim', 'Sampai'];
                $trkMsgs = ['Menunggu konfirmasi dari toko.', 'Pesananmu sedang dibuat.', 'Kurir ' . $courierLabel . ' sedang menuju ' . $order->address . '.'];
            ?>
            <ol class="trk" aria-label="Status pengiriman">
                <?php $__currentLoopData = $trkLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="<?php echo e($k < $trkIndex ? 'd' : ($k == $trkIndex ? 'c' : '')); ?>"><i></i><?php echo e($l); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ol>
            <small><?php echo e($trkMsgs[$trkIndex] ?? ''); ?></small>
        <?php else: ?>
            <small><?php echo e($order->status === 'Baru' ? 'Menunggu konfirmasi dari toko.' : ($order->status === 'Diproses' ? 'Pesananmu sedang dibuat.' : 'Siap diambil. Tunjukkan kode ' . $order->code . ' ke kasir.')); ?></small>
        <?php endif; ?>
    <?php endif; ?>
    <?php if($order->cancel_reason): ?>
    <small style="color:#c0392b">Alasan pembatalan: <?php echo e($order->cancel_reason); ?></small>
    <?php endif; ?>
    <?php if(!empty($admin) && $order->nextStatus()): ?>
    <div class="acts">
        <form method="POST" action="<?php echo e(route('admin.orders.status', $order)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
            <input type="hidden" name="status" value="<?php echo e($order->nextStatus()); ?>">
            <button type="submit">Tandai <?php echo e($order->nextStatus()); ?></button>
        </form>
        <?php if(in_array($order->status, ['Baru', 'Diproses'], true)): ?>
        <a href="<?php echo e(route('admin.orders.show', $order)); ?>"><button type="button" class="g">Batalkan</button></a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    <?php if(empty($admin)): ?>
    <div class="acts"><a href="<?php echo e(route('orders.show', $order)); ?>"><button type="button" class="g">Lacak / Detail</button></a></div>
    <?php endif; ?>
</div>
<?php /**PATH C:\SEMESTER 5\ChizCuit-Laravel\resources\views/partials/order-card.blade.php ENDPATH**/ ?>