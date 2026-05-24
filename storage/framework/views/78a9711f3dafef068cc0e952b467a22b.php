<?php $__env->startSection('titulo', 'Mis modulos'); ?>
<?php $__env->startSection('contenido'); ?>
<h2>Mis modulos</h2>

<div class="dos-columnas">
    <?php $__empty_1 = true; $__currentLoopData = $modulos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $modulo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card">
            <div class="card-body">
                <h6 class="card-title"><?php echo e($modulo->nombre); ?></h6>
                <p class="text-muted"><?php echo e($modulo->clase->nombre); ?> | <?php echo e($modulo->horassemanales); ?>h/semana</p>
                <a href="<?php echo e(route('profesor.modulo', $modulo->id)); ?>" class="btn btn-sm btn-success">Gestionar</a>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-muted">No tienes modulos asignados.</p>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\wissamchahir\Documents\Proyecto\rayuela\resources\views/profesor/dashboard.blade.php ENDPATH**/ ?>