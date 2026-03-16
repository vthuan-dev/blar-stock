<?php $__env->startSection('frontend'); ?>
    <div class="dashboard">
        <?php echo $__env->make($activeTheme . 'user.sections.banner', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="container">
            <?php echo $__env->make($activeTheme . 'user.sections.nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <?php echo $__env->yieldContent('auth'); ?>
        </div>   
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make($activeTheme . 'layouts.frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/themes/primary/layouts/auth.blade.php ENDPATH**/ ?>