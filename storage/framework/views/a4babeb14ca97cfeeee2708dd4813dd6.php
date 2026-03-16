<!-- ========== Category Section Start ========== -->
<?php
    $categories = App\Models\Category::active()->orderBy('name')->get();
?>

<section class="category py-120">
    <div class="container">
         <div class="category__slider">
               <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('all.assets', ['category_id' => $category->id])); ?>" class="category__card">
                         <span class="category__card__icon">
                              <img src="<?php echo e(getImage(getFilePath('categories') . '/' . $category->image)); ?>" alt="<?php echo e(__($category->name)); ?>">
                         </span>
                         <span class="category__card__txt" title="<?php echo e(__($category->name)); ?>"><?php echo e(__(strLimit($category->name, 15))); ?></span>
                    </a>     
               <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
         </div>
    </div>
</section>
<!-- ========== Category Section End ========== --><?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/themes/primary/sections/category.blade.php ENDPATH**/ ?>