<?php $__env->startSection('titulo', 'Clases'); ?>
<?php $__env->startSection('contenido'); ?>
<h2>Clases</h2>

<div class="col-tabla">
    <div>
        <table class="table">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Curso</th>
                    <th>Ano escolar</th>
                    <th>Alumnos</th>
                    <th>Modulos</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $clases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $clase): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><a href="<?php echo e(route('admin.clases.show', $clase->id)); ?>"><?php echo e($clase->nombre); ?></a></td>
                        <td><?php echo e($clase->curso); ?></td>
                        <td><?php echo e($clase->curso_escolar); ?></td>
                        <td><?php echo e(count($clase->getAlumnos())); ?></td>
                        <td><?php echo e($clase->modulos->count()); ?></td>
                        <td class="acciones">
                            <a href="<?php echo e(route('admin.clases.editar', $clase->id)); ?>" class="btn btn-sm btn-outline"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="<?php echo e(route('admin.clases.destroy', $clase->id)); ?>" onsubmit="return confirm('Eliminar clase?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="text-muted text-center">Sin clases.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div>
        <div class="card">
            <div class="card-header">Nueva clase</div>
            <div class="card-body">
                <form method="POST" action="<?php echo e(route('admin.clases.store')); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="form-group">
                        <input type="text" name="nombre" class="form-input" placeholder="Nombre (Ej: 2DAW A)" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="curso" class="form-input" placeholder="Curso (Ej: 2DAW)" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="curso_escolar" class="form-input" placeholder="Ano escolar (Ej: 2025-2026)" required>
                    </div>
                    <button type="submit" class="btn btn-sm btn-success">Crear clase</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\wissamchahir\Documents\Proyecto\rayuela\resources\views/admin/clases.blade.php ENDPATH**/ ?>