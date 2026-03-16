<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'placeholder' => 'Search...',
    'dateSearch'  => 'no',
    'keySearch'   => 'yes',
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'placeholder' => 'Search...',
    'dateSearch'  => 'no',
    'keySearch'   => 'yes',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<form action="" method="GET" class="d-flex flex-wrap gap-2 justify-content-center">
    <?php if($keySearch == 'yes'): ?>
        <?php if (isset($component)) { $__componentOriginal3d99b255e59cd9caa5ffcc8c3b765f15 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3d99b255e59cd9caa5ffcc8c3b765f15 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.searchKeyField','data' => ['placeholder' => ''.e($placeholder).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('searchKeyField'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['placeholder' => ''.e($placeholder).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3d99b255e59cd9caa5ffcc8c3b765f15)): ?>
<?php $attributes = $__attributesOriginal3d99b255e59cd9caa5ffcc8c3b765f15; ?>
<?php unset($__attributesOriginal3d99b255e59cd9caa5ffcc8c3b765f15); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3d99b255e59cd9caa5ffcc8c3b765f15)): ?>
<?php $component = $__componentOriginal3d99b255e59cd9caa5ffcc8c3b765f15; ?>
<?php unset($__componentOriginal3d99b255e59cd9caa5ffcc8c3b765f15); ?>
<?php endif; ?>
    <?php endif; ?>

    <?php if($dateSearch == 'yes'): ?>
        <?php if (isset($component)) { $__componentOriginal60bf85661b8b6f8b83e2e31be061bff6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal60bf85661b8b6f8b83e2e31be061bff6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.searchDateField','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('searchDateField'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal60bf85661b8b6f8b83e2e31be061bff6)): ?>
<?php $attributes = $__attributesOriginal60bf85661b8b6f8b83e2e31be061bff6; ?>
<?php unset($__attributesOriginal60bf85661b8b6f8b83e2e31be061bff6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal60bf85661b8b6f8b83e2e31be061bff6)): ?>
<?php $component = $__componentOriginal60bf85661b8b6f8b83e2e31be061bff6; ?>
<?php unset($__componentOriginal60bf85661b8b6f8b83e2e31be061bff6); ?>
<?php endif; ?>
    <?php endif; ?>
</form><?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/components/searchForm.blade.php ENDPATH**/ ?>