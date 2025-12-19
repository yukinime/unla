
<div class="slider" id="slider">
  <div class="slides" id="slides">
    <?php $__currentLoopData = $slider; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="slide">
      <!-- Teks kiri -->
      <div class="slide-content">
        <h2><?php echo e($slide->title); ?></h2>
        <h3><?php echo e($slide->desc); ?></h3>
      </div>
      <!-- Gambar kanan -->
      <div class="slide-image">
        <img src="<?php echo e(asset('storage/images/slider/' . $slide->image)); ?>" 
             alt="slide-<?php echo e($key+1); ?>" 
             loading="lazy">
      </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>

  <!-- Navigasi -->
  <button class="nav-btn prev" onclick="prevSlide()">❮</button>
  <button class="nav-btn next" onclick="nextSlide()">❯</button>

  <!-- Indicator -->
  <div class="indicators" id="indicators">
    <?php $__currentLoopData = $slider; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $images): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <button onclick="goToSlide(<?php echo e($key); ?>)"></button>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
</div>


<div class="service1-area">
    <div class="service1-inner-area">
        <div class="container">
            <div class="row service1-wrapper">
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 service-box1">
                    <div class="service-box-content">
                        <h3><a href="#">Jurusan Program</a></h3>
                        <p>Ilmu Pemerintahan, Ilmu Hukum, Manajemen dan Informatika</p>
                    </div>
                    <div class="service-box-icon">
                        <i class="fa fa-graduation-cap" aria-hidden="true"></i>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 service-box1">
                    <div class="service-box-content">
                        <h3><a href="#">Dosen Ahli</a></h3>
                        <p>Yang tersetifikasi S3 dan Tenaga Pengajar sebagai Guru Besar</p>
                    </div>
                    <div class="service-box-icon">
                        <i class="fa fa-user" aria-hidden="true"></i>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 service-box1">
                    <div class="service-box-content">
                        <h3><a href="#">Hybrid Learning</a></h3>
                        <p>Tersedia sistem pembelajaran E–Learning</p>
                    </div>
                    <div class="service-box-icon">
                        <i class="fa fa-book" aria-hidden="true"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div><?php /**PATH /home/u690357568/domains/solusidigitalacademy.com/pasca/resources/views/frontend/content/slider.blade.php ENDPATH**/ ?>