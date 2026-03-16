
<div class="col-12">
    <div class="custom--modal modal fade" id="decisionModal" tabindex="-1" aria-labelledby="decisionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
             <div class="modal-content">
                  <button type="button" class="btn btn--sm btn--icon btn-outline--secondary modal-close" data-bs-dismiss="modal" aria-label="Close"><i class="ti ti-x"></i></button>
                  <div class="modal-body modal-alert">
                       <div class="text-center">
                            <div class="modal-thumb">
                                 <img src="<?php echo e(asset('assets/admin/images/light.png')); ?>" alt="Image">
                            </div>
                            <h2 class="modal-title" id="decisionModalLabel"><?php echo app('translator')->get('Make Your Decision'); ?></h2>
                            <div class="onboarding-info question"></div>

                            <form action="" method="POST">
                                <?php echo csrf_field(); ?>

                                <div class="d-flex justify-content-center gap-2 mt-3">
                                    <button class="btn btn--sm btn--base" type="submit"><?php echo app('translator')->get('Yes'); ?></button>
                                    <button type="button" class="btn btn--sm btn-outline--base" data-bs-dismiss="modal"><?php echo app('translator')->get('No'); ?></button>
                                </div>
                            </form>
                       </div>
                  </div>
             </div>
        </div>
   </div>
</div>

<?php $__env->startPush('page-script'); ?>
    <script>
        (function ($) {
            "use strict";

            $(document).on('click','.decisionBtn', function () {
                let modal = $('#decisionModal');
                let data  = $(this).data();

                modal.find('.question').text(`${data.question}`);
                modal.find('form').attr('action', `${data.action}`);
                modal.modal('show');
            });
        })(jQuery);
    </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/components/decisionModal.blade.php ENDPATH**/ ?>