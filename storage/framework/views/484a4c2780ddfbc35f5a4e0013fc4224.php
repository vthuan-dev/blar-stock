<?php
    $user             = auth()->user();
    $defaultUserCover = getSiteData('default_user_cover.content', true);
    $socialAccounts   = App\Models\SocialProfile::active()->where('user_id', $user->id)->latest()->limit(4)->get();
?>

<div class="user-profile__banner dashboard__banner bg-img" id="coverImageContainer" data-background-image="<?php echo e($user->cover_image ? getImage(getFilePath('userCover') . '/' . $user->cover_image, getFileSize('userCover')) : getImage($activeThemeTrue . 'images/site/default_user_cover/' . $defaultUserCover?->data_info?->image, '1920x500')); ?>">
    <div class="update-cover-image">
        <input type="file" id="updateCoverImage">
        <label for="updateCoverImage"><i class="ti ti-photo-up"></i></label>
    </div>
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-4">
                <div class="user-profile__banner__profile">
                    <div class="user-profile__banner__profile__img">
                        <img id="profileImage" src="<?php echo e(getImage(getFilePath('userProfile') . '/' . $user->image, getFileSize('userCover'), true)); ?>" alt="Phinex">
                        <input type="file" id="updateProfileImage">
                        <label for="updateProfileImage"><i class="ti ti-photo-up"></i></label>
                    </div>
                    <div class="user-profile__banner__profile__txt">
                        <h2 class="user-profile__banner__profile__title"><?php echo e(__($user->fullname)); ?></h2>
                        <span class="user-profile__banner__profile__info"><?php echo app('translator')->get('Member since'); ?> <?php echo e(showDateTime($user->created_at, 'Y')); ?></span>
                        <div class="d-flex gap-2 mb-3">
                            <a href="<?php echo e(route('user.profile')); ?>" class="btn btn--sm btn--base py-0"><small><i class="ti ti-edit"></i></small> <?php echo app('translator')->get('Edit Profile'); ?></a>
                        </div>
                        <ul class="social-list">
                            <?php $__currentLoopData = $socialAccounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="social-list__item"><a href="<?php echo e($account->url); ?>" class="social-list__link flex-center"><?php echo $account->icon; ?></a> </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="user-profile__banner__info">
                    <?php if($user->author_status == ManageStatus::AUTHOR_APPROVED): ?>
                        <div class="user-profile__banner__info__single">
                            <span class="user-profile__banner__info__number"><?php echo e(formatNumber($user->approvedImages->count())); ?> <?php echo app('translator')->get('Assets'); ?></span>
                            <span class="user-profile__banner__info__name">
                                <?php
                                    $excludedColumns = ['slug', 'image', 'collection_image', 'video', 'supported_file_extension', 'type', 'created_at', 'updated_at'];
                                    $fileTypes       = App\Models\FileType::active()->select(getSelectedColumns('file_types', $excludedColumns))->withCount(['approvedImages' => fn($query) => $query->where('user_id', $user->id)])->orderBy('name')->get();
                                ?>

                                <?php $__currentLoopData = $fileTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fileType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span title="<?php echo e(__(ucfirst($fileType->name))); ?>"><?php echo $fileType->icon; ?> <?php echo e(formatNumber($fileType->approved_images_count)); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </span>
                        </div>

                        <div class="user-profile__banner__info__single">
                            <span class="user-profile__banner__info__number"><?php echo e(formatNumber($user->total_others_download)); ?></span>
                            <span class="user-profile__banner__info__name"><span><i class="ti ti-download"></i> <?php echo app('translator')->get('Downloads'); ?></span></span>
                        </div>
                        
                    <?php elseif($user->author_status == ManageStatus::NO): ?>
                        <div class="user-profile__banner__info__single">
                            <span class="user-profile__banner__info__number"><?php echo e(formatNumber($user->total_self_download)); ?></span>
                            <span class="user-profile__banner__info__name"><span><i class="ti ti-download"></i> <?php echo app('translator')->get('Downloads'); ?></span></span>
                        </div>

                        <div class="user-profile__banner__info__single">
                            <span class="user-profile__banner__info__number"><?php echo e(formatNumber($user->total_following)); ?></span>
                            <span class="user-profile__banner__info__name"><span><i class="ti ti-users-group"></i> <?php echo app('translator')->get('Following'); ?></span></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('page-script'); ?>
    <script>
        (function($) {
            'use strict';

            $('#updateProfileImage').on('change', function(event) {
                event.preventDefault();

                let fileInput = event.target.files[0];

                let data = new FormData();
                data.append('profile_image', fileInput);
                data.append('_token', '<?php echo e(csrf_token()); ?>');

                $.ajax({
                    type       : "POST",
                    url        : "<?php echo e(route('user.profile.image.upload')); ?>",
                    data       : data,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        if (response.success) {
                            $('#profileImage').attr('src', response.image_url);
                            showToasts('success', response.message);
                        } else {
                            showToasts('error', response.message);
                        }
                    },
                    error: function() {
                        showToasts('error', 'Something went wrong');
                    }
                });
            });

            $('#updateCoverImage').on('change', function(event) {
                event.preventDefault();

                let fileInput = event.target.files[0];

                let data = new FormData();
                data.append('cover_image', fileInput);
                data.append('_token', '<?php echo e(csrf_token()); ?>');

                $.ajax({
                    type       : "POST",
                    url        : "<?php echo e(route('user.cover.image.upload')); ?>",
                    data       : data,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        if (response.success) {
                            $('#coverImageContainer').css('background-image', `url(${response.image_url})`);
                            showToasts('success', response.message);
                        } else {
                            showToasts('error', response.message);
                        }
                    },
                    error: function() {
                        showToasts('error', 'Something went wrong');
                    }
                });
            });

        })(jQuery);
    </script>
<?php $__env->stopPush(); ?><?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/themes/primary/user/sections/banner.blade.php ENDPATH**/ ?>