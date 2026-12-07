<?php $__env->startSection('title', 'ChizCuit Order'); ?>

<?php $__env->startSection('content'); ?>
<header class="oh">
    <b style="padding-left:6px">ChizCuit</b>
    <button type="button" onclick="var q=document.getElementById('q');q.hidden=!q.hidden;if(!q.hidden)q.focus();" aria-label="Cari menu">🔍</button>
    <button type="button" onclick="document.getElementById('navPop').classList.add('on')" aria-label="Menu">☰</button>
</header>
<main class="cw">
    <div style="text-align:center"><img class="lg" src="<?php echo e(asset('images/logo.jpg')); ?>" alt="ChizCuit" style="width:200px"></div>
    <button class="sc outletBtn" type="button" onclick="document.getElementById('outletPop').classList.add('on')" style="margin:0;text-align:left" aria-label="Lihat alamat dan jam buka ChizCuit">
        <div style="flex:1"><b>ChizCuit</b><br><span data-shop-status class="<?php echo e($statusClass ?? ($isOpen ? ($closingSoon ? 'soon' : 'open') : 'shut')); ?>">● <?php echo e($statusLabel ?? shop_status_label()); ?></span></div>
        <span aria-hidden="true">›</span>
    </button>
    <div class="closed" data-closed-banner <?php if($isOpen): ?> style="display:none" <?php endif; ?>>Toko sedang tutup (buka pukul 10.00-18.00). Kamu tetap bisa <b>pre-order</b>: pesan sekarang dan pilih rentang jam <?php echo e($mode === 'Delivery' ? 'pengantaran' : 'pengambilan'); ?> untuk besok.</div>
    <div class="tp">
        <div class="tr"><span>Tipe Pemesanan</span><button type="button" class="chip" onclick="document.getElementById('modePop').classList.add('on')"><?php echo e($mode ? ($mode === 'Pickup' ? 'Ambil di Outlet' : 'Pesan Antar') : 'Pilih tipe'); ?> ⌄</button></div>
        <button type="button" class="tr2" onclick="document.getElementById('timePop').classList.add('on')">
            <span aria-hidden="true"><?php echo e($mode === 'Delivery' ? '🛵' : '🛍️'); ?></span>
            <span style="flex:1"><?php echo e(time_label($mode, $timeSlot ?? 'Sekarang')); ?></span>
            <span>⌄</span>
        </button>
    </div>
    <form method="GET" action="<?php echo e(route('menus.index')); ?>">
        <input class="search" id="q" type="search" name="q" placeholder="Cari menu..." value="<?php echo e($q); ?>" aria-label="Cari menu" style="margin-top:6px" <?php if(!$q): ?> hidden <?php endif; ?>>
        <input type="hidden" name="category" value="<?php echo e($category); ?>">
    </form>
    <div class="tb2">
        <select class="catdd" aria-label="Pilih bagian menu" onchange="document.getElementById(this.value==='rec'?'sec-rec':'sec-food').scrollIntoView({behavior:'smooth'})">
            <option value="rec">Menu Rekomendasi</option>
            <option value="food">Makanan</option>
        </select>
        <div class="sc2" id="menuTabs">
            <button type="button" data-target="sec-rec" aria-pressed="true">Menu Rekomendasi</button>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <button type="button" data-target="sec-<?php echo e(\Illuminate\Support\Str::slug($cat)); ?>" aria-pressed="false"><?php echo e($cat); ?></button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <div id="list">
        <?php if($menus->isEmpty()): ?>
        <p class="empty">Menu tidak ditemukan. Coba kata kunci lain.</p>
        <?php else: ?>
            <?php if(!$q): ?>
            <section class="sec" id="sec-rec">
                <h3>Menu Rekomendasi</h3>
                <div class="car">
                    <?php $__currentLoopData = $recommended; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="rc <?php echo e($menu->is_available ? '' : 'off'); ?>">
                        <?php echo $__env->make('partials.menu-pic', ['menu' => $menu], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <b><?php echo e($menu->name); ?></b>
                        <span class="price"><?php echo e(rupiah($menu->price)); ?></span>
                        <?php echo $__env->make('partials.menu-qty', ['menu' => $menu, 'cart' => $cart], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>
            <?php endif; ?>
            <div class="lab" id="sec-food">Makanan</div>
            <?php $__currentLoopData = $menusByCategory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat => $catMenus): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <section class="sec" id="sec-<?php echo e(\Illuminate\Support\Str::slug($cat)); ?>">
                <h3><?php echo e($cat); ?></h3>
                <?php $__currentLoopData = $catMenus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="li <?php echo e($menu->is_available ? '' : 'off'); ?>">
                    <?php echo $__env->make('partials.menu-pic', ['menu' => $menu], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <div class="tx">
                        <b><?php echo e($menu->name); ?></b>
                        <small><?php echo e($menu->description); ?></small>
                        <div class="row"><span class="price"><?php echo e(rupiah($menu->price)); ?></span>
                        <?php echo $__env->make('partials.menu-qty', ['menu' => $menu, 'cart' => $cart], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </section>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
    </div>
</main>
<a class="cartbar" href="<?php echo e(route('cart.index')); ?>" <?php if(!$cartCount): ?> hidden <?php endif; ?>><span><?php echo e($cartCount); ?> item · <?php echo e($mode === 'Delivery' ? 'Pesan Antar' : 'Ambil di Outlet'); ?></span><span>Lihat keranjang · <?php echo e(rupiah($cartSubtotal)); ?></span></a>

<div class="ov" id="outletPop">
    <div class="bs" role="dialog" aria-modal="true" aria-label="Outlet Info">
        <div class="hd2"><h3>Outlet Info</h3><button class="x" type="button" onclick="document.getElementById('outletPop').classList.remove('on')" aria-label="Tutup">×</button></div>
        <div style="text-align:left">
            <b style="font-size:20px">ChizCuit Pamulang</b>
            <p style="color:var(--mut);font-weight:500;margin:10px 0 2px;line-height:1.55">📍 Jl. Melati Raya No. 18, Pamulang Barat, Kec. Pamulang,<br>Kota Tangerang Selatan, Banten 15417, Indonesia</p>
            <h4 style="margin:18px 0 4px;font-size:17px">Jam Operasional</h4>
            <?php $todayIdx = (\Carbon\Carbon::now('Asia/Jakarta')->dayOfWeek + 6) % 7; ?>
            <?php $__currentLoopData = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="orow<?php echo e($i == $todayIdx ? ' today' : ''); ?>"><span><?php echo e(strtoupper($day)); ?></span><span>10:00 - 18:00</span></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>
<div class="ov" id="navPop">
    <div class="bs" role="dialog" aria-modal="true" aria-label="Menu">
        <div class="hd2"><h3>Menu</h3><button class="x" type="button" onclick="document.getElementById('navPop').classList.remove('on')" aria-label="Tutup">×</button></div>
        <a class="opt" href="<?php echo e(route('orders.index')); ?>">Order History</a>
        <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?><button class="opt" type="submit">Keluar</button></form>
    </div>
</div>

<div class="ov" id="modePop">
    <div class="bs" role="dialog" aria-modal="true" aria-label="Tipe Pemesanan">
        <div class="hd2"><h3>Tipe Pemesanan</h3><button class="x" type="button" onclick="document.getElementById('modePop').classList.remove('on')" aria-label="Tutup">×</button></div>
        <form method="POST" action="<?php echo e(route('cart.mode')); ?>"><?php echo csrf_field(); ?>
            <button class="opt" type="submit" name="mode" value="Pickup" aria-pressed="<?php echo e($mode === 'Pickup' ? 'true' : 'false'); ?>">🛍️ Ambil di Outlet <?php if($mode === 'Pickup'): ?><span class="ck">✓</span><?php endif; ?></button>
        </form>
        <form method="POST" action="<?php echo e(route('cart.mode')); ?>"><?php echo csrf_field(); ?>
            <button class="opt" type="submit" name="mode" value="Delivery" aria-pressed="<?php echo e($mode === 'Delivery' ? 'true' : 'false'); ?>">🛵 Pesan Antar <?php if($mode === 'Delivery'): ?><span class="ck">✓</span><?php endif; ?></button>
        </form>
    </div>
</div>
<div class="ov" id="timePop">
    <div class="bs" role="dialog" aria-modal="true" aria-label="Jam <?php echo e($mode === 'Delivery' ? 'pengantaran' : 'pengambilan'); ?>">
        <div class="hd2"><h3>Jam <?php echo e($mode === 'Delivery' ? 'pengantaran' : 'pengambilan'); ?></h3><button class="x" type="button" onclick="document.getElementById('timePop').classList.remove('on')" aria-label="Tutup">×</button></div>
        <form method="POST" action="<?php echo e(route('time.set')); ?>"><?php echo csrf_field(); ?>
            <label>Waktu <?php echo e($mode === 'Delivery' ? 'pengantaran' : 'pengambilan'); ?></label>
            <div class="opt" style="display:block;border:0;padding:0;margin:0">
                <?php $__currentLoopData = config('chizcuit.time_slots'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $slotEnd = $slot === 'Sekarang' ? null : (int) explode('.', explode('-', $slot)[1])[0];
                    // Slot yang sudah lewat otomatis tidak bisa diklik (disabled), tapi tetap tampil di daftar.
                    $slotDisabled = is_slot_passed($slot);
                ?>
                <label class="opt" style="margin-bottom:10px" data-slot="<?php echo e($slot); ?>" data-slot-end="<?php echo e($slotEnd ?? ''); ?>">
                    <input type="radio" name="time_slot" value="<?php echo e($slot); ?>" <?php echo e(($timeSlot ?? 'Sekarang') === $slot ? 'checked' : ''); ?> <?php echo e($slotDisabled ? 'disabled' : ''); ?>>
                    <?php echo e($slot === 'Sekarang' ? ($mode === 'Delivery' ? 'Antar sekarang' : 'Ambil sekarang') : $slot); ?>

                    <?php if(($timeSlot ?? 'Sekarang') === $slot): ?><span class="ck">✓</span><?php endif; ?>
                </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <button class="cta" type="submit">Simpan jam</button>
        </form>
    </div>
</div>
<script>
// Garis pink di bawah tab menu mengikuti klik & scroll (prototipe: aria-pressed).
(function(){
  var tabs=document.querySelectorAll('#menuTabs button');
  function setActive(id){
    tabs.forEach(function(b){ b.setAttribute('aria-pressed', b.dataset.target===id ? 'true' : 'false'); });
  }
  tabs.forEach(function(b){
    b.addEventListener('click', function(){
      setActive(b.dataset.target);
      var el=document.getElementById(b.dataset.target);
      if(el) el.scrollIntoView({behavior:'smooth'});
    });
  });
  var sections=Array.from(tabs).map(function(b){ return document.getElementById(b.dataset.target); }).filter(Boolean);
  if('IntersectionObserver' in window && sections.length){
    var obs=new IntersectionObserver(function(entries){
      entries.forEach(function(e){ if(e.isIntersecting) setActive(e.target.id); });
    }, {rootMargin:'-120px 0px -60% 0px'});
    sections.forEach(function(s){ obs.observe(s); });
  }
  // Popup jam: slot yang sudah lewat otomatis tidak bisa diklik, memakai jam browser.
  // "Sekarang" tidak bisa diklik kalau toko tutup (< 10.00 atau >= 18.00).
  // Kalau sudah >= 18.00, semua slot untuk besok jadi tidak ada yang lewat.
  var timePop=document.getElementById('timePop');
  if(timePop){
    function refreshSlots(){
      var now=new Date(), nowHour=now.getHours(), closed = nowHour < 10 || nowHour >= 18;
      timePop.querySelectorAll('[data-slot]').forEach(function(label){
        var input=label.querySelector('input[name="time_slot"]');
        if(!input) return;
        var end=parseInt(label.dataset.slotEnd || '', 10);
        if(label.dataset.slot==='Sekarang'){ input.disabled = closed; }
        else if(!isNaN(end)){ input.disabled = !closed && end <= nowHour; }
      });
      var checked=timePop.querySelector('input[name="time_slot"]:checked');
      if(checked && checked.disabled){
        checked.checked=false;
        var first=timePop.querySelector('input[name="time_slot"]:not(:disabled)');
        if(first) first.checked=true;
      }
    }
    refreshSlots(); setInterval(refreshSlots, 30000);
  }
})();
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\SEMESTER 5\ChizCuit-Laravel\resources\views/menus/index.blade.php ENDPATH**/ ?>