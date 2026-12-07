<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?php echo $__env->yieldContent('title', 'ChizCuit Order'); ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cookie&family=Quicksand:wght@500;600;700&display=swap" rel="stylesheet">
<style>

:root{color-scheme:light;--bg:#f7f6f1;--card:#fff;--ink:#4a2f27;--mut:#8a7068;--pink:#e98fb4;--pinkl:#fbe3ec;--yel:#f3c96b;--yell:#fdf1d2;--line:#eadfd6;--r:16px;box-sizing:border-box;padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px)}

*{box-sizing:border-box;margin:0}html{scroll-padding-top:env(safe-area-inset-top,0px)}
body{background:var(--bg);color:var(--ink);font-family:Quicksand,system-ui,sans-serif;font-weight:600;min-height:100vh}
button,input,select,textarea{font:inherit;color:inherit}button{cursor:pointer;border:0;background:none}
:focus-visible{outline:3px solid var(--pink);outline-offset:2px}
.wrap{max-width:980px;margin:0 auto;padding:0 16px}
.hero{text-align:center;padding:18px 16px 8px}
.hero img{width:min(260px,62vw);mix-blend-mode:multiply}

.info{display:flex;flex-wrap:wrap;gap:8px 16px;justify-content:center;color:var(--mut);font-size:14px;margin-top:4px}
.open{color:#2e9e62}
.mode{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;background:var(--card);border:1px solid var(--line);border-radius:999px;padding:5px;margin:14px 0}
.mode button{padding:10px 6px;border-radius:999px;font-weight:700;font-size:14px;color:var(--mut)}
.mode button[aria-pressed=true]{background:var(--pink);color:#fff}
.bar{position:sticky;top:env(safe-area-inset-top,0px);z-index:5;background:var(--bg);padding:8px 0;border-bottom:1px solid var(--line)}
.search{width:100%;padding:12px 16px;border-radius:999px;border:1px solid var(--line);background:var(--card);margin-bottom:8px}
.tabs{display:flex;gap:8px;overflow-x:auto;scrollbar-width:none;padding-bottom:2px}
.tabs button{flex:none;padding:8px 16px;border-radius:999px;border:1px solid var(--line);background:var(--card);font-size:14px}
.tabs button[aria-pressed=true]{background:var(--yel);border-color:var(--yel);color:#4a2f27;font-weight:700}
h2{font-family:Cookie,cursive;font-weight:400;font-size:34px;color:var(--pink);margin:22px 0 8px}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:12px}
.item{display:flex;gap:12px;background:var(--card);border:1px solid var(--line);border-radius:var(--r);padding:12px;align-items:stretch}
.pic{flex:none;width:86px;height:86px;border-radius:14px;display:grid;place-items:center;font-size:42px}
.b1{background:var(--pinkl)}.b2{background:var(--yell)}
.txt{flex:1;display:flex;flex-direction:column;min-width:0}
.txt b{font-size:16px}.txt small{color:var(--mut);font-size:13px;line-height:1.35;margin:2px 0 6px}
.row{margin-top:auto;display:flex;justify-content:space-between;align-items:center;gap:8px}
.price{font-weight:700}
.add{background:var(--pink);color:#fff;border-radius:999px;padding:7px 16px;font-weight:700;font-size:14px}
.qty{display:flex;align-items:center;gap:10px}
.qty button{width:30px;height:30px;border-radius:50%;background:var(--pinkl);font-weight:700;font-size:18px;line-height:1}
.tag{font-size:11px;background:var(--yell);border-radius:6px;padding:1px 6px;margin-left:6px}
.empty{text-align:center;color:var(--mut);padding:40px 0}
.foot{text-align:center;color:var(--mut);font-size:13px;padding:30px 16px 110px}
.cartbar{position:fixed;left:50%;transform:translateX(-50%);bottom:calc(14px + env(safe-area-inset-bottom,0px));width:min(560px,calc(100% - 24px));background:var(--ink);color:var(--bg);border-radius:999px;padding:14px 22px;display:flex;justify-content:space-between;font-weight:700;z-index:6;box-shadow:0 6px 20px rgba(74,47,39,.3)}
.cartbar[hidden]{display:none}
.ov{position:fixed;inset:0;background:rgba(40,25,20,.5);z-index:10;display:none}.ov.on{display:flex;align-items:center;justify-content:center}
.sheet{position:relative;left:auto;right:auto;top:auto;bottom:auto;width:min(440px,calc(100% - 24px));max-height:90vh;border-radius:22px;margin:auto;background:var(--bg);display:flex;flex-direction:column;padding-top:env(safe-area-inset-top,0px)}
@media(max-width:640px){.sheet{width:calc(100% - 24px);border-radius:22px}}
.sh{display:flex;justify-content:space-between;align-items:center;padding:16px 18px;border-bottom:1px solid var(--line)}
.sh h3{font-size:19px}.x{font-size:26px;padding:0 6px}
.sb{flex:1;overflow:auto;padding:14px 18px}
.ci{display:flex;justify-content:space-between;gap:10px;align-items:center;padding:10px 0;border-bottom:1px dashed var(--line)}
.ci div:first-child{flex:1}.ci small{color:var(--mut)}
label{display:block;font-size:13px;color:var(--mut);margin:12px 0 4px}
.f{width:100%;padding:11px 14px;border-radius:12px;border:1px solid var(--line);background:var(--card)}
.pay{display:grid;grid-template-columns:repeat(3,1fr);gap:8px}
.pay button{padding:10px 4px;border-radius:12px;border:1px solid var(--line);background:var(--card);font-size:13px}
.pay button[aria-pressed=true]{border-color:var(--pink);background:var(--pinkl);font-weight:700}
.sf{padding:14px 18px calc(14px + env(safe-area-inset-bottom,0px));border-top:1px solid var(--line);background:var(--card)}
.sum{display:flex;justify-content:space-between;font-size:14px;color:var(--mut);margin-bottom:4px}
.sum.t{color:var(--ink);font-size:17px;font-weight:700;margin:6px 0 12px}
.cta{width:100%;background:var(--pink);color:#fff;padding:14px;border-radius:999px;font-weight:700;font-size:16px}
.cta:disabled{opacity:.45}
.ok{text-align:center;padding:40px 10px}.ok .e{font-size:64px}.ok h3{font-family:Cookie,cursive;font-weight:400;font-size:40px;color:var(--pink)}
.ok p{color:var(--mut);margin:8px 0}.code{display:inline-block;background:var(--yell);border-radius:12px;padding:8px 18px;font-weight:700;font-size:22px;margin:10px 0}
@media(prefers-reduced-motion:no-preference){.sheet{animation:in .25s ease-out}@keyframes in{from{transform:translateY(24px);opacity:0}}}

.login{max-width:400px;margin:0 auto;padding:10px 20px 40px}.login .hero img{width:min(240px,60vw)}
.lc{background:var(--card);border:1px solid var(--line);border-radius:20px;padding:20px}
.lc h1{font-family:Cookie,cursive;font-weight:400;font-size:36px;color:var(--pink);text-align:center}
.demo{margin-top:14px;font-size:13px;color:var(--mut);background:var(--yell);border-radius:12px;padding:10px 14px;line-height:1.6}
.top{display:flex;justify-content:space-between;align-items:center;padding:8px 16px;max-width:980px;margin:0 auto}
.top img{height:54px;mix-blend-mode:multiply}.top .u{font-size:14px;display:flex;gap:10px;align-items:center}
.top .u button{color:var(--pink);font-weight:700}
.sel{appearance:none;-webkit-appearance:none;width:100%;padding:12px 40px 12px 18px;border-radius:999px;border:2px solid var(--pink);background:var(--card) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='9'%3E%3Cpath d='M1 1l6 6 6-6' fill='none' stroke='%23e98fb4' stroke-width='2'/%3E%3C/svg%3E") no-repeat right 16px center;font-weight:700}
.nav{display:flex;gap:8px;margin:10px 0}.nav button{flex:1;padding:10px;border-radius:999px;border:1px solid var(--line);background:var(--card)}.nav button[aria-pressed=true]{background:var(--pink);color:#fff;border-color:var(--pink)}
.badge{display:inline-block;font-size:12px;border-radius:999px;padding:2px 10px;background:var(--yell);font-weight:700}
.b-Selesai{background:#d4f3e0;color:#1f7a4a}.b-Dibatalkan{background:#fbd9d9;color:#a33}.b-Baru{background:var(--pinkl)}
.oc{background:var(--card);border:1px solid var(--line);border-radius:var(--r);padding:14px;margin-bottom:10px}
.oc .hd{display:flex;justify-content:space-between;gap:8px;align-items:center;margin-bottom:6px}.oc small{color:var(--mut);display:block;line-height:1.5}
.acts{display:flex;gap:8px;margin-top:10px;flex-wrap:wrap}.acts button{padding:8px 14px;border-radius:999px;background:var(--pink);color:#fff;font-size:13px;font-weight:700}.acts .g{background:var(--pinkl);color:var(--ink)}
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:10px;margin:10px 0}.st{background:var(--card);border:1px solid var(--line);border-radius:var(--r);padding:14px}.st b{font-size:22px;display:block}.st span{color:var(--mut);font-size:13px}
.ar{display:flex;gap:8px;align-items:center;background:var(--card);border:1px solid var(--line);border-radius:12px;padding:10px;margin-bottom:8px;flex-wrap:wrap}.ar .nm{flex:1;min-width:130px}.ar input[type=number]{width:110px;padding:7px 10px;border-radius:10px;border:1px solid var(--line);background:var(--bg)}
.nf{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:8px;margin:10px 0}
.cr{display:grid;grid-template-columns:1fr 1fr;gap:8px}.cr button{padding:12px 6px;border-radius:12px;border:1px solid var(--line);background:var(--card);font-size:14px}.cr button[aria-pressed=true]{border-color:var(--pink);background:var(--pinkl);font-weight:700}


.cw{max-width:640px;margin:0 auto;padding:0 16px}
.oh{position:sticky;top:env(safe-area-inset-top,0px);z-index:7;background:var(--card);display:flex;align-items:center;gap:4px;padding:10px 14px;border-bottom:1px solid var(--line)}
.oh b{flex:1;font-size:18px}.oh button{font-size:22px;padding:4px 8px}
.land{max-width:480px;margin:0 auto;padding:16px 20px 30px;text-align:center}.land h4{font-size:17px;margin:6px 0}
.lt{display:flex;justify-content:flex-end;gap:16px;font-size:14px}.lt button{color:#d4558a;font-weight:700}
.lg{width:min(280px,66vw);mix-blend-mode:multiply;margin:6px auto;display:block}
.sc{display:flex;align-items:center;gap:14px;background:var(--card);border-radius:16px;padding:14px 18px;box-shadow:0 2px 12px rgba(74,47,39,.1);text-align:left;margin:10px 0 24px}
.sc img{width:72px;mix-blend-mode:multiply}.sc b{flex:1;font-size:18px}.open{color:#2e9e62;font-size:14px}
.steps{display:flex;justify-content:center;align-items:center;gap:14px;margin:14px 0 26px;font-size:14px}.steps .ic{font-size:36px;display:block;background:var(--pinkl);border-radius:20px;padding:10px 14px;margin-bottom:6px}
.big{display:block;width:100%;padding:16px;border-radius:14px;border:1.5px solid var(--line);background:var(--card);font-weight:700;font-size:17px;margin-bottom:12px}.big:hover{border-color:var(--pink)}
.tp{background:var(--card);border:1px solid var(--line);border-radius:16px;margin:12px 0;overflow:hidden}
.tr{display:flex;justify-content:space-between;align-items:center;padding:14px 16px}
.chip{border:1px solid var(--line);border-radius:10px;padding:8px 14px;font-weight:700;font-size:14px}
.tr2{display:flex;gap:12px;align-items:center;width:100%;padding:14px 16px;border-top:1px solid var(--line);text-align:left;font-weight:700;font-size:15px}
.pts{padding:12px 16px;background:var(--yell);font-size:14px}.pts b{color:#c77a12}
.tb2{position:sticky;top:calc(53px + env(safe-area-inset-top,0px));z-index:6;background:var(--card);display:flex;border-bottom:1px solid var(--line);margin:0 -16px;padding:0 16px}
.tb2 .cg{color:#d4558a;font-weight:700;padding:14px 12px 14px 0;border-right:2px solid var(--line);margin-right:6px;white-space:nowrap}
.sc2{display:flex;overflow-x:auto;scrollbar-width:none}.sc2 button{flex:none;padding:14px;font-weight:600;border-bottom:3px solid transparent}
.sc2 button[aria-pressed=true]{border-color:var(--pink);font-weight:700}
.sec{scroll-margin-top:120px}.sec h3{font-size:19px;margin:20px 0 6px}
.lab{display:flex;align-items:center;gap:12px;color:var(--mut);margin-top:18px}.lab:after{content:"";flex:1;height:1px;background:var(--line)}
.car{display:flex;gap:12px;overflow-x:auto;padding:4px 2px 10px;scrollbar-width:none}
.rc{flex:none;width:150px;background:var(--card);border-radius:14px;padding:10px;box-shadow:0 1px 8px rgba(74,47,39,.1);display:flex;flex-direction:column;gap:6px}
.rc img{width:100%;aspect-ratio:1;border-radius:12px;object-fit:cover}.rc b{font-size:14px;line-height:1.3;min-height:36px}.rc .tam{width:100%}
.li{display:flex;gap:14px;padding:16px 0;border-bottom:2px solid var(--line)}
.li>img{flex:none;width:84px;height:84px;border-radius:14px;object-fit:cover}
.li .tx{flex:1;min-width:0;display:flex;flex-direction:column;gap:4px}.li b{font-size:16px}
.li small{color:var(--mut);font-weight:500;font-size:13px;line-height:1.4;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.off{opacity:.5}.sold{color:#c0392b;font-size:13px;font-weight:700}
.tam{border:1.5px solid var(--pink);color:#d4558a;border-radius:10px;padding:7px 20px;font-weight:700;font-size:14px;background:var(--card)}
.up{position:fixed;right:16px;bottom:calc(84px + env(safe-area-inset-bottom,0px));width:48px;height:48px;border-radius:50%;background:#6b7385;color:#fff;font-size:24px;z-index:5;box-shadow:0 4px 12px rgba(0,0,0,.25)}.up[hidden]{display:none}
.bs{position:absolute;left:0;right:0;bottom:0;max-width:640px;margin:0 auto;background:var(--card);border-radius:24px 24px 0 0;padding:20px 18px calc(24px + env(safe-area-inset-bottom,0px));max-height:80vh;overflow:auto}
.hd2{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px}.hd2 h3{font-size:20px}
.opt{display:flex;justify-content:center;align-items:center;gap:10px;width:100%;padding:15px;border:1.5px solid var(--line);border-radius:14px;margin-bottom:10px;font-weight:700}
.opt[aria-pressed=true]{border-color:var(--pink)}.ck{background:#16a34a;color:#fff;border-radius:50%;width:26px;height:26px;display:inline-grid;place-items:center;font-size:14px}
.th{width:38px;height:38px;border-radius:8px;vertical-align:middle;object-fit:cover}
.closed{background:#fde8e8;color:#a33;border-radius:12px;padding:10px 14px;margin:10px 0;font-size:14px}
.soon{color:#c77a12;font-size:14px}.shut{color:#c0392b;font-size:14px}
.opt:disabled,.tam:disabled,.cta:disabled{opacity:.4;cursor:not-allowed}
.trk{list-style:none;padding:0;margin:14px 0 6px;display:grid;grid-template-columns:repeat(4,1fr);gap:4px}
.trk li{font-size:11px;text-align:center;color:var(--mut);position:relative;padding-top:22px}
.trk li i{position:absolute;top:0;left:50%;transform:translateX(-50%);width:16px;height:16px;border-radius:50%;background:var(--line);z-index:1}
.trk li:not(:first-child):before{content:"";position:absolute;top:7px;right:50%;width:100%;height:2px;background:var(--line)}
.trk li.d i,.trk li.c i,.trk li.d:before,.trk li.c:before{background:var(--pink)}.trk li.c{color:var(--ink);font-weight:700}
.rp{background:var(--card);border:1px solid var(--line);border-radius:var(--r);padding:14px;margin-bottom:10px}
.wx{overflow-x:auto}.tbl{width:100%;border-collapse:collapse;font-size:13px;min-width:680px}
.tbl th,.tbl td{padding:8px 10px;border-bottom:1px solid var(--line);text-align:left;white-space:nowrap}.tbl .n{text-align:right}.tbl tfoot td{font-weight:700}
.outletBtn{width:100%;cursor:pointer;font:inherit;color:inherit}
.orow{display:flex;justify-content:space-between;gap:12px;padding:11px 2px;border-bottom:1px solid var(--line);font-size:14px;color:var(--mut)}
.orow.today{color:var(--ink);font-weight:700}
.catdd{appearance:none;-webkit-appearance:none;border:0;background:transparent url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='7'%3E%3Cpath d='M1 1l4 4 4-4' fill='none' stroke='%23d4558a' stroke-width='2'/%3E%3C/svg%3E") no-repeat right 12px center;color:#d4558a;font-weight:700;padding:14px 28px 14px 0;border-right:2px solid var(--line);margin-right:6px;white-space:nowrap;max-width:46vw}
.repbtn{margin:10px 0 2px}

/* --- Tambahan minimal agar form/link Laravel tampil seperti tombol prototipe --- */
a{color:inherit;text-decoration:none}
.alert{border-radius:12px;padding:10px 14px;margin:12px 16px;font-size:14px}
.alert.ok{background:#d4f3e0;color:#1f7a4a}
.alert.err{background:#fde8e8;color:#a33}
.err-text{color:#c0392b;font-size:13px;margin-top:4px}
.tabs a{flex:none;padding:8px 16px;border-radius:999px;border:1px solid var(--line);background:var(--card);font-size:14px}
.tabs a[aria-pressed="true"]{background:var(--yel);border-color:var(--yel);color:#4a2f27;font-weight:700}
.sc2 a{flex:none;padding:14px;font-weight:600;border-bottom:3px solid transparent;color:inherit}
.sc2 a[aria-pressed="true"]{border-color:var(--pink);font-weight:700}
.nav a{flex:1;padding:10px;border-radius:999px;border:1px solid var(--line);background:var(--card);text-align:center}
.nav a[aria-pressed="true"]{background:var(--pink);color:#fff;border-color:var(--pink)}
.top .u form{display:inline}
.pay label,.cr label{cursor:pointer}
.pay label{display:flex;align-items:center;justify-content:center;padding:10px 4px;border-radius:12px;border:1px solid var(--line);background:var(--card);font-size:13px;text-align:center}
.pay label:has(input:checked){border-color:var(--pink);background:var(--pinkl);font-weight:700}
.pay label input,.cr label input,.opt label input{position:absolute;opacity:0;pointer-events:none}
.cr label{display:flex;flex-direction:column;align-items:center;justify-content:center;padding:12px 6px;border-radius:12px;border:1px solid var(--line);background:var(--card);font-size:14px;text-align:center}
.cr label:has(input:checked){border-color:var(--pink);background:var(--pinkl);font-weight:700}
.opt label{display:flex;justify-content:center;align-items:center;gap:10px;width:100%;padding:15px;border:1.5px solid var(--line);border-radius:14px;margin-bottom:10px;font-weight:700;cursor:pointer;position:relative}
.opt label:has(input:checked){border-color:var(--pink)}
.qty form{display:inline}
.qty form button{width:30px;height:30px;border-radius:50%;background:var(--pinkl);font-weight:700;font-size:18px;line-height:1}
.flash{max-width:640px;margin:10px auto 0;padding:0 16px}
/* Navigasi kategori di tengah; header .oh tetap seperti prototipe (judul "ChizCuit" di kiri, tombol search/menu di kanan) */
.tb2{justify-content:center}
.sc2{justify-content:center;margin:0 auto}

</style>
</head>
<body>
<?php if(session('success')): ?>
<div class="flash"><div class="alert ok"><?php echo e(session('success')); ?></div></div>
<?php endif; ?>
<?php if(session('error')): ?>
<div class="flash"><div class="alert err"><?php echo e(session('error')); ?></div></div>
<?php endif; ?>
<?php echo $__env->yieldContent('content'); ?>
<script>
// Status buka/tutup memakai jam browser pengguna (seperti prototipe: new Date() lokal),
// diperbarui saat load dan tiap 30 detik.
(function(){
  function shopStatus(){
    var d=new Date(), c=d.getHours()+d.getMinutes()/60;
    if(c>=10 && c<18) return {cls: c>=17.5 ? 'soon' : 'open', label: c>=17.5 ? 'Tutup Segera - 18:00' : 'Buka · Tutup 18.00', open:true};
    return {cls:'shut', label: c<10 ? 'Tutup · Buka pukul 10.00' : 'Tutup · Buka besok pukul 10.00', open:false};
  }
  function updateShopStatus(){
    var s=shopStatus();
    document.querySelectorAll('[data-shop-status]').forEach(function(el){
      el.className=s.cls; el.textContent='● '+s.label;
    });
    document.querySelectorAll('[data-closed-banner]').forEach(function(el){
      el.style.display=s.open ? 'none' : '';
    });
  }
  updateShopStatus(); setInterval(updateShopStatus, 30000);
})();
</script>
</body>
</html>
<?php /**PATH C:\SEMESTER 5\ChizCuit-Laravel\resources\views/layouts/app.blade.php ENDPATH**/ ?>