<?php $__env->startSection('titulo', 'Datos del centro'); ?>
<?php $__env->startSection('contenido'); ?>
<div class="page-header">
    <h2>Datos del centro</h2>
    <?php if(Auth::user()->rol === 'administrador'): ?>
        <a href="<?php echo e(route('admin.centro.editar')); ?>" class="btn btn-sm btn-outline"><i class="bi bi-pencil"></i> Editar</a>
    <?php endif; ?>
</div>
<div class="col-estrecha">
    <?php if($centro): ?>
        <div class="card">
            <div class="card-body">
                <p><strong>Nombre:</strong> <?php echo e($centro->nombre); ?></p>
                <p><strong>Direccion:</strong> <?php echo e($centro->direccion); ?></p>
                <p><strong>Telefono:</strong> <?php echo e($centro->telefono); ?></p>
                <p class="m-0"><strong>Email:</strong> <?php echo e($centro->email); ?></p>
            </div>
        </div>
    <?php else: ?>
        <p class="text-muted">No hay datos del centro todavia.</p>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\wissamchahir\Documents\Proyecto\rayuela\resources\views/compartido/centro.blade.php ENDPATH**/ ?>