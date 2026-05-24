<?php $__env->startSection('titulo', $modulo->nombre); ?>
<?php $__env->startSection('contenido'); ?>
<div class="col-principal">
    <div>
        <h2 class="mb-xs"><?php echo e($modulo->nombre); ?></h2>
        <p class="text-muted mb-lg"><?php echo e($modulo->clase->nombre); ?></p>

        <h5><i class="bi bi-megaphone"></i> Anuncios</h5>
        <hr>
        <?php $__empty_1 = true; $__currentLoopData = $modulo->anuncios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $anuncio): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="card">
                <div class="card-body">
                    <h6><?php echo e($anuncio->titulo); ?></h6>
                    <p class="text-muted"><?php echo e(date('d/m/Y', strtotime($anuncio->fechapublicacion))); ?></p>
                    <p class="m-0"><?php echo e($anuncio->contenido); ?></p>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-muted">Sin anuncios.</p>
        <?php endif; ?>

        <h5><i class="bi bi-file-earmark"></i> Materiales</h5>
        <hr>
        <?php $__empty_1 = true; $__currentLoopData = $modulo->materiales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $material): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="card">
                <div class="list-item">
                    <div>
                        <h6 class="m-0"><?php echo e($material->titulo); ?></h6>
                        <?php if($material->descripcion): ?>
                            <p class="text-muted m-0"><?php echo e($material->descripcion); ?></p>
                        <?php endif; ?>
                        <span class="text-muted"><?php echo e(date('d/m/Y', strtotime($material->fechasubida))); ?></span>
                    </div>
                    <a href="<?php echo e(route('alumno.material.descargar', $material->id)); ?>" class="btn btn-sm btn-outline"><i class="bi bi-download"></i> Descargar</a>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-muted">Sin materiales.</p>
        <?php endif; ?>

        <h5><i class="bi bi-list-task"></i> Tareas</h5>
        <hr>
        <?php $__empty_1 = true; $__currentLoopData = $tareas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tarea): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="card">
                <div class="list-item">
                    <div>
                        <h6 class="m-0"><a href="<?php echo e(route('alumno.tarea', $tarea->id)); ?>"><?php echo e($tarea->titulo); ?></a></h6>
                        <span class="text-muted">Limite: <?php echo e(date('d/m/Y', strtotime($tarea->fechalimiteentrega))); ?></span>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-muted">Sin tareas.</p>
        <?php endif; ?>
    </div>

    <div>
        <div class="card">
            <div class="card-body">
                <h6>Profesor</h6>
                <p class="m-0"><?php echo e($modulo->profesor->usuario->nombre); ?> <?php echo e($modulo->profesor->usuario->apellidos); ?></p>
                <p class="text-muted m-0"><?php echo e($modulo->profesor->usuario->email); ?></p>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <p class="my-xs"><?php echo e($modulo->materiales->count()); ?> material(es)</p>
                <p class="my-xs m-0"><?php echo e($modulo->tareas->count()); ?> tarea(s)</p>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\wissamchahir\Documents\Proyecto\rayuela\resources\views/alumno/modulo.blade.php ENDPATH**/ ?>