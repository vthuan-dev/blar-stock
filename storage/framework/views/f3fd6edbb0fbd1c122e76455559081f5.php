<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['placeholder' => 'Search...']));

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

foreach (array_filter((['placeholder' => 'Search...']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<div class="input--group">
    <input type="search" class="form--control form--control--sm" name="search" value="<?php echo e(request()->search); ?>" placeholder="<?php echo e(__($placeholder)); ?>">
    <button class="btn btn--sm btn--icon btn--base" type="submit"><i class="ti ti-search"></i></button>
</div><?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/components/searchKeyField.blade.php ENDPATH**/ ?>