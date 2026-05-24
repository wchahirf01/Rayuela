<?php $__env->startSection('titulo', 'Modulos'); ?>
<?php $__env->startSection('contenido'); ?>
<h2>Modulos</h2>

<div class="col-tabla">
    <div>
        <table class="table">
            <thead>
                <tr>
                    <th>Modulo</th>
                    <th>Codigo</th>
                    <th>Clase</th>
                    <th>Profesor</th>
                    <th>H/sem</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $modulos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $modulo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($modulo->nombre); ?></td>
                        <td><?php echo e($modulo->codigo); ?></td>
                        <td><?php echo e($modulo->clase->nombre); ?></td>
                        <td><?php echo e($modulo->profesor->usuario->apellidos); ?>, <?php echo e($modulo->profesor->usuario->nombre); ?></td>
                        <td><?php echo e($modulo->horassemanales); ?></td>
                        <td class="acciones">
                            <a href="<?php echo e(route('admin.modulos.editar', $modulo->id)); ?>" class="btn btn-sm btn-outline"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="<?php echo e(route('admin.modulos.destroy', $modulo->id)); ?>" onsubmit="return confirm('Eliminar modulo?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="text-muted text-center">Sin modulos.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div>
        <div class="card">
            <div class="card-header">Nuevo modulo</div>
            <div class="card-body">
                <form method="POST" action="<?php echo e(route('admin.modulos.store')); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="form-group">
                        <input type="text" name="nombre" class="form-input" placeholder="Nombre del modulo" value="<?php echo e(old('nombre')); ?>" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="codigo" class="form-input" placeholder="Codigo (Ej: DWES)" value="<?php echo e(old('codigo')); ?>" required>
                    </div>
                    <div class="form-group">
                        <input type="number" name="horassemanales" class="form-input" placeholder="Horas/semana" value="<?php echo e(old('horassemanales')); ?>" min="1" required>
                    </div>
                    <div class="form-group">
                        <textarea name="descripcion" class="form-input" rows="2" placeholder="Descripcion (opcional)"><?php echo e(old('descripcion')); ?></textarea>
                    </div>
                    <div class="form-group">
                        <select name="clase_id" class="form-input" required>
                            <option value="" disabled selected>Clase...</option>
                            <?php $__currentLoopData = $clases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $clase): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($clase->id); ?>" <?php if(old('clase_id') == $clase->id): ?> selected <?php endif; ?>><?php echo e($clase->nombre); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <select name="profesor_id" class="form-input" required>
                            <option value="" disabled selected>Profesor...</option>
                            <?php $__currentLoopData = $profesores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prof): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($prof->id); ?>" <?php if(old('profesor_id') == $prof->id): ?> selected <?php endif; ?>>
                                    <?php echo e($prof->usuario->apellidos); ?>, <?php echo e($prof->usuario->nombre); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-sm btn-success">Crear modulo</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\wissamchahir\Documents\Proyecto\rayuela\resources\views/admin/modulos.blade.php ENDPATH**/ ?>