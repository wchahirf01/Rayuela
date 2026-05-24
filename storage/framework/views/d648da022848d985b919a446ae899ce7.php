<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('titulo', 'Rayuela'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/app.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

<nav class="navbar">
    <div class="container">
        <a class="navbar-brand" href="/"><img src="<?php echo e(asset('images/logo.png')); ?>" alt="Rayuela" class="navbar-logo"></a>
        <button class="nav-toggle" id="nav-toggle" aria-label="Menu"><i class="bi bi-list"></i></button>
        <div class="nav-menu" id="nav-menu">
            <ul class="nav-links">
                <?php if(auth()->guard()->check()): ?>
                    <?php if(Auth::user()->rol === 'alumno'): ?>
                        <li><a class="nav-link" href="<?php echo e(route('alumno.dashboard')); ?>">Inicio</a></li>
                        <li><a class="nav-link" href="<?php echo e(route('alumno.modulos')); ?>">Mis Modulos</a></li>
                    <?php elseif(Auth::user()->rol === 'profesor'): ?>
                        <li><a class="nav-link" href="<?php echo e(route('profesor.dashboard')); ?>">Mis Modulos</a></li>
                    <?php elseif(Auth::user()->rol === 'administrador'): ?>
                        <li><a class="nav-link" href="<?php echo e(route('admin.usuarios')); ?>">Usuarios</a></li>
                        <li><a class="nav-link" href="<?php echo e(route('admin.clases')); ?>">Clases</a></li>
                        <li><a class="nav-link" href="<?php echo e(route('admin.modulos')); ?>">Modulos</a></li>
                    <?php endif; ?>
                    <li><a class="nav-link" href="<?php echo e(route('centro')); ?>">Centro</a></li>
                <?php endif; ?>
            </ul>
            <ul class="nav-links-right">
                <?php if(auth()->guard()->check()): ?>
                    <li><a class="nav-link" href="<?php echo e(route('perfil')); ?>"><?php echo e(Auth::user()->nombre); ?></a></li>
                    <li><a class="nav-link" href="<?php echo e(route('logout')); ?>">Salir</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="container main-content">
    <?php if(session('ok')): ?>
        <div class="alert alert-success"><?php echo e(session('ok')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
    <?php endif; ?>
    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('contenido'); ?>
</div>

<script src="<?php echo e(asset('js/app.js')); ?>"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\wissamchahir\Documents\Proyecto\rayuela\resources\views/layouts/app.blade.php ENDPATH**/ ?>