

<?php $__env->startSection('content'); ?>
<div class="app-container">
  <div class="card">
    <h1 class="text-xl font-bold mb-2">Generar códigos QR de asistencia</h1>
    <p class="text-muted mb-4">
      Selecciona una carga horaria para generar el QR que el docente escaneará
      al inicio de su clase.
    </p>

    <div class="coor-table-wrap">
      <table class="min-w-full coor-recent" style="width:100%">
        <thead>
          <tr>
            <th class="coor-th">ID carga</th>
            <th class="coor-th">Docente</th>
            <th class="coor-th">Aula</th>
            <th class="coor-th">Día</th>
            <th class="coor-th">Horario</th>
            <th class="coor-th" style="width:160px"></th>
          </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
          <?php $__empty_1 = true; $__currentLoopData = $cargas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
              <td class="coor-td"><?php echo e($c->id_carga); ?></td>
              <td class="coor-td">
                <?php echo e($c->docente->nro_documento ?? 'Docente '.$c->id_docente); ?>

              </td>
              <td class="coor-td">
                <?php echo e($c->aula->nombre_aula ?? 'Aula '.$c->id_aula); ?>

              </td>
              <td class="coor-td"><?php echo e($c->dia_semana); ?></td>
              <td class="coor-td"><?php echo e($c->hora_inicio); ?> – <?php echo e($c->hora_fin); ?></td>
              <td class="coor-td">
                <a href="<?php echo e(route('coordinador.asistencia.qr', ['carga' => $c->id_carga])); ?>"
                   class="btn btn--primary">
                  📷 Generar QR
                </a>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
              <td colspan="6" class="coor-td text-center text-muted">
                No hay cargas registradas para generar QR.
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Proyecto\CargaHorariaFict\resources\views/asistencia/selector_qr.blade.php ENDPATH**/ ?>