<?php $googleCaptcha = loadReCaptcha() ?>

<?php if($googleCaptcha): ?>
    <div class="mb-3">
        <?php echo $googleCaptcha ?>
    </div>
<?php endif; ?>

<?php if($googleCaptcha): ?>
    <?php $__env->startPush('page-script'); ?>
        <script>
            (function($){
                "use strict"
                $('.verify-gcaptcha').on('submit',function(){
                    var response = grecaptcha.getResponse();
                    if (response.length == 0) {
                        document.getElementById('g-recaptcha-error').innerHTML = '<span class="text-danger"><?php echo app('translator')->get("Captcha field is required."); ?></span>';
                        return false;
                    }
                    return true;
                });
            })(jQuery);
        </script>
    <?php $__env->stopPush(); ?>
<?php endif; ?>
<?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/partials/captcha.blade.php ENDPATH**/ ?>