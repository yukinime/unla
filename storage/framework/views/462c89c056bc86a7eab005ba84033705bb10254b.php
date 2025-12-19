<div class="about1-area py-5">
    <?php if($about != NULL): ?>
        <div class="container">
            <div class="row align-items-center">
                <!-- Text -->
                <div class="col-lg-6 col-md-12 mb-4 mb-lg-0 text-center text-lg-start">
                    <h1 class="about-title fw-bold wow fadeInUp" data-wow-duration="1s" data-wow-delay=".2s">
                        <?php echo e($about->title); ?>

                    </h1>
                    <p class="about-sub-title text-muted wow fadeInUp" data-wow-duration="1s" data-wow-delay=".3s">
                        <?php echo e($about->desc); ?>

                    </p>
                </div>

                <!-- Image -->
                <div class="col-lg-6 col-md-12 text-center">
                    <div class="about-img-holder wow fadeInUp" data-wow-duration="1.5s" data-wow-delay=".4s">
                        <img src="<?php echo e(asset('storage/images/about/' .$about->image)); ?>" 
                             alt="about" 
                             class="about-img"/>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<style>.about1-area {
  background: #f9fafc;
}

.about-title {
  font-size: 46px;
  color: #002147;
  margin-bottom: 1rem;
          line-height: 1.2;
}

.about-sub-title {
  font-size: 15px;
  line-height: 1.6;
}

.about-img-holder {
  position: relative;
  display: inline-block;
  max-width: 100%;
}

.about-img {
  max-width: 100%;
  height: auto;
  border-radius: 1rem;
  box-shadow: 0 8px 20px rgba(0,0,0,0.1);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.about-img:hover {
  transform: scale(1.03);
  box-shadow: 0 12px 30px rgba(0,0,0,0.15);
}

/* Responsiveness */
@media (max-width: 767px) {
  .about-title {
    font-size: 46px;
    text-align: center;
  }

  .about-sub-title {
    text-align: center;
    font-size: 15px;
  }

  .about-img {
    border-radius: .75rem;
  }
}
</style><?php /**PATH /home/u690357568/domains/solusidigitalacademy.com/pasca/resources/views/frontend/content/about.blade.php ENDPATH**/ ?>