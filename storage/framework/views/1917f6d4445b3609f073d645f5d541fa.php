<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo e(config('app.name', 'PWM')); ?> - <?php echo $__env->yieldContent('title'); ?></title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>
        /* Header Background Gradient */
        .header-top {
            background: linear-gradient(90deg, #0049b7, #0066ff);
            color: white;
            padding: 15px 0;
        }
        .header-logo {
            width: 50px;
            height: 50px;
            background: #00d46a;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 22px;
            font-weight: bold;
        }
        .header-title {
            font-weight: 700;
            color: #00d46a;
            margin: 0;
        }
        .header-subtitle {
            font-size: 13px;
            margin: 0;
            line-height: 1.2;
        }
        .btn-login {
            background-color: #00d46a;
            border: none;
            color: white;
            font-weight: 600;
            padding: 6px 20px;
            border-radius: 20px;
        }

        /* Navbar putih */
        .navbar-custom {
            background-color: #fff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            padding: 0.7rem 1rem;
        }
        .navbar-custom .navbar-brand {
            font-weight: 600;
            color: #0049b7;
        }
        .navbar-custom .navbar-nav {
            margin: auto; /* Bikin menu simetris di tengah */
        }
        .navbar-custom .navbar-nav .nav-link {
            color: #333;
            font-weight: 500;
            padding: 0.5rem 1rem;
        }
        .navbar-custom .navbar-nav .nav-link.active,
        .navbar-custom .navbar-nav .nav-link:hover {
            color: #00b34f;
        }
        .navbar-toggler {
            border: none;
            font-size: 1.25rem;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Header Atas -->
    <div class="header-top">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <div class="header-logo me-2">
                    <i class="fas fa-circle"></i>
                </div>
                <div>
                    <h5 class="header-title">PWM DIY</h5>
                    <p class="header-subtitle">
                        Lembaga Pengembang Usaha Mikro Kecil dan Menengah<br>
                        Pimpinan Pusat Muhammadiyah
                    </p>
                </div>
            </div>
            <div>
                <?php if(auth()->guard()->guest()): ?>
                    <a href="<?php echo e(route('login')); ?>" class="btn btn-login">Login</a>
                <?php else: ?>
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-login">Logout</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">

            <?php if(auth()->guard()->check()): ?>
                <?php if(auth()->user()->isUser()): ?>
                    <a class="navbar-brand fw-bold" href="<?php echo e(route('user.dashboard')); ?>">
                        User Dashboard
                    </a>
                <?php elseif(auth()->user()->isAdmin()): ?>
                    <a class="navbar-brand fw-bold" href="<?php echo e(route('admin.dashboard')); ?>">
                        Admin Panel
                    </a>
                <?php endif; ?>
            <?php endif; ?>

            
            <button class="navbar-toggler shadow-none" type="button" 
                    data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                    aria-controls="navbarNav" aria-expanded="false" 
                    aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav text-center">
                    <?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </ul>

                
                <div class="d-lg-none text-center mt-3">
                    <?php if(auth()->guard()->guest()): ?>
                        <a class="btn btn-outline-primary w-100" href="<?php echo e(route('login')); ?>">Login</a>
                    <?php else: ?>
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button class="btn btn-outline-danger w-100">Logout</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow-1 py-4">
        <div class="container">
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-primary text-white text-center py-3 mt-auto">
        <small>&copy; <?php echo e(date('Y')); ?> <?php echo e(config('app.name', 'PWM')); ?>. All rights reserved.</small>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH C:\laragon\www\pwm-user\resources\views/layouts/app.blade.php ENDPATH**/ ?>