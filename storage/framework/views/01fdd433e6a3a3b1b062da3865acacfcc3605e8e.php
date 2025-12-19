

<?php $__env->startSection('title'); ?>
    Profile Sekolah
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php $__env->startSection('about'); ?>
        <div class="container">
            <?php if($profile): ?>
                <div style="margin-top: 5%; margin-bottom:3%">
                    <img src="<?php echo e(asset('storage/images/profileSekolah/' .$profile->image)); ?>" class="img-responsive" style="max-height:500px; width:100%; object-fit:cover">
                </div>
                <h2 class="title-center"><?php echo e($profile->title); ?></h2>
                <p class="sub-title-full-width"><?php echo e($profile->content); ?></p>
            <?php else: ?>
                <img src="<?php echo e(asset('Assets/Frontend/img/empty.svg')); ?>" class="img-responsive" style="object-fit:cover; margin-top:5% !important; display: block;
            margin: 0 auto;">
            <?php endif; ?>
        </div>
    <?php $__env->stopSection(); ?>

    
    <?php $__env->startSection('guru'); ?>
        <?php echo $__env->make('frontend.content.guru', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php $__env->stopSection(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.Frontend.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u690357568/domains/solusidigitalacademy.com/pasca/resources/views/frontend/content/profileSekolah.blade.php ENDPATH**/ ?>