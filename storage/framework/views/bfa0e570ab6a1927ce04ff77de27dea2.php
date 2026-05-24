<?php $__env->startSection('titulo', 'Editar usuario'); ?>
<?php $__env->startSection('contenido'); ?>
<a href="<?php echo e(route('admin.usuarios')); ?>" class="back-link"><i class="bi bi-arrow-left"></i> Volver</a>
<h2>Editar usuario</h2>
<div class="col-estrecha">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="<?php echo e(route('admin.usuarios.update', $usuario->id)); ?>">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <div class="form-group">
                    <label>Nombre</label>
                    <input type="text" name="nombre" class="form-input" value="<?php echo e($usuario->nombre); ?>" required>
                </div>
                <div class="form-group">
                    <label>Apellidos</label>
                    <input type="text" name="apellidos" class="form-input" value="<?php echo e($usuario->apellidos); ?>" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-input" value="<?php echo e($usuario->email); ?>" required>
                </div>
                <div class="form-group">
                    <label>Telefono</label>
                    <input type="text" name="telefono" class="form-input" value="<?php echo e($usuario->telefono); ?>">
                </div>
                <div class="form-group">
                    <label>Nueva contrasena (dejar en blanco para no cambiar)</label>
                    <input type="password" name="password" class="form-input">
                </div>

                <?php if($usuario->rol === 'alumno' && $usuario->alumno): ?>
                    <div class="form-group">
                        <label>Curso</label>
                        <input type="text" name="curso" class="form-input" value="<?php echo e($usuario->alumno->curso); ?>" required>
                    </div>
                <?php endif; ?>

                <?php if($usuario->rol === 'profesor' && $usuario->profesor): ?>
                    <div class="form-group">
                        <label>Departamento</label>
                        <input type="text" name="departamento" class="form-input" value="<?php echo e($usuario->profesor->departamento); ?>" required>
                    </div>
                <?php endif; ?>

                <button type="submit" class="btn btn-success">Guardar</button>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\wissamchahir\Documents\Proyecto\rayuela\resources\views/admin/usuario-editar.blade.php ENDPATH**/ ?>