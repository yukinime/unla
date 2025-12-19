
  <div class="lecturers-area">
    <!--<div class="container">
        <h2 class="title-default-left">Pengajar</h2>
    </div>-->
    <div class="container">
        <div class="rc-carousel" data-loop="true" data-items="4" data-margin="30" data-autoplay="false" data-autoplay-timeout="10000" data-smart-speed="2000" data-dots="false" data-nav="true" data-nav-speed="false" data-r-x-small="1" data-r-x-small-nav="true" data-r-x-small-dots="false" data-r-x-medium="2" data-r-x-medium-nav="true" data-r-x-medium-dots="false" data-r-small="3" data-r-small-nav="true" data-r-small-dots="false" data-r-medium="4" data-r-medium-nav="true" data-r-medium-dots="false" data-r-large="4" data-r-large-nav="true" data-r-large-dots="false">
            <?php $__currentLoopData = $pengajar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pengajars): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="single-item">
                    <div class="lecturers1-item-wrapper">
                        <div class="lecturers-img-wrapper">
                            <a href="#"><img class="img-responsive" src="<?php echo e(asset('storage/images/profile/' .$pengajars->foto_profile)); ?>" alt="team"></a>
                        </div>
                        <div class="lecturers-content-wrapper">
                            <h3 class="item-title"><a href="#"><?php echo e($pengajars->name); ?></a></h3>
                            <span class="item-designation"><?php echo e($pengajars->userDetail->mengajar); ?></span>
                            <ul class="lecturers-social">
                                <li><a href="<?php echo e($pengajars->userDetail->website); ?>" target="_blank"><i class="fa fa-globe" aria-hidden="true"></i></a></li>
                                <li><a href="mailto:<?php echo e($pengajars->email); ?>"><i class="fa fa-envelope-o" aria-hidden="true"></i></a></li>
                                <li><a href="<?php echo e('https://www.linkedin.com/in',$pengajars->linkedln); ?>" target="_blank"><i class="fa fa-linkedin" aria-hidden="true"></i></a></li>
                                <li><a href="<?php echo e('https://www.twitter.com/',$pengajars->twitter); ?>" target="_blank"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                                <li><a href="<?php echo e('https://www.facebook.com/',$pengajars->facebook); ?>" target="_blank"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                                <li><a href="<?php echo e('https://www.instagram.com/',$pengajars->instagram); ?>" target="_blank"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> 
        </div>
    </div>

     <div class="container py-5">
    <h2 class="program-title">Program Pilihan</h2>
    <div class="row">
      <!-- Magister -->
      <div class="col-lg-6 col-md-12 program-section mb-4">
        <h3>Magister (S2)</h3>
        <div class="row">
          <div class="col-sm-6">
            <div class="card-program">
              <img src="https://pasca.unla.ac.id/wp-content/uploads/2024/10/ilmupemerintahan.png" alt="Magister Ilmu Pemerintahan">
              <span>Magister Ilmu Pemerintahan</span>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="card-program">
              <img src="https://pasca.unla.ac.id/wp-content/uploads/2024/10/ilmuhukum.png" alt="Magister Ilmu Hukum">
              <span>Magister Ilmu Hukum</span>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="card-program">
              <img src="https://pasca.unla.ac.id/wp-content/uploads/2024/10/manajemen.png" alt="Magister Manajemen">
              <span>Magister Manajemen</span>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="card-program">
              <img src="https://pasca.unla.ac.id/wp-content/uploads/2024/10/informatika.png" alt="Magister Informatika">
              <span>Magister Informatika</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Doktor -->
      <div class="col-lg-6 col-md-12 program-section mb-4">
        <h3>Doktor (S3)</h3>
        <div class="row">
          <div class="col-sm-6">
            <div class="card-program">
              <img src="https://pasca.unla.ac.id/wp-content/uploads/2024/10/ilmupemerintahan.png" alt="Doktor Ilmu Pemerintahan">
              <span>Doktor Ilmu Pemerintahan</span>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="card-program">
              <img src="https://pasca.unla.ac.id/wp-content/uploads/2024/10/ilmuhukum.png" alt="Doktor Ilmu Hukum">
              <span>Doktor Ilmu Hukum</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>

<div class="counter-area bg-primary-deep" style="background-image: url(<?php echo e(asset('https://pasca.unla.ac.id/wp-content/uploads/2024/10/admisi.png')); ?>);">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 counter1-box wow fadeInUp" data-wow-duration=".5s" data-wow-delay=".20s">
                <h2 class="about-counter title-bar-counter" data-num="95">95</h2>
                <p>Dosen</p>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 counter1-box wow fadeInUp" data-wow-duration=".5s" data-wow-delay=".40s">
                <h2 class="about-counter title-bar-counter" data-num="150">150</h2>
                <p>Mahasiswa Aktif</p>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 counter1-box wow fadeInUp" data-wow-duration=".5s" data-wow-delay=".60s">
                <h2 class="about-counter title-bar-counter" data-num="200">200</h2>
                <p>Jurnal</p>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 counter1-box wow fadeInUp" data-wow-duration=".5s" data-wow-delay=".80s">
                <h2 class="about-counter title-bar-counter" data-num="700">700</h2>
                <p>Alumni</p>
            </div>
        </div>
    </div>
</div>
<?php /**PATH /home/u690357568/domains/solusidigitalacademy.com/pasca/resources/views/frontend/content/guru.blade.php ENDPATH**/ ?>