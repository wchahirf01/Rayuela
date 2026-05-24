<?php $__env->startSection('titulo', 'Inicio'); ?>
<?php $__env->startSection('contenido'); ?>
<h2>Hola, <?php echo e(Auth::user()->nombre); ?></h2>

<div class="col-principal">
    <div>
        <div class="card">
            <div class="card-header"><i class="bi bi-list-check"></i> Mis tareas</div>
            <?php $__empty_1 = true; $__currentLoopData = $tareas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tarea): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="list-item">
                    <div>
                        <a href="<?php echo e(route('alumno.tarea', $tarea->id)); ?>"><?php echo e($tarea->titulo); ?></a>
                        <div class="text-muted"><?php echo e($tarea->modulo->nombre); ?></div>
                    </div>
                    <span class="text-danger"><?php echo e(date('d/m/Y', strtotime($tarea->fechalimiteentrega))); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="list-item"><span class="text-muted">Sin tareas.</span></div>
            <?php endif; ?>
        </div>
    </div>

    <div>
        <div class="card">
            <div class="card-header"><i class="bi bi-megaphone"></i> Ultimos anuncios</div>
            <?php $__empty_1 = true; $__currentLoopData = $anuncios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $anuncio): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="list-item list-item-col">
                    <strong><?php echo e($anuncio->titulo); ?></strong>
                    <span class="text-muted"><?php echo e($anuncio->modulo->nombre); ?> | <?php echo e(date('d/m/Y', strtotime($anuncio->fechapublicacion))); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="list-item"><span class="text-muted">Sin anuncios recientes.</span></div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\wissamchahir\Documents\Proyecto\rayuela\resources\views/alumno/dashboard.blade.php ENDPATH**/ ?>