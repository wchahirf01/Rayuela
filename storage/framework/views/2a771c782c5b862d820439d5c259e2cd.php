<?php $__env->startSection('titulo', 'Editar modulo'); ?>
<?php $__env->startSection('contenido'); ?>
<a href="<?php echo e(route('admin.modulos')); ?>" class="back-link"><i class="bi bi-arrow-left"></i> Volver</a>
<h2>Editar modulo</h2>
<div class="col-narrow">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="<?php echo e(route('admin.modulos.update', $modulo->id)); ?>">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <div class="form-group">
                    <label>Nombre</label>
                    <input type="text" name="nombre" class="form-input" value="<?php echo e($modulo->nombre); ?>" required>
                </div>
                <div class="form-group">
                    <label>Codigo</label>
                    <input type="text" name="codigo" class="form-input" value="<?php echo e($modulo->codigo); ?>" required>
                </div>
                <div class="form-group">
                    <label>Horas/semana</label>
                    <input type="number" name="horassemanales" class="form-input" value="<?php echo e($modulo->horassemanales); ?>" min="1" required>
                </div>
                <div class="form-group">
                    <label>Descripcion</label>
                    <textarea name="descripcion" class="form-input" rows="2"><?php echo e($modulo->descripcion); ?></textarea>
                </div>
                <div class="form-group">
                    <label>Clase</label>
                    <select name="clase_id" class="form-input" required>
                        <?php $__currentLoopData = $clases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $clase): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($clase->id); ?>" <?php if($modulo->clase_id == $clase->id): ?> selected <?php endif; ?>><?php echo e($clase->nombre); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Profesor</label>
                    <select name="profesor_id" class="form-input" required>
                        <?php $__currentLoopData = $profesores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prof): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($prof->id); ?>" <?php if($modulo->profesor_id == $prof->id): ?> selected <?php endif; ?>>
                                <?php echo e($prof->usuario->apellidos); ?>, <?php echo e($prof->usuario->nombre); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-sm btn-success">Guardar</button>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\wissamchahir\Documents\Proyecto\rayuela\resources\views/admin/modulo-editar.blade.php ENDPATH**/ ?>