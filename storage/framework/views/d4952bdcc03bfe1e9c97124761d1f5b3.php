<?php $__env->startSection('admin-content'); ?>
<?php
    $monthNames = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $monthLabel = $monthNames[(int) substr($month, 5, 2) - 1] . ' ' . substr($month, 0, 4);
?>
<h2>Laporan Keuangan Bulanan</h2>
<div class="rp">
    <form method="GET" action="<?php echo e(route('admin.reports.index')); ?>">
        <label for="month" style="margin-top:0">Pilih bulan</label>
        <select class="f" id="month" name="month" style="max-width:240px" onchange="this.form.submit()">
            <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($m); ?>" <?php echo e($month === $m ? 'selected' : ''); ?>><?php echo e($monthNames[(int) substr($m, 5, 2) - 1]); ?> <?php echo e(substr($m, 0, 4)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </form>
    <div class="stats">
        <div class="st"><b><?php echo e($count); ?></b><span>Pesanan selesai</span></div>
        <div class="st"><b><?php echo e(rupiah($sales)); ?></b><span>Penjualan</span></div>
        <div class="st"><b><?php echo e(rupiah($tax)); ?></b><span>Pajak 10%</span></div>
        <div class="st"><b><?php echo e(rupiah($deliveryFee)); ?></b><span>Ongkir</span></div>
        <div class="st"><b><?php echo e(rupiah($revenue)); ?></b><span>Total pendapatan</span></div>
    </div>
    <div class="wx">
        <?php if($orders->isEmpty()): ?>
        <p class="empty" style="padding:20px 0">Tidak ada pesanan selesai pada bulan ini.</p>
        <?php else: ?>
        <table class="tbl">
            <thead><tr><th>Tanggal</th><th>ID</th><th>Pelanggan</th><th>Tipe</th><th>Bayar</th><th class="n">Subtotal</th><th class="n">Pajak</th><th class="n">Ongkir</th><th class="n">Total</th></tr></thead>
            <tbody>
                <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr><td><?php echo e($o->created_at->format('d/m/Y')); ?></td><td><?php echo e($o->code); ?></td><td><?php echo e($o->customer_name); ?></td><td><?php echo e($o->typeLabel()); ?></td><td><?php echo e($o->payment_method); ?></td><td class="n"><?php echo e(rupiah($o->subtotal)); ?></td><td class="n"><?php echo e(rupiah($o->tax)); ?></td><td class="n"><?php echo e(rupiah($o->delivery_fee)); ?></td><td class="n"><?php echo e(rupiah($o->total)); ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
            <tfoot><tr><td colspan="5">Total <?php echo e($monthLabel); ?></td><td class="n"><?php echo e(rupiah($sales)); ?></td><td class="n"><?php echo e(rupiah($tax)); ?></td><td class="n"><?php echo e(rupiah($deliveryFee)); ?></td><td class="n"><?php echo e(rupiah($revenue)); ?></td></tr></tfoot>
        </table>
        <?php endif; ?>
    </div>
    <?php if($recent->count()): ?>
    <p style="font-size:13px;color:var(--mut);margin:4px 0 8px">Sekilas <?php echo e($recent->count()); ?> transaksi terakhir bulan ini:</p>
    <?php $__currentLoopData = $recent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="ci">
        <div><?php echo e($o->code); ?> · <?php echo e($o->customer_name); ?><br><small><?php echo e($o->created_at->format('d/m/Y')); ?> <?php echo e($o->created_at->format('H.i')); ?> · <?php echo e($o->typeLabel()); ?> · <?php echo e($o->payment_method); ?></small></div>
        <b><?php echo e(rupiah($o->total)); ?></b>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
    <a class="opt" href="<?php echo e(route('admin.reports.print', ['month' => $month])); ?>" target="_blank" style="display:flex;justify-content:center;align-items:center;gap:10px;width:100%;padding:15px;border:1.5px solid var(--line);border-radius:14px;margin:10px 0;font-weight:700" <?php if(!$orders->count()): ?> aria-disabled="true" style="display:flex;justify-content:center;align-items:center;gap:10px;width:100%;padding:15px;border:1.5px solid var(--line);border-radius:14px;margin:10px 0;font-weight:700;opacity:.4" <?php endif; ?>>📄 Cetak Laporan (PDF)</a>
    <a class="opt" href="<?php echo e(route('admin.reports.csv', ['month' => $month])); ?>" style="display:flex;justify-content:center;align-items:center;gap:10px;width:100%;padding:15px;border:1.5px solid var(--line);border-radius:14px;margin-bottom:10px;font-weight:700" <?php if(!$orders->count()): ?> aria-disabled="true" style="display:flex;justify-content:center;align-items:center;gap:10px;width:100%;padding:15px;border:1.5px solid var(--line);border-radius:14px;margin-bottom:10px;font-weight:700;opacity:.4" <?php endif; ?>>📊 Cetak Laporan (Excel)</a>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\SEMESTER 5\ChizCuit-Laravel\resources\views/admin/reports/index.blade.php ENDPATH**/ ?>