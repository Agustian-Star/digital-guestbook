
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo e(asset('css/reset.css')); ?>">
    <link rel="icon" href="<?php echo e(asset('img/logo.png')); ?>" type="image/png">
    <title>Reset Password | KA'RITA</title>
</head>

<body>
    <div class="reset-password-container">
        <h2>Reset Kata Sandi</h2>
        <form action="<?php echo e(route('password.email')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-field">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" placeholder="Masukkan email" required>
                <?php if($errors->has('email')): ?>
                    <span class="error-message"><?php echo e($errors->first('email')); ?></span>
                <?php endif; ?>
                <?php if(session('status')): ?>
                    <span class="success-message"><?php echo e(session('status')); ?></span>
                <?php endif; ?>
            </div>

            <div class="form-field">
                <button type="submit">Kirim Tautan Reset</button>
            </div>
        </form>
    </div>
</body>

</html>
<?php /**PATH C:\laragon\www\Sitamu\resources\views\auth\password.blade.php ENDPATH**/ ?>