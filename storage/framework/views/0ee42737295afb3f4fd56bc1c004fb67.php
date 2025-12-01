<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="<?php echo e(asset('css/user.css')); ?>">
    <link rel="icon" href="<?php echo e(asset('img/logo.png')); ?>" type="image/png">
    <title>Login | KA'RITA</title>
</head>

<body>
    <div class="container">
        <!-- Sisi kiri dengan gambar dan informasi -->
        <div class="left-side">
            <img src="<?php echo e(asset('img/loginuser.svg')); ?>" alt="Ilustrasi">
        </div>

        <!-- Sisi kanan dengan form -->
        <div class="right-side">
            <div class="logo">
                <img src="<?php echo e(asset('img/logo.png')); ?>" alt="Logo">
            </div>
            <h2 class="ckpp"></h2>
            <form action="<?php echo e(route('login.post')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label for="email">Email </label>
                    <input type="email" name="email" id="email" placeholder="Masukkan email " required>
                </div>

                <div class="form-group">
                    <label for="password">Kata Sandi </label>
                    <input type="password" name="password" id="password" placeholder="Masukkan kata sandi " required>
                </div>

                <div class="form-group">
                    <label>
                        <input type="checkbox" name="remember"> Biarkan saya tetap masuk
                    </label>
                </div>

                <div class="form-group">
                    <button type="submit">Login</button>
                </div>

                <div class="link-container">
                    <a href="<?php echo e(route('password.request')); ?>">Lupa Kata Sandi?</a>
                </div>

            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        <?php if($errors->any()): ?>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '<?php echo e($errors->first()); ?>',
            });
        <?php endif; ?>
    </script>
</body>

</html>
<?php /**PATH C:\laragon\www\Sitamu\resources\views/user/login.blade.php ENDPATH**/ ?>