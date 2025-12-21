<?php
// includes/event-card-item.php
// File ini digunakan oleh index.php untuk merender setiap item event dalam loop
?>
<div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
    <div class="course-item bg-light h-100 shadow-sm overflow-hidden" style="border-radius: 15px; transition: transform 0.3s ease;">
        <div class="position-relative overflow-hidden">
            <img class="img-fluid w-100" src="<?php echo htmlspecialchars($event['image_url']); ?>" alt="<?php echo htmlspecialchars($event['title']); ?>" style="height: 240px; object-fit: cover;">
            
            <div class="bg-white text-primary fw-bold position-absolute top-0 start-0 m-3 py-1 px-3 rounded-pill shadow-sm" style="font-size: 0.8rem;">
                <?php echo htmlspecialchars($event['category_name']); ?>
            </div>

            <div class="w-100 d-flex justify-content-center position-absolute bottom-0 start-0 mb-4 opacity-hover">
                <a href="event-detail.php?id=<?php echo $event['id']; ?>" class="flex-shrink-0 btn btn-sm btn-primary px-3 border-end" style="border-radius: 30px 0 0 30px;">Lihat Detail</a>
                <a href="event-detail.php?id=<?php echo $event['id']; ?>" class="flex-shrink-0 btn btn-sm btn-primary px-3" style="border-radius: 0 30px 30px 0;">Gabung</a>
            </div>
        </div>

        <div class="text-center p-4 pb-0">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h4 class="mb-0 text-primary fw-bold">
                    <?php echo $event['is_free'] ? 'Gratis' : 'Rp ' . number_format($event['price'], 0, ',', '.'); ?>
                </h4>
            </div>
            <h5 class="mb-4 text-truncate" style="color: #2c3e50;">
                <?php echo htmlspecialchars($event['title']); ?>
            </h5>
        </div>

        <div class="d-flex border-top bg-white">
            <small class="flex-fill text-center border-end py-2">
                <i class="fa fa-calendar-alt text-primary me-2"></i>
                <?php echo date('d M, H:i', strtotime($event['start_date_time'])); ?>
            </small>
            <small class="flex-fill text-center border-end py-2 text-truncate px-2">
                <i class="fa fa-map-marker-alt text-primary me-2"></i>
                <?php echo htmlspecialchars($event['location']); ?>
            </small>
            <small class="flex-fill text-center py-2 text-truncate px-2">
                <i class="fa fa-user text-primary me-2"></i>
                <?php echo htmlspecialchars($event['organizer_name']); ?>
            </small>
        </div>
    </div>
</div>