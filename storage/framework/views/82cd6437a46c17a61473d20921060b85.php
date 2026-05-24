<?php $__env->startSection('titulo', 'Editar datos del centro'); ?>
<?php $__env->startSection('contenido'); ?>
<h2 class="h4 mb-4">Datos del centro</h2>
<div class="col-12 col-md-6">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="<?php echo e(route('admin.centro.update')); ?>">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre" class="form-control" value="<?php echo e($centro ? $centro->nombre : ''); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Direccion</label>
                    <input type="text" name="direccion" class="form-control" value="<?php echo e($centro ? $centro->direccion : ''); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Telefono</label>
                    <input type="text" name="telefono" class="form-control" value="<?php echo e($centro ? $centro->telefono : ''); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?php echo e($centro ? $centro->email : ''); ?>" required>
                </div>
                <button type="submit" class="btn btn-success">Guardar</button>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\wissamchahir\Documents\Proyecto\rayuela\resources\views/admin/centro.blade.php ENDPATH**/ ?>