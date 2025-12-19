
<?php $__env->startSection('title'); ?>
   Pascasarjana UNLA Karawang
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    
    
    <?php $__env->startSection('slider'); ?>
        <?php echo $__env->make('frontend.content.slider', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php $__env->stopSection(); ?>

    
    <?php $__env->startSection('about'); ?>
        <?php echo $__env->make('frontend.content.about', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php $__env->stopSection(); ?>

    
    <?php $__env->startSection('video'); ?>
        <?php echo $__env->make('frontend.content.video', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php $__env->stopSection(); ?>

    
    <?php $__env->startSection('guru'); ?>
        <?php echo $__env->make('frontend.content.guru', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php $__env->stopSection(); ?>

     
     <?php $__env->startSection('beritaEvent'); ?>
        <?php echo $__env->make('frontend.content.beritaEvent', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php $__env->stopSection(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.Frontend.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u690357568/domains/solusidigitalacademy.com/pasca/resources/views/frontend/welcome.blade.php ENDPATH**/ ?>