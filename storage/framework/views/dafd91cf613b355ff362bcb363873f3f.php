<?php $__env->startSection('title', 'Masuk — ChizCuit Order'); ?>

<?php $__env->startSection('content'); ?>
<div class="login">
    <div class="hero"><img src="<?php echo e(asset('images/logo.jpg')); ?>" alt="ChizCuit"></div>
    <div class="lc">
        <h1>Selamat datang</h1>
        <form method="POST" action="<?php echo e(route('login')); ?>">
            <?php echo csrf_field(); ?>
            <label for="email">Email</label>
            <input class="f" type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" autocomplete="username" placeholder="nama@email.com" required autofocus>
            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="err-text"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            <label for="password">Kata sandi</label>
            <input class="f" type="password" id="password" name="password" autocomplete="current-password" placeholder="Kata sandi" required>
            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="err-text"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            <?php if($errors->any() && !$errors->has('email') && !$errors->has('password')): ?>
            <p role="alert" style="color:#c0392b;font-size:13px;margin-top:10px"><?php echo e($errors->first()); ?></p>
            <?php endif; ?>
            <button class="cta" type="submit" style="margin-top:8px">Masuk</button>
        </form>
        <p style="text-align:center;font-size:14px;color:var(--mut);margin-top:14px">Belum punya akun? <a href="<?php echo e(route('register')); ?>" style="color:#d4558a;font-weight:700">Daftar</a></p>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\SEMESTER 5\ChizCuit-Laravel\resources\views/auth/login.blade.php ENDPATH**/ ?>