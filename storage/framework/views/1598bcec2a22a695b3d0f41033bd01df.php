<?php $__env->startSection('titulo', $modulo->nombre); ?>
<?php $__env->startSection('contenido'); ?>
<div class="col-principal">
    <div>
        <h2 class="mb-xs"><?php echo e($modulo->nombre); ?></h2>
        <p class="text-muted mb-lg"><?php echo e($modulo->clase->nombre); ?></p>

        <details>
            <summary><h5><i class="bi bi-megaphone"></i> Anuncios</h5><i class="bi bi-chevron-up chevron"></i></summary>
            <hr>
            <div class="card">
                <div class="card-header">Nuevo anuncio</div>
                <div class="card-body">
                    <form method="POST" action="<?php echo e(route('profesor.anuncio.store')); ?>">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="modulo_id" value="<?php echo e($modulo->id); ?>">
                        <div class="form-group">
                            <input type="text" name="titulo" class="form-input" placeholder="Titulo" required>
                        </div>
                        <div class="form-group">
                            <textarea name="contenido" class="form-input" rows="3" placeholder="Contenido" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-sm btn-success">Publicar</button>
                    </form>
                </div>
            </div>

            <?php $__empty_1 = true; $__currentLoopData = $modulo->anuncios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $anuncio): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="card">
                    <div class="card-header">
                        <span><?php echo e($anuncio->titulo); ?></span>
                        <div class="acciones">
                            <a href="<?php echo e(route('profesor.anuncio.editar', $anuncio->id)); ?>" class="btn btn-sm btn-outline"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="<?php echo e(route('profesor.anuncio.destroy', $anuncio->id)); ?>" onsubmit="return confirm('Eliminar este anuncio?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="text-muted"><?php echo e(date('d/m/Y', strtotime($anuncio->fechapublicacion))); ?></p>
                        <p class="m-0"><?php echo e($anuncio->contenido); ?></p>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-muted">Sin anuncios.</p>
            <?php endif; ?>
        </details>

        <details>
            <summary><h5><i class="bi bi-file-earmark"></i> Materiales</h5><i class="bi bi-chevron-up chevron"></i></summary>
            <hr>
            <div class="card">
                <div class="card-header">Subir material</div>
                <div class="card-body">
                    <form method="POST" action="<?php echo e(route('profesor.material.store')); ?>" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="modulo_id" value="<?php echo e($modulo->id); ?>">
                        <div class="form-group">
                            <input type="text" name="titulo" class="form-input" placeholder="Titulo" required>
                        </div>
                        <div class="form-group">
                            <input type="text" name="descripcion" class="form-input" placeholder="Descripcion (opcional)">
                        </div>
                        <div class="form-group">
                            <input type="file" name="archivo" class="form-input" required>
                        </div>
                        <button type="submit" class="btn btn-sm btn-success">Subir</button>
                    </form>
                </div>
            </div>

            <?php $__empty_1 = true; $__currentLoopData = $modulo->materiales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $material): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="card">
                    <div class="list-item">
                        <div>
                            <h6 class="m-0"><?php echo e($material->titulo); ?></h6>
                            <?php if($material->descripcion): ?>
                                <p class="text-muted m-0"><?php echo e($material->descripcion); ?></p>
                            <?php endif; ?>
                            <span class="text-muted"><?php echo e(date('d/m/Y', strtotime($material->fechasubida))); ?></span>
                        </div>
                        <div class="acciones">
                            <a href="<?php echo e(route('profesor.material.descargar', $material->id)); ?>" class="btn btn-sm btn-outline"><i class="bi bi-download"></i></a>
                            <a href="<?php echo e(route('profesor.material.editar', $material->id)); ?>" class="btn btn-sm btn-outline"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="<?php echo e(route('profesor.material.destroy', $material->id)); ?>" onsubmit="return confirm('Eliminar este material?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-muted">Sin materiales.</p>
            <?php endif; ?>
        </details>

        <details>
            <summary><h5><i class="bi bi-list-task"></i> Tareas</h5><i class="bi bi-chevron-up chevron"></i></summary>
            <hr>
            <div class="card">
                <div class="card-header">Nueva tarea</div>
                <div class="card-body">
                    <form method="POST" action="<?php echo e(route('profesor.tarea.store')); ?>">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="modulo_id" value="<?php echo e($modulo->id); ?>">
                        <div class="form-group">
                            <input type="text" name="titulo" class="form-input" placeholder="Titulo" required>
                        </div>
                        <div class="form-group">
                            <textarea name="descripcion" class="form-input" rows="2" placeholder="Descripcion" required></textarea>
                        </div>
                        <div class="form-group">
                            <label class="text-muted">Fecha limite</label>
                            <input type="date" name="fechalimiteentrega" class="form-input" required>
                        </div>
                        <button type="submit" class="btn btn-sm btn-success">Crear</button>
                    </form>
                </div>
            </div>

            <?php $__empty_1 = true; $__currentLoopData = $modulo->tareas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tarea): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="card">
                    <div class="list-item">
                        <div>
                            <h6 class="m-0"><?php echo e($tarea->titulo); ?></h6>
                            <span class="text-muted">Limite: <?php echo e(date('d/m/Y', strtotime($tarea->fechalimiteentrega))); ?></span>
                        </div>
                        <div class="acciones">
                            <a href="<?php echo e(route('profesor.tarea.entregas', $tarea->id)); ?>" class="btn btn-sm btn-outline"><i class="bi bi-people"></i> Entregas</a>
                            <a href="<?php echo e(route('profesor.tarea.editar', $tarea->id)); ?>" class="btn btn-sm btn-outline"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="<?php echo e(route('profesor.tarea.destroy', $tarea->id)); ?>" onsubmit="return confirm('Eliminar esta tarea?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-muted">Sin tareas.</p>
            <?php endif; ?>
        </details>
    </div>

    <div>
        <div class="card">
            <div class="card-body">
                <p><strong>Clase:</strong> <?php echo e($modulo->clase->nombre); ?></p>
                <p><strong>Codigo:</strong> <?php echo e($modulo->codigo); ?></p>
                <p class="m-0"><strong>Horas/semana:</strong> <?php echo e($modulo->horassemanales); ?></p>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\wissamchahir\Documents\Proyecto\rayuela\resources\views/profesor/modulo.blade.php ENDPATH**/ ?>