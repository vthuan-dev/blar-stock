<div class="modal custom--modal fade" id="signInfoModal" tabindex="-1" aria-labelledby="signInfoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
         <div class="modal-content">
              <div class="modal-header">
                   <h2 class="modal-title fs-5" id="signInfoModalLabel"></h2>
                   <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                   <div class="row g-3 align-items-center">
                        <div class="col-sm-12">
                             <label class="col-form--label"><?php echo app('translator')->get('Authentication required. Please sign in to proceed.'); ?></label>
                        </div>
                        
                        <div class="col-12">
                             <a href="<?php echo e(route('user.login.form')); ?>" class="btn btn--sm btn--base w-100"><?php echo app('translator')->get('Sign in'); ?></a>
                        </div>
                    </div>
              </div>
         </div>
    </div>
</div><?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/themes/primary/partials/signInModal.blade.php ENDPATH**/ ?>