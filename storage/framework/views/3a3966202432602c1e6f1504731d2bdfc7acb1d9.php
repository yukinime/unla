<div class="video-area overlay-video bg-common-style" 
     style="background-image: url('<?php echo e(asset('https://pasca.unla.ac.id/wp-content/uploads/2024/11/mapsunla.png')); ?>');">
    <?php if($video != NULL): ?>
        <div class="container">
            <div class="video-content">
                <h2 class="video-title"><?php echo e($video->title); ?></h2>
                <p class="video-sub-title"><?php echo e($video->desc); ?></p>

                <div class="map-responsive wow bounceInUp" data-wow-duration="2s" data-wow-delay=".1s">
                    <iframe 
                        src="<?php echo e($video->url); ?>" 
                        style="border:0;" 
                        allowfullscreen 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<style>.map-responsive {
    overflow: hidden;
    padding-bottom: 56.25%; /* rasio 16:9 */
    position: relative;
    height: 0;
}
.map-responsive iframe {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}
</style>
<?php /**PATH /home/u690357568/domains/solusidigitalacademy.com/pasca/resources/views/frontend/content/video.blade.php ENDPATH**/ ?>