<?php $__env->startSection('titulo', 'Usuarios'); ?>
<?php $__env->startSection('contenido'); ?>
<div class="page-header">
    <h2>Usuarios</h2>
    <a href="<?php echo e(route('admin.usuarios.crear')); ?>" class="btn btn-success">Nuevo usuario</a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Email</th>
            <th>Rol</th>
            <th>Registro</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $usuarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $usuario): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($usuario->apellidos); ?>, <?php echo e($usuario->nombre); ?></td>
                <td><?php echo e($usuario->email); ?></td>
                <td><span class="badge"><?php echo e($usuario->rol); ?></span></td>
                <td><?php echo e(date('d/m/Y', strtotime($usuario->fecharegistro))); ?></td>
                <td class="acciones">
                    <a href="<?php echo e(route('admin.usuarios.editar', $usuario->id)); ?>" class="btn btn-sm btn-outline">Editar</a>
                    <form method="POST" action="<?php echo e(route('admin.usuarios.destroy', $usuario->id)); ?>" onsubmit="return confirm('Eliminar usuario?')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-sm btn-outline-danger">Borrar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5" class="text-muted text-center">Sin usuarios.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\wissamchahir\Documents\Proyecto\rayuela\resources\views/admin/usuarios.blade.php ENDPATH**/ ?>