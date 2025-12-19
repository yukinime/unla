<!doctype html>
<html class="no-js" lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title><?php echo $__env->yieldContent('title'); ?> | Universitas Langlangbuana Karawang</title>
    <meta name="description" content="<?php echo $__env->yieldContent('meta_description', 'Formulir pendaftaran online Pascasarjana Unla Karawang'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="https://cdn.jsdelivr.net/gh/jalaliveindonesia/SDA@main/asset/logounla.png">

    
    <?php echo $__env->make('layouts.Frontend.style', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body>
    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Wrapper -->
    <div id="wrapper">

        <!-- Header -->
        <header>
            <?php echo $__env->make('ppdb::layouts.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </header>

        <!-- Main Content -->
        <main class="main-content">
            <?php echo $__env->yieldContent('content'); ?>
        </main>

        
        
        
        <!-- Why Section -->
        <?php echo $__env->yieldContent('why'); ?>

        <!-- Footer -->
        <footer>
            <?php echo $__env->make('ppdb::layouts.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </footer>
    </div>

    
    <?php echo $__env->make('layouts.Frontend.scripts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  <?php if(session('success')): ?>
    Swal.fire({
      icon: 'success',
      title: 'Pendaftaran Berhasil!',
      text: "<?php echo e(session('success')); ?>",
      showConfirmButton: false,
      timer: 3000
    });
  <?php endif; ?>

  <?php if(session('error')): ?>
    Swal.fire({
      icon: 'error',
      title: 'Oops!',
      text: "<?php echo e(session('error')); ?>",
      confirmButtonText: 'Coba Lagi'
    });
  <?php endif; ?>
</script>
</body>

</html>
<?php /**PATH /home/u690357568/domains/solusidigitalacademy.com/pasca/Modules/PPDB/Resources/views/layouts/master.blade.php ENDPATH**/ ?>