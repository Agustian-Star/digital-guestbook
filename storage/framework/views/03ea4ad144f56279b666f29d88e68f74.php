
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo e(asset('css/user.css')); ?>">
    <link rel="icon" href="<?php echo e(asset('img/logo.png')); ?>" type="image/png">
    <title>Reset Password | KA'RITA</title>
</head>

<body>
    <div class="container">
        <h2>Atur Ulang Kata Sandi</h2>
        <form action="<?php echo e(route('password.update')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="token" value="<?php echo e($token); ?>">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="<?php echo e(old('email', $email)); ?>" required>
            </div>

            <div class="form-group">
                <label for="password">Kata Sandi Baru</label>
                <input type="password" name="password" id="password" required>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required>
            </div>

            <div class="form-group">
                <button type="submit">Atur Ulang Kata Sandi</button>
            </div>
        </form>
    </div>
</body>

</html>
<?php /**PATH C:\laragon\www\Sitamu\resources\views\auth\reset.blade.php ENDPATH**/ ?>