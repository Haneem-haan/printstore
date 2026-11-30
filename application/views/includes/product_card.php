<?php
$slug = !empty($p->slug) ? $p->slug : $p->id;
$imgSrc = ps_resolve_image([
    !empty($p->main_image) ? 'uploads/products/' . $p->main_image : '',
    !empty($p->category_image) ? 'uploads/categories/' . $p->category_image : '',
], 'user_assets/images/custom/home/frames.png');
$hasDiscount = !empty($p->discount_price) && (float)$p->discount_price > 0 && (float)$p->discount_price < (float)$p->price;
$displayPrice = $hasDiscount ? (float)$p->discount_price : (float)$p->price;
$waMsg = rawurlencode("Hello PRINTSTORE! I am interested in: {$p->product_name} (Price: QAR " . number_format($displayPrice, 2) . "). Link: " . base_url('product/' . $slug));
?>
<div class="col-sm-6 col-md-4 col-lg-3">
    <div class="card h-100 shadow-sm border-0 ps-card-hover">
        <a href="<?php echo base_url('product/' . $slug); ?>" class="text-decoration-none">
            <img src="<?php echo $imgSrc; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($p->product_name); ?>" style="height:210px; object-fit:cover; background:#f8f9fa;">
        </a>
        <div class="card-body d-flex flex-column">
            <?php if (!empty($p->category_name)): ?>
                <small class="text-muted text-uppercase mb-1"><?php echo htmlspecialchars($p->category_name); ?></small>
            <?php endif; ?>
            <h6 class="card-title mb-2">
                <a href="<?php echo base_url('product/' . $slug); ?>" class="text-dark text-decoration-none fw-bold">
                    <?php echo htmlspecialchars($p->product_name); ?>
                </a>
            </h6>
            <div class="mb-3">
                <span class="fw-bold" style="color:#FF6B00; font-size:1.05rem;">QAR <?php echo number_format($displayPrice, 2); ?></span>
                <?php if ($hasDiscount): ?>
                    <small class="text-muted text-decoration-line-through ms-1">QAR <?php echo number_format((float)$p->price, 2); ?></small>
                <?php endif; ?>
                <?php if (!empty($p->moq) && (int)$p->moq > 1): ?>
                    <div class="small text-muted">Min Order: <?php echo (int)$p->moq; ?> pcs</div>
                <?php endif; ?>
            </div>
            <div class="mt-auto d-grid gap-2">
                <a href="<?php echo base_url('product/' . $slug); ?>" class="btn btn-sm ps-btn-brand">View &amp; Configure</a>
                <a href="https://wa.me/97431166554?text=<?php echo $waMsg; ?>" target="_blank" rel="noopener" class="btn btn-sm ps-btn-whatsapp">Order on WhatsApp</a>
            </div>
        </div>
    </div>
</div>
