<?php
    $onDemandPack = $imagePacks->firstWhere('quantity', 2);
?>

<?php if($onDemandPack): ?>
<!-- Option 1: On demand images (DB) -->
<div class="purchase-option on-demand-option">
    <label class="option-radio-label">
        <input type="radio" name="purchase_type" value="on_demand"
               class="option-radio"
               data-pack-id="<?php echo e($onDemandPack->id); ?>"
               data-quantity="<?php echo e($onDemandPack->quantity); ?>"
               data-price="<?php echo e($onDemandPack->price); ?>"
               data-enhanced-price="<?php echo e($onDemandPack->enhanced_license_price ?? 0); ?>">
        <div class="option-content">
            <div class="option-left">
                <span class="option-title"><?php echo e($onDemandPack->quantity); ?> <?php echo app('translator')->get('on demand images'); ?></span>
                <span class="option-subtitle" id="on-demand-subtitle"><?php echo e($setting->cur_sym); ?><?php echo e($onDemandPack->price); ?> <?php echo app('translator')->get('no commitment'); ?></span>
            </div>
            <div class="option-right">
                <span class="option-price" id="on-demand-price"><?php echo e($setting->cur_sym); ?><?php echo e(number_format($onDemandPack->price / $onDemandPack->quantity, 2)); ?></span>
                <span class="option-unit"><?php echo app('translator')->get('per image'); ?></span>
            </div>
        </div>
    </label>

    <!-- Enhanced License Checkbox -->
    <div class="enhanced-checkbox-wrapper">
        <label class="enhanced-checkbox-label">
            <input type="checkbox" class="enhanced-checkbox" id="on-demand-enhanced">
            <span><?php echo app('translator')->get('Upgrade to Enhanced License'); ?></span>
            <i class="ti ti-info-circle"></i>
        </label>
    </div>
</div>

<!-- Divider -->
<div class="option-divider"></div>
<?php endif; ?>

<!-- Option 2: One time purchase -->
<div class="purchase-option one-time-option">
    <label class="option-radio-label">
        <input type="radio" name="purchase_type" value="one_time" class="option-radio" checked>
        <div class="option-content">
            <div class="option-left">
                <span class="option-title"><?php echo app('translator')->get('One time purchase'); ?></span>
            </div>
            <div class="option-right">
                <span class="option-price" id="one-time-price"><?php echo e($setting->cur_sym); ?><?php echo e($imagePacks->firstWhere('quantity', 1)?->price ?? $imagePacks->first()?->price ?? 0); ?></span>
            </div>
        </div>
    </label>

    <!-- Enhanced License Checkbox -->
    <div class="enhanced-checkbox-wrapper">
        <label class="enhanced-checkbox-label">
            <input type="checkbox" class="enhanced-checkbox" id="one-time-enhanced">
            <span><?php echo app('translator')->get('Upgrade to Enhanced License'); ?></span>
            <i class="ti ti-info-circle"></i>
        </label>
    </div>

    <!-- Pack Selector -->
    <div class="pack-selector-v2">
        <p class="pack-selector-label">
            <?php echo app('translator')->get('Need multiple images? Save with an image pack.'); ?>
        </p>
        <div class="pack-buttons-row">
            <?php if($imagePacks->isNotEmpty()): ?>
                <?php $__currentLoopData = $imagePacks->whereIn('quantity', [1, 3, 5, 10, 25]); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pack): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button type="button"
                            class="pack-btn-v2 <?php if($pack->quantity == 1): ?> active <?php endif; ?>"
                            data-pack-id="<?php echo e($pack->id); ?>"
                            data-quantity="<?php echo e($pack->quantity); ?>"
                            data-price="<?php echo e($pack->price); ?>"
                            data-enhanced-price="<?php echo e($pack->enhanced_license_price ?? 0); ?>">
                        <?php echo e($pack->quantity); ?> <?php echo e($pack->quantity == 1 ? 'image' : ''); ?>

                    </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        </div>
    </div>
</div><?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/themes/primary/partials/image-pricing-section.blade.php ENDPATH**/ ?>