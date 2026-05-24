<?php $__env->startSection('titulo', $clase->nombre); ?>
<?php $__env->startSection('contenido'); ?>
<a href="<?php echo e(route('admin.clases')); ?>" class="back-link"><i class="bi bi-arrow-left"></i> Volver a clases</a>
<h2><?php echo e($clase->nombre); ?> - <?php echo e($clase->curso_escolar); ?></h2>

<div class="grid-60">
    <div>
        <h5>Alumnos matriculados</h5>
        <?php $__empty_1 = true; $__currentLoopData = $alumnos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alumno): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="list-item list-card">
                <span><?php echo e($alumno->usuario->apellidos); ?>, <?php echo e($alumno->usuario->nombre); ?></span>
                <form method="POST" action="<?php echo e(route('admin.clases.desmatricular', [$clase->id, $alumno->id])); ?>" onsubmit="return confirm('Desmatricular alumno?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-sm btn-outline-danger">Desmatricular</button>
                </form>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-muted">Sin alumnos matriculados.</p>
        <?php endif; ?>
    </div>

    <div>
        <div class="card">
            <div class="card-header">Matricular alumno</div>
            <div class="card-body">
                <form method="POST" action="<?php echo e(route('admin.clases.matricular', $clase->id)); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="form-group">
                        <select name="alumno_id" class="form-input" required>
                            <option value="" disabled selected>Seleccionar alumno...</option>
                            <?php $__currentLoopData = $alumnosNoMatriculados; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alumno): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($alumno->id); ?>"><?php echo e($alumno->usuario->apellidos); ?>, <?php echo e($alumno->usuario->nombre); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-sm btn-success">Matricular</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\wissamchahir\Documents\Proyecto\rayuela\resources\views/admin/clase-detalle.blade.php ENDPATH**/ ?>