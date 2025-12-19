<div class="news-event-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 news-inner-area">
                <h2 class="title-default-left">Berita Terbaru</h2>
                <ul class="news-wrapper">
                    <?php $__currentLoopData = $berita; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $beritas): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li>
                            <div class="news-img-holder">
                                <a href="<?php echo e(route('detail.berita', $beritas->slug)); ?>"><img src="<?php echo e(asset('storage/images/berita/' .$beritas->thumbnail)); ?>" class="img-responsive" alt="news" style="max-height: 100px; max-weidth:100px"></a>
                            </div>
                            <div class="news-content-holder">
                                <h3><a href="<?php echo e(route('detail.berita', $beritas->slug)); ?>"><?php echo e($beritas->title); ?></a></h3>
                                <div class="post-date"><?php echo e(Carbon\Carbon::parse($beritas->created_at)->format('d F Y')); ?></div>
                            </div>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
                <div class="news-btn-holder">
                    <a href="<?php echo e(route('berita')); ?>" class="view-all-accent-btn">Lihat Semua</a>
                </div>
            </div>

            
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 event-inner-area">
                <h2 class="title-default-left">Events Terbaru</h2>
                <ul class="event-wrapper">
                    <?php $__currentLoopData = $event; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $events): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="wow bounceInUp" data-wow-duration="2s" data-wow-delay=".1s">
                            <div class="event-calender-wrapper">
                                <div class="event-calender-holder">
                                    <h3><?php echo e(Carbon\Carbon::parse($events->acara)->format('d')); ?></h3>
                                    <p><?php echo e(Carbon\Carbon::parse($events->acara)->format('M')); ?></p>
                                    <span><?php echo e(Carbon\Carbon::parse($events->acara)->format('Y')); ?></span>
                                </div>
                            </div>
                            <div class="event-content-holder">
                                <h3><a href="<?php echo e(route('detail.event', $events->slug)); ?>"><?php echo e($events->title); ?></a></h3>
                                <p> <?php echo e($events->desc); ?> </p>
                                <ul>
                                    <li><?php echo e(Carbon\Carbon::parse($events->acara)->format('h:i')); ?> - Selesai</li>
                                    <li><?php echo e($events->lokasi); ?></li>
                                </ul>
                            </div>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
                <div class="event-btn-holder">
                    <a href="<?php echo e(route('event')); ?>" class="view-all-primary-btn">View All</a>
                </div>
            </div>
        </div>
    </div>
</div>

  <section class="cta-section">
    <h2>Pendaftaran Mahasiswa Baru</h2>
    <p>Bergabunglah bersama Pascasarjana Universitas Langlangbuana dan wujudkan masa depan akademik Anda. 
       Daftarkan diri Anda sekarang untuk mendapatkan kesempatan terbaik!</p>
    <a href="pmb" class="cta-button">
      <i class="fa-solid fa-user-graduate"></i> Daftar Sekarang
    </a>
  </section><?php /**PATH /home/u690357568/domains/solusidigitalacademy.com/pasca/resources/views/frontend/content/beritaEvent.blade.php ENDPATH**/ ?>