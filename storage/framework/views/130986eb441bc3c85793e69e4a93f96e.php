<?php $__env->startSection('titulo', $tarea->titulo); ?>
<?php $__env->startSection('contenido'); ?>
<div class="row">
    <div class="col-12 col-md-8">
        <a href="<?php echo e(route('alumno.modulo', $tarea->modulo_id)); ?>" class="text-muted small">&larr; Volver al modulo</a>
        <h2 class="h4 mt-2 mb-1"><?php echo e($tarea->titulo); ?></h2>
        <p class="text-muted small">Fecha limite: <?php echo e($tarea->fechalimiteentrega->format('d/m/Y')); ?></p>

        <div class="card mb-3">
            <div class="card-body">
                <p><?php echo e($tarea->descripcion); ?></p>
            </div>
        </div>

        <div class="card">
            <div class="card-header fw-semibold d-flex justify-content-between">
                <span>Tu entrega</span>
                <?php if($estado === 'Pendiente'): ?>
                    <span class="badge badge-pendiente text-white">Pendiente</span>
                <?php elseif($estado === 'Entregada'): ?>
                    <span class="badge badge-entregada text-white">Entregada</span>
                <?php else: ?>
                    <span class="badge badge-revisada text-white">Revisada - <?php echo e($entrega->nota); ?></span>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <?php if($estado !== 'Revisada'): ?>
                    <form method="POST" action="<?php echo e(route('alumno.tarea.entregar', $tarea->id)); ?>" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label class="form-label">Archivo</label>
                            <input type="file" name="archivo" class="form-control" required>
                            <div class="form-text">Maximo 10 MB.</div>
                        </div>
                        <button type="submit" class="btn btn-success">
                            <?php echo e($estado === 'Entregada' ? 'Reemplazar entrega' : 'Entregar'); ?>

                        </button>
                    </form>
                <?php else: ?>
                    <p class="text-muted mb-0">Calificado. No puedes modificar esta entrega.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\wissamchahir\Documents\Proyecto\rayuela\resources\views/alumno/tarea.blade.php ENDPATH**/ ?>