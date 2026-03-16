<nav class="navbar dashboard-navbar">
     <ul class="navbar-nav ms-lg-0 m-auto">
          <li class="nav-item">
               <a class="nav-link" href="<?php echo e(route('user.home')); ?>"><span class="nav-link__icon"><i class="ti ti-layout-dashboard"></i></span> <span class="nav-link__txt"><?php echo app('translator')->get('Dashboard'); ?></span></a>
          </li>

          <?php if(auth()->user()->author_status == ManageStatus::NO || auth()->user()->author_status == ManageStatus::IS_NOT_AUTHOR): ?>
               
               <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('user.download.history')); ?>"><span class="nav-link__icon"><i class="ti ti-download"></i></span> <span class="nav-link__txt"><?php echo app('translator')->get('Downloads'); ?></span></a>
               </li>
          <?php endif; ?>

          <?php if(auth()->user()->author_status == ManageStatus::AUTHOR_APPROVED): ?>
               <li class="nav-item custom--dropdown">
                    <span class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                         <span class="nav-link__icon"><i class="ti ti-triangle-square-circle"></i></span> <span class="nav-link__txt"><?php echo app('translator')->get('Manage Assets'); ?></span>
                    </span>
                    <ul class="dropdown-menu">
                         <li><a class="dropdown-item" href="<?php echo e(route('user.asset.pending')); ?>"><?php echo app('translator')->get('Pending Assets'); ?></a></li>
                         <li><a class="dropdown-item" href="<?php echo e(route('user.asset.rejected')); ?>"><?php echo app('translator')->get('Rejected Assets'); ?></a></li>
                         <li><a class="dropdown-item" href="<?php echo e(route('user.asset.approved')); ?>"><?php echo app('translator')->get('Approved Assets'); ?></a></li>
                         <li><a class="dropdown-item" href="<?php echo e(route('user.asset.index')); ?>"><?php echo app('translator')->get('All Assets'); ?></a></li>
                    </ul>
               </li>
          <?php elseif(auth()->user()->author_status == ManageStatus::AUTHOR_PENDING): ?>
               <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('user.author.info')); ?>"><span class="nav-link__icon"><i class="ti ti-user-circle"></i></span> <span class="nav-link__txt"><?php echo app('translator')->get('Contributor Info'); ?></span></a>
               </li>
          <?php elseif(auth()->user()->author_status == ManageStatus::IS_NOT_AUTHOR || auth()->user()->author_status == ManageStatus::AUTHOR_REJECTED): ?>
               <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('user.author.form')); ?>"><span class="nav-link__icon"><i class="ti ti-user-circle"></i></span> <span class="nav-link__txt"><?php echo app('translator')->get('Apply to Contributor'); ?></span></a>
               </li>
          <?php endif; ?>
          
          <li class="nav-item custom--dropdown">
               <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="nav-link__icon"><i class="ti ti-report-money"></i></span> <span class="nav-link__txt"><?php echo app('translator')->get('Finances'); ?></span>
               </a>
               <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="<?php echo e(route('user.deposit.index')); ?>"><?php echo app('translator')->get('Deposit'); ?></a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('user.deposit.history')); ?>"><?php echo app('translator')->get('Deposit History'); ?></a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('user.withdraw.methods')); ?>"><?php echo app('translator')->get('Withdraw'); ?></a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('user.withdraw.index')); ?>"><?php echo app('translator')->get('Withdraw History'); ?></a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('user.transactions')); ?>"><?php echo app('translator')->get('Transactions'); ?></a></li>
                    <?php if(auth()->user()->author_status == ManageStatus::AUTHOR_APPROVED): ?>
                              <li><a class="dropdown-item" href="<?php echo e(route('user.author.donations')); ?>"><?php echo app('translator')->get('Donation Logs'); ?></a></li>
                              <li><a class="dropdown-item" href="<?php echo e(route('user.author.earnings')); ?>"><?php echo app('translator')->get('Earning Logs'); ?></a></li>
                    <?php endif; ?>
                    <li><a class="dropdown-item" href="<?php echo e(route('user.payment.history')); ?>"><?php echo app('translator')->get('Payment History'); ?></a></li>
               </ul>
          </li>
          <li class="nav-item custom--dropdown">
               <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="nav-link__icon"><i class="ti ti-user-cog"></i></span> <span class="nav-link__txt"><?php echo app('translator')->get('Account'); ?></span>
               </a>
               <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="<?php echo e(route('user.profile')); ?>"><?php echo app('translator')->get('Profile Settings'); ?></a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('user.social.profile')); ?>"><?php echo app('translator')->get('Social Profiles'); ?></a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('user.change.password')); ?>"><?php echo app('translator')->get('Change Password'); ?></a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('user.twofactor.form')); ?>"><?php echo app('translator')->get('2FA Security'); ?></a></li>
               </ul>
          </li>
     </ul>
</nav><?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/themes/primary/user/sections/nav.blade.php ENDPATH**/ ?>