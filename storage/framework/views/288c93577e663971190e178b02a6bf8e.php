<?php $__env->startSection('titulo', 'Editar clase'); ?>
<?php $__env->startSection('contenido'); ?>
<a href="<?php echo e(route('admin.clases')); ?>" class="back-link">&larr; Volver</a>
<h2>Editar clase</h2>
<div class="col-narrow">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="<?php echo e(route('admin.clases.update', $clase->id)); ?>">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <div class="form-group">
                    <label>Nombre</label>
                    <input type="text" name="nombre" class="form-input" value="<?php echo e($clase->nombre); ?>" required>
                </div>
                <div class="form-group">
                    <label>Curso</label>
                    <input type="text" name="curso" class="form-input" value="<?php echo e($clase->curso); ?>" required>
                </div>
                <div class="form-group">
                    <label>Ano escolar</label>
                    <input type="text" name="curso_escolar" class="form-input" value="<?php echo e($clase->curso_escolar); ?>" required>
                </div>
                <button type="submit" class="btn btn-sm btn-success">Guardar</button>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\wissamchahir\Documents\Proyecto\rayuela\resources\views/admin/clase-editar.blade.php ENDPATH**/ ?>