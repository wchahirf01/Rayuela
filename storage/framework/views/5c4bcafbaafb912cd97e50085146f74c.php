<?php $__env->startSection('titulo', 'Mis modulos'); ?>
<?php $__env->startSection('contenido'); ?>
<h2>Mis modulos</h2>

<div class="dos-columnas">
    <?php $__empty_1 = true; $__currentLoopData = $modulos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $modulo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card">
            <div class="card-body">
                <h6 class="card-title"><?php echo e($modulo->nombre); ?></h6>
                <p class="text-muted"><?php echo e($modulo->clase->nombre); ?> | <?php echo e($modulo->horassemanales); ?>h/semana</p>
                <p class="text-muted">Profesor: <?php echo e($modulo->profesor->usuario->nombre); ?> <?php echo e($modulo->profesor->usuario->apellidos); ?></p>
                <a href="<?php echo e(route('alumno.modulo', $modulo->id)); ?>" class="btn btn-sm btn-outline">Ver modulo</a>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-muted">No estas matriculado en ningun modulo.</p>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\wissamchahir\Documents\Proyecto\rayuela\resources\views/alumno/modulos.blade.php ENDPATH**/ ?>