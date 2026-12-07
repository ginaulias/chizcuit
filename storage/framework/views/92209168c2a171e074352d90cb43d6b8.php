<?php $__env->startSection('title', 'Keranjang — ChizCuit Order'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $modeLabel = $mode === 'Delivery' ? 'Pesan Antar' : 'Ambil di Outlet';
    $isCheckout = !empty($checkout);
    $courier = old('courier', 'Grab');
    $fee = $mode === 'Delivery' ? (config('chizcuit.delivery_fees')[$courier] ?? 0) : 0;
    $payOptions = $mode === 'Delivery' ? ['QRIS', 'Transfer'] : ['QRIS', 'Transfer', 'Bayar di kasir'];
?>
<div class="ov on">
    <div class="sheet" role="dialog" aria-modal="true" aria-label="Keranjang">
        <div class="sh"><h3><?php echo e($isCheckout ? 'Checkout · ' . $modeLabel : 'Keranjang · ' . $modeLabel); ?></h3><a class="x" href="<?php echo e(route('menus.index')); ?>" aria-label="Tutup">×</a></div>
        <?php if(empty($items)): ?>
        <div class="sb"><p class="empty">Keranjang masih kosong.</p></div>
        <div class="sf"><a class="cta" href="<?php echo e(route('menus.index')); ?>" style="display:block;text-align:center">Lihat Menu</a></div>
        <?php elseif(!$isCheckout): ?>
        <div class="sb">
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="ci">
                <div><?php echo e($item['menu']->name); ?><br><small><?php echo e(rupiah($item['menu']->price)); ?></small></div>
                <div class="qty">
                    <form method="POST" action="<?php echo e(route('cart.update', $item['menu'])); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                        <input type="hidden" name="qty" value="<?php echo e($item['qty'] - 1); ?>">
                        <button type="submit" aria-label="Kurangi">−</button>
                    </form>
                    <span><?php echo e($item['qty']); ?></span>
                    <form method="POST" action="<?php echo e(route('cart.add', $item['menu'])); ?>"><?php echo csrf_field(); ?>
                        <button type="submit" aria-label="Tambah">+</button>
                    </form>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="sf">
            <div class="sum t"><span>Subtotal</span><span><?php echo e(rupiah($subtotal)); ?></span></div>
            <a class="cta" href="<?php echo e(route('checkout.show')); ?>" style="display:block;text-align:center">Lanjut checkout</a>
        </div>
        <?php else: ?>
        <form method="POST" action="<?php echo e(route('checkout.store')); ?>" style="display:flex;flex-direction:column;flex:1;min-height:0">
            <?php echo csrf_field(); ?>
            <div class="sb">
                <?php if($errors->any()): ?>
                <p role="alert" style="color:#c0392b;font-size:13px;margin-top:6px"><?php echo e($errors->first()); ?></p>
                <?php endif; ?>
                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="ci">
                    <div><?php echo e($item['menu']->name); ?><br><small><?php echo e(rupiah($item['menu']->price)); ?></small></div>
                    <span><?php echo e($item['qty']); ?>×</span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <label for="customer_name">Nama</label>
                <input class="f" type="text" id="customer_name" name="customer_name" value="<?php echo e(old('customer_name', auth()->user()->name ?? '')); ?>" required>
                <?php $__errorArgs = ['customer_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="err-text"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <label for="phone">No. WhatsApp</label>
                <input class="f" type="tel" id="phone" name="phone" value="<?php echo e(old('phone', auth()->user()->phone ?? '')); ?>" inputmode="tel" placeholder="08xxxxxxxxxx" required>
                <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="err-text"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <div class="demo" style="margin-top:12px;background:var(--yell);border-radius:12px;padding:10px 14px;font-size:13px">
                    <?php echo e($mode === 'Delivery' ? '🛵 Pesan Antar' : '🛍️ Ambil di Outlet'); ?> · <?php echo e(time_label($mode, old('time_slot', $timeSlot ?? 'Sekarang'))); ?>

                    <a href="<?php echo e(route('menus.index')); ?>" style="color:#d4558a;font-weight:700">Ubah jam</a>
                </div>
                <input type="hidden" name="time_slot" value="<?php echo e(old('time_slot', $timeSlot ?? 'Sekarang')); ?>">
                <?php $__errorArgs = ['time_slot'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="err-text"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <?php if($mode === 'Delivery'): ?>
                <label>Kurir pengantaran</label>
                <div class="cr">
                    <?php $__currentLoopData = ['Grab' => 'GrabExpress', 'Gojek' => 'GoSend']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label>
                        <input type="radio" name="courier" value="<?php echo e($c); ?>" <?php echo e($courier === $c ? 'checked' : ''); ?>>
                        <?php echo e($label); ?><br><small><?php echo e(rupiah(config('chizcuit.delivery_fees')[$c])); ?></small>
                    </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <?php $__errorArgs = ['courier'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="err-text"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <label for="address">Alamat pengantaran</label>
                <textarea class="f" id="address" name="address" rows="3" placeholder="Jalan, nomor rumah, patokan"><?php echo e(old('address')); ?></textarea>
                <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="err-text"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <?php endif; ?>
                <label for="note">Catatan (opsional)</label>
                <input class="f" type="text" id="note" name="note" value="<?php echo e(old('note')); ?>">
                <label>Pembayaran</label>
                <div class="pay">
                    <?php $__currentLoopData = $payOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pay): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label>
                        <input type="radio" name="payment_method" value="<?php echo e($pay); ?>" <?php echo e(old('payment_method', 'QRIS') === $pay ? 'checked' : ''); ?>>
                        <?php echo e($pay); ?>

                    </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <?php $__errorArgs = ['payment_method'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="err-text"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="sf">
                <div class="sum"><span>Subtotal</span><span><?php echo e(rupiah($subtotal)); ?></span></div>
                <div class="sum"><span>Pajak 10%</span><span><?php echo e(rupiah($tax)); ?></span></div>
                <?php if($fee): ?>
                <div class="sum"><span>Ongkir <?php echo e(config('chizcuit.courier_labels')[$courier] ?? $courier); ?></span><span><?php echo e(rupiah($fee)); ?></span></div>
                <?php endif; ?>
                <div class="sum t"><span>Total</span><span><?php echo e(rupiah($subtotal + $tax + $fee)); ?></span></div>
                <button class="cta" type="submit">Buat pesanan</button>
            </div>
        </form>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\SEMESTER 5\ChizCuit-Laravel\resources\views/cart/index.blade.php ENDPATH**/ ?>