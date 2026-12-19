<?php
$slug = !empty($p->slug) ? $p->slug : $p->id;
$fallbacks = ['product-img1.png','product-img2.png','product-img3.png','product-img4.png','product-img5.png','product-img6.png'];
$fb = 'user_assets/images/thumbs/' . $fallbacks[((int)$p->id) % count($fallbacks)];
$imgSrc = ps_resolve_image([
    !empty($p->main_image) ? 'uploads/products/' . $p->main_image : '',
    !empty($p->category_image) ? 'uploads/categories/' . $p->category_image : '',
], $fb);
$hasDiscount = !empty($p->discount_price) && (float)$p->discount_price > 0 && (float)$p->discount_price < (float)$p->price;
$displayPrice = $hasDiscount ? (float)$p->discount_price : (float)$p->price;
$waMsg = rawurlencode("Hello PRINTSTORE! I am interested in: {$p->product_name} (Price: QAR " . number_format($displayPrice, 2) . "). Link: " . base_url('product/' . $slug));
?>
<div class="col-sm-6 col-lg-4">
    <div class="bg-white border border-neutral-100 tw-rounded-xl overflow-hidden h-100 d-flex flex-column hover-shadow-one tw-duration-300">
        <a href="<?= base_url('product/' . $slug); ?>" class="d-block overflow-hidden" style="height:240px; background:#f8f9fa;">
            <img src="<?= $imgSrc; ?>" alt="<?= htmlspecialchars($p->product_name); ?>" loading="lazy" decoding="async" class="w-100 h-100 object-fit-cover">
        </a>
        <div class="tw-p-6 d-flex flex-column flex-grow-1">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 tw-mb-1">
                <?php if (!empty($p->category_name)): ?>
                    <span class="tw-text-xs text-uppercase text-main-600 fw-semibold"><?= htmlspecialchars($p->category_name); ?></span>
                <?php endif; ?>
                <?php if (!empty($p->product_type)): ?>
                    <span class="badge bg-light text-secondary border" style="font-size:10px;"><?= htmlspecialchars($p->product_type); ?></span>
                <?php endif; ?>
            </div>
            <h4 class="tw-text-lg fw-semibold tw-mb-2">
                <a href="<?= base_url('product/' . $slug); ?>" class="text-heading hover-text-main-600 text-decoration-none">
                    <?= htmlspecialchars($p->product_name); ?>
                </a>
            </h4>
            <div class="tw-mb-4">
                <?php if ($displayPrice > 0 || ($p->pricing_type ?? 'fixed') === 'tiered'): ?>
                    <span class="fw-bold tw-text-lg text-main-600">QAR <?= number_format($displayPrice, 2); ?></span>
                    <?php if (($p->pricing_unit ?? 'piece') === 'sqm'): ?>
                        <small class="text-neutral-500">/ sqm</small>
                    <?php endif; ?>
                    <?php if ($hasDiscount): ?>
                        <small class="text-neutral-500 text-decoration-line-through tw-ms-2">QAR <?= number_format((float)$p->price, 2); ?></small>
                    <?php endif; ?>
                <?php else: ?>
                    <span class="fw-bold tw-text-base text-main-600">Custom Quote Pricing</span>
                <?php endif; ?>
                <?php if (!empty($p->moq) && (int)$p->moq > 1): ?>
                    <div class="tw-text-xs text-neutral-500 tw-mt-1">Min Order: <?= (int)$p->moq; ?> pcs</div>
                <?php endif; ?>
            </div>
            <div class="mt-auto d-grid tw-gap-2">
                <a href="<?= base_url('product/' . $slug); ?>" class="btn bg-main-two-600 hover-bg-animation hover-bg-animation-main-600 w-100 tw-py-3 justify-content-center">
                    <span class="btn-text">View &amp; Configure</span>
                </a>
                <a href="https://wa.me/97431166554?text=<?= $waMsg; ?>" target="_blank" rel="noopener" class="btn w-100 tw-py-205 justify-content-center" style="background:#25D366;color:#fff;border-radius:50px;">
                    <i class="ph-fill ph-whatsapp-logo tw-me-1"></i> Order on WhatsApp
                </a>
            </div>
        </div>
    </div>
</div>
