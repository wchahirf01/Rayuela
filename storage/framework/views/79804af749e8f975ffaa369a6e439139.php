<?php $__env->startSection('titulo', 'Nuevo usuario'); ?>
<?php $__env->startSection('contenido'); ?>
<a href="<?php echo e(route('admin.usuarios')); ?>" class="back-link"><i class="bi bi-arrow-left"></i> Volver</a>
<h2>Nuevo usuario</h2>
<div class="col-estrecha">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="<?php echo e(route('admin.usuarios.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label>Nombre</label>
                    <input type="text" name="nombre" class="form-input" value="<?php echo e(old('nombre')); ?>" required>
                </div>
                <div class="form-group">
                    <label>Apellidos</label>
                    <input type="text" name="apellidos" class="form-input" value="<?php echo e(old('apellidos')); ?>" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-input" value="<?php echo e(old('email')); ?>" required>
                </div>
                <div class="form-group">
                    <label>Contrasena</label>
                    <input type="password" name="password" class="form-input" required>
                </div>
                <div class="form-group">
                    <label>Telefono</label>
                    <input type="text" name="telefono" class="form-input" value="<?php echo e(old('telefono')); ?>">
                </div>
                <div class="form-group">
                    <label>Rol</label>
                    <select name="rol" id="rol" class="form-input" required onchange="mostrarCampos()">
                        <option value="" disabled selected>Seleccionar...</option>
                        <option value="alumno" <?php if(old('rol') === 'alumno'): ?> selected <?php endif; ?>>Alumno</option>
                        <option value="profesor" <?php if(old('rol') === 'profesor'): ?> selected <?php endif; ?>>Profesor</option>
                        <option value="administrador" <?php if(old('rol') === 'administrador'): ?> selected <?php endif; ?>>Administrador</option>
                    </select>
                </div>

                <div id="campos-alumno" class="hidden">
                    <div class="form-group">
                        <label>Numero de expediente</label>
                        <input type="text" name="numeroexpediente" class="form-input" value="<?php echo e(old('numeroexpediente')); ?>">
                    </div>
                    <div class="form-group">
                        <label>Curso</label>
                        <input type="text" name="curso" class="form-input" placeholder="Ej: 2DAW" value="<?php echo e(old('curso')); ?>">
                    </div>
                </div>

                <div id="campos-profesor" class="hidden">
                    <div class="form-group">
                        <label>Numero de empleado</label>
                        <input type="text" name="numeroempleado" class="form-input" value="<?php echo e(old('numeroempleado')); ?>">
                    </div>
                    <div class="form-group">
                        <label>Departamento</label>
                        <input type="text" name="departamento" class="form-input" value="<?php echo e(old('departamento')); ?>">
                    </div>
                </div>

                <button type="submit" class="btn btn-success">Crear usuario</button>
            </form>
        </div>
    </div>
</div>
<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('js/usuario-crear.js')); ?>"></script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\wissamchahir\Documents\Proyecto\rayuela\resources\views/admin/usuario-crear.blade.php ENDPATH**/ ?>