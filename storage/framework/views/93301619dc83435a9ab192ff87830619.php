
<?php $__env->startSection('title','Editor semanal (CU13)'); ?>

<?php $__env->startSection('content'); ?>
  <div class="app-container" style="display:grid;gap:16px">
    <div class="card">
      <h2 style="margin:0">Editor semanal (CU13)</h2>
      <div class="legend" style="margin-top:8px">
        <span class="pill"><span class="dot dot--disp"></span> Disponibilidad docente</span>
        <span class="pill"><span class="dot dot--ok"></span> OK</span>
        <span class="pill"><span class="dot dot--warn"></span> Advertencia</span>
        <span class="pill"><span class="dot dot--err"></span> Conflicto</span>
      </div>
    </div>

    <?php if (isset($component)) { $__componentOriginald03a10bd9f3059babfbd590c25ea5fc0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald03a10bd9f3059babfbd590c25ea5fc0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.cu13.filters','data' => ['periodos' => $periodos,'docentes' => $docentes,'aulas' => $aulas,'gridUrl' => route('cargas.grid'),'checkUrl' => route('cargas.check'),'dragUrl' => route('cargas.drag')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('cu13.filters'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['periodos' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($periodos),'docentes' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($docentes),'aulas' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($aulas),'grid-url' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('cargas.grid')),'check-url' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('cargas.check')),'drag-url' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('cargas.drag'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald03a10bd9f3059babfbd590c25ea5fc0)): ?>
<?php $attributes = $__attributesOriginald03a10bd9f3059babfbd590c25ea5fc0; ?>
<?php unset($__attributesOriginald03a10bd9f3059babfbd590c25ea5fc0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald03a10bd9f3059babfbd590c25ea5fc0)): ?>
<?php $component = $__componentOriginald03a10bd9f3059babfbd590c25ea5fc0; ?>
<?php unset($__componentOriginald03a10bd9f3059babfbd590c25ea5fc0); ?>
<?php endif; ?>

    <div class="card" style="display:grid;grid-template-columns:280px 1fr;gap:16px">
      <?php if (isset($component)) { $__componentOriginal2128a2b7da303c0c1f9c9dbd2d669393 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2128a2b7da303c0c1f9c9dbd2d669393 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.cu13.aula-palette','data' => ['aulas' => $aulas]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('cu13.aula-palette'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['aulas' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($aulas)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2128a2b7da303c0c1f9c9dbd2d669393)): ?>
<?php $attributes = $__attributesOriginal2128a2b7da303c0c1f9c9dbd2d669393; ?>
<?php unset($__attributesOriginal2128a2b7da303c0c1f9c9dbd2d669393); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2128a2b7da303c0c1f9c9dbd2d669393)): ?>
<?php $component = $__componentOriginal2128a2b7da303c0c1f9c9dbd2d669393; ?>
<?php unset($__componentOriginal2128a2b7da303c0c1f9c9dbd2d669393); ?>
<?php endif; ?>
      <div style="display:grid;gap:12px">
        <?php if (isset($component)) { $__componentOriginal155b8cb8db23b6e03001db0463cda8ff = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal155b8cb8db23b6e03001db0463cda8ff = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.cu13.savebar','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('cu13.savebar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal155b8cb8db23b6e03001db0463cda8ff)): ?>
<?php $attributes = $__attributesOriginal155b8cb8db23b6e03001db0463cda8ff; ?>
<?php unset($__attributesOriginal155b8cb8db23b6e03001db0463cda8ff); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal155b8cb8db23b6e03001db0463cda8ff)): ?>
<?php $component = $__componentOriginal155b8cb8db23b6e03001db0463cda8ff; ?>
<?php unset($__componentOriginal155b8cb8db23b6e03001db0463cda8ff); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal4e85fc2dd2f0c1db79f9f15fd5a2313f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4e85fc2dd2f0c1db79f9f15fd5a2313f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.cu13.week-grid','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('cu13.week-grid'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4e85fc2dd2f0c1db79f9f15fd5a2313f)): ?>
<?php $attributes = $__attributesOriginal4e85fc2dd2f0c1db79f9f15fd5a2313f; ?>
<?php unset($__attributesOriginal4e85fc2dd2f0c1db79f9f15fd5a2313f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4e85fc2dd2f0c1db79f9f15fd5a2313f)): ?>
<?php $component = $__componentOriginal4e85fc2dd2f0c1db79f9f15fd5a2313f; ?>
<?php unset($__componentOriginal4e85fc2dd2f0c1db79f9f15fd5a2313f); ?>
<?php endif; ?>
      </div>
    </div>
  </div>

  <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css','resources/js/app.js']); ?>
  <script>document.addEventListener('DOMContentLoaded',()=>{ window.CU13?.initCU13Editor?.() })</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Proyecto\CargaHorariaFict\resources\views/carga/editor-semanal.blade.php ENDPATH**/ ?>