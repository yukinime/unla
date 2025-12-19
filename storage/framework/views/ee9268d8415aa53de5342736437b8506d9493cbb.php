<!doctype html>
<html class="no-js" lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    
    <!-- Title SEO -->
    <title><?php echo $__env->yieldContent('title'); ?> &#8211; Universitas Langlangbuana</title>
    
    <!-- Meta Description -->
    <meta name="description" content="Universitas Langlangbuana. Cari informasi lengkap kuliah Pascasarjana (S2) di UNLA Karawang. Temukan cara daftar, biaya kuliah, jurusan, akreditasi, serta kelebihan kuliah S2 murah di UNLA Karawang.">
    
    <!-- Meta Keywords -->
    <meta name="keywords" content="Universitas Langlangbuana, kuliah pascasarjana S2 UNLA Karawang, daftar kuliah S2 UNLA, biaya kuliah S2 UNLA Karawang, jurusan S2 UNLA Karawang, akreditasi UNLA Pascasarjana, kampus pascasarjana Karawang, cara daftar kuliah S2 Karawang, kuliah S2 murah UNLA">
    
    <!-- Author -->
    <meta name="author" content="Universitas Langlangbuana Karawang - Pascasarjana UNLA">
    
    <!-- Viewport -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Robots -->
    <meta name="robots" content="index, follow">
    
    <!-- Canonical -->
    <link rel="canonical" href="https://unla-karawang.solusidigitalacademy.com/">
    
    <!-- Open Graph (Facebook, WhatsApp, LinkedIn) -->
    <meta property="og:title" content="Kuliah Pascasarjana (S2) UNLA Karawang | Universitas Langlangbuana">
    <meta property="og:description" content="Informasi kuliah Pascasarjana (S2) di UNLA Karawang. Daftar sekarang untuk program S2 dengan biaya terjangkau, jurusan lengkap, dan akreditasi unggul.">
    <meta property="og:image" content="https://cdn.jsdelivr.net/gh/jalaliveindonesia/SDA@main/asset/logounla.png">
    <meta property="og:url" content="https://unla-karawang.solusidigitalacademy.com/">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Kuliah Pascasarjana (S2) UNLA Karawang | Universitas Langlangbuana">
    <meta name="twitter:description" content="Temukan informasi cara daftar, biaya, jurusan, dan akreditasi kuliah Pascasarjana (S2) UNLA Karawang.">
    <meta name="twitter:image" content="https://cdn.jsdelivr.net/gh/jalaliveindonesia/SDA@main/asset/logounla.png">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="https://cdn.jsdelivr.net/gh/jalaliveindonesia/SDA@main/asset/logounla.png">
    <meta name="google-site-verification" content="xpl_qnrTw9Dll5ELVo61WgxIJGLn7sDZpk3Y-i8d1wo" />
    
    <?php echo $__env->make('layouts.Frontend.style', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body data-framework="laravel" data-asset-path="<?php echo e(asset('Assets/Frontend/')); ?>/">
    <!-- Preloader Start Here -->
    <div id="preloader">
        <svg class="spinner" viewBox="0 0 50 50">
            <circle class="path" cx="25" cy="25" r="20" fill="none" stroke-width="4"></circle>
        </svg>
    </div>
    <!-- Preloader End Here -->
    
    <!-- Main Body Area Start Here -->
    <div id="wrapper">
        <?php echo $__env->yieldContent('content'); ?>
        
        <!-- Header Area Start Here -->
        <header>
            <?php echo $__env->make('frontend.content.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </header>
        <!-- Header Area End Here -->

        <!-- Slider 1 Area Start Here -->
        <div class="slider1-area overlay-default">
            <?php echo $__env->yieldContent('slider'); ?>
        </div>
        <!-- Slider 1 Area End Here -->
        
        <!-- About 1 Area Start Here -->
        <?php echo $__env->yieldContent('about'); ?>
        <!-- About 1 Area End Here -->

        <!-- Lecturers Area Start Here -->
        <?php echo $__env->yieldContent('guru'); ?>
        <!-- Lecturers Area End Here -->

        <!-- News and Event Area Start Here -->
        <?php echo $__env->yieldContent('beritaEvent'); ?>
        <!-- News and Event Area End Here -->
        
        <!-- Video Area Start Here -->
        <?php echo $__env->yieldContent('video'); ?>
        <!-- Video Area End Here -->

        <!-- Footer Area Start Here -->
        <footer>
            <?php echo $__env->make('frontend.content.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </footer>
        <!-- Footer Area End Here -->
    </div>
    <!-- Main Body Area End Here -->
    
    <?php echo $__env->make('layouts.Frontend.scripts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</body>

</html><?php /**PATH /home/u690357568/domains/solusidigitalacademy.com/pasca/resources/views/layouts/Frontend/app.blade.php ENDPATH**/ ?>