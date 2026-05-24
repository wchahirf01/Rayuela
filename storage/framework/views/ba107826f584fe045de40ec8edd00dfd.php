<?php $__env->startSection('titulo', 'Mi perfil'); ?>
<?php $__env->startSection('contenido'); ?>
<h2>Mi perfil</h2>
<div class="col-estrecha">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="<?php echo e(route('perfil')); ?>">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label>Nombre</label>
                    <input type="text" class="form-input form-input-readonly" value="<?php echo e($usuario->nombre); ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Apellidos</label>
                    <input type="text" class="form-input form-input-readonly" value="<?php echo e($usuario->apellidos); ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" class="form-input form-input-readonly" value="<?php echo e($usuario->email); ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Telefono</label>
                    <input type="text" name="telefono" class="form-input" value="<?php echo e($usuario->telefono); ?>">
                </div>
                <hr>
                <p class="text-muted">Deja en blanco para no cambiar la contrasena.</p>
                <div class="form-group">
                    <label>Nueva contrasena</label>
                    <input type="password" name="password" class="form-input">
                </div>
                <button type="submit" class="btn btn-success">Guardar cambios</button>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\wissamchahir\Documents\Proyecto\rayuela\resources\views/compartido/perfil.blade.php ENDPATH**/ ?>