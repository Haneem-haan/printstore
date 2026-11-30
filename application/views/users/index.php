<?php $this->load->view('includes/user_header', ['meta_title' => 'PRINTSTORE PHOTO & PRINTING STUDIO | Doha, Qatar']); ?>

<!-- Hero Section -->
<section class="ps-hero py-5">
    <div class="container py-3 py-lg-4">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-7">
                <span class="badge rounded-pill px-3 py-2 mb-3 fw-semibold" style="background:#FF6B00; color:#ffffff; letter-spacing:0.4px;">DOHA, QATAR &bull; PHOTO &amp; PRINTING STUDIO</span>
                <h1 class="display-5 fw-bold mb-3 text-white">High-Quality Custom Printing &amp; Photo Studio in Qatar</h1>
                <p class="lead text-white-50 mb-4">
                    Business cards, flyers, banners, packaging, corporate gifts, and professional photo printing—delivered fast from Al Aziziya Street, Doha.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?php echo base_url('shop'); ?>" class="btn btn-lg ps-btn-brand px-4">Browse Products</a>
                    <a href="<?php echo base_url('quote'); ?>" class="btn btn-lg btn-outline-light px-4">Get a Custom Quote</a>
                    <a href="https://wa.me/97431166554?text=<?php echo rawurlencode('Hello PRINTSTORE! I would like to place a printing order.'); ?>" target="_blank" rel="noopener" class="btn btn-lg ps-btn-whatsapp px-4">WhatsApp Us</a>
                </div>
            </div>
            <div class="col-lg-5 text-center">
                <?php
                $bannerCandidates = [];
                if (!empty($banner_images) && !empty($banner_images[0]->image)) {
                    $bannerCandidates[] = 'assets/uploads/banner_image/' . $banner_images[0]->image;
                    $bannerCandidates[] = 'assets/uploads/banner_images/' . $banner_images[0]->image;
                }
                $bannerSrc = ps_resolve_image($bannerCandidates, 'user_assets/images/custom/studio.png');
                ?>
                <div class="rounded-4 overflow-hidden shadow-lg border border-secondary bg-dark">
                    <img src="<?php echo $bannerSrc; ?>" alt="PRINTSTORE PHOTO & PRINTING STUDIO" class="img-fluid w-100" style="max-height:360px; object-fit:cover;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="h3 fw-bold mb-1">Printing Categories</h2>
                <p class="text-muted mb-0">Explore our wide range of photo and commercial printing solutions.</p>
            </div>
            <a href="<?php echo base_url('shop'); ?>" class="btn btn-sm btn-outline-dark">View All Products</a>
        </div>
        <div class="row g-3">
            <?php if (!empty($store_categories)): foreach ($store_categories as $cat):
                $catSlug = $cat->seo_slug ?: $cat->id;
                $catImg = ps_resolve_image([
                    !empty($cat->category_image_colored) ? 'uploads/categories/' . $cat->category_image_colored : '',
                    !empty($cat->category_image_backgroundless) ? 'uploads/categories/' . $cat->category_image_backgroundless : '',
                ], 'user_assets/images/custom/home/flyers.png');
            ?>
            <div class="col-6 col-md-4 col-lg-3">
                <a href="<?php echo base_url('category/' . $catSlug); ?>" class="card h-100 text-decoration-none border ps-card-hover shadow-sm">
                    <div class="card-body text-center p-4">
                        <img src="<?php echo $catImg; ?>" alt="<?php echo htmlspecialchars($cat->category_name); ?>" class="mb-3 rounded" style="height:88px; width:88px; object-fit:cover;">
                        <h6 class="fw-bold text-dark mb-1"><?php echo htmlspecialchars($cat->category_name); ?></h6>
                        <small class="text-muted"><?php echo count($cat->products ?? []); ?> product(s)</small>
                    </div>
                </a>
            </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="h3 fw-bold mb-1">Featured Products</h2>
                <p class="text-muted mb-0">Configure options, upload artwork (optional), or order directly on WhatsApp.</p>
            </div>
            <a href="<?php echo base_url('shop'); ?>" class="btn btn-sm ps-btn-brand">Shop All</a>
        </div>
        <div class="row g-4">
            <?php if (!empty($product_details)): foreach (array_slice($product_details, 0, 8) as $p): ?>
                <?php $this->load->view('includes/product_card', ['p' => $p]); ?>
            <?php endforeach; else: ?>
                <div class="col-12"><div class="alert alert-info">Products are being updated. <a href="<?php echo base_url('quote'); ?>">Request a custom quote</a>.</div></div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Why Printstore / Studio Info -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <span class="fw-bold text-uppercase small" style="color:#FF6B00;">Why Choose Printstore</span>
                <h2 class="h3 fw-bold mt-1 mb-3">Fast Turnaround, Crisp Print Quality &amp; Direct WhatsApp Support</h2>
                <p class="text-muted">No complicated signups required. Browse our catalog in QAR, calculate bulk tier pricing instantly, pay conveniently via Bank Account Transfer, or message our Doha studio directly on WhatsApp.</p>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <a href="https://maps.app.goo.gl/3MUdxvG95zXPGbcf7" target="_blank" rel="noopener" class="btn btn-outline-dark">Directions on Google Maps</a>
                    <a href="https://g.page/r/CU0Ajo95ZHdsEBM/review" target="_blank" rel="noopener" class="btn btn-outline-secondary">Read / Leave Google Review</a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-4 rounded bg-light border h-100">
                            <h5 class="fw-bold" style="color:#FF6B00;">QAR Pricing</h5>
                            <p class="small text-muted mb-0">Transparent Qatari Riyal pricing with bulk quantity tiers.</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-4 rounded bg-light border h-100">
                            <h5 class="fw-bold" style="color:#FF6B00;">Bank Transfer</h5>
                            <p class="small text-muted mb-0">Simple bank account transfer checkout with instant order ID.</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-4 rounded bg-light border h-100">
                            <h5 class="fw-bold" style="color:#FF6B00;">WhatsApp Ready</h5>
                            <p class="small text-muted mb-0">Send product specs &amp; artwork straight to +974 3116 6554.</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-4 rounded bg-light border h-100">
                            <h5 class="fw-bold" style="color:#FF6B00;">Doha Studio</h5>
                            <p class="small text-muted mb-0">Building 39, Shop 21, Al Aziziya Commercial Complex.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($blog_details)): ?>
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <h2 class="h3 fw-bold mb-0">Latest from Our Blog</h2>
            <a href="<?php echo base_url('blog'); ?>" class="btn btn-sm btn-outline-dark">All Posts</a>
        </div>
        <div class="row g-4">
            <?php foreach (array_slice($blog_details, 0, 3) as $b):
                $blogImg = ps_resolve_image(!empty($b->image) ? 'assets/uploads/blog_image/' . $b->image : '', 'user_assets/images/custom/home/flyers.png');
            ?>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm ps-card-hover">
                    <img src="<?php echo $blogImg; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($b->heading ?: 'Printstore Blog'); ?>" style="height:200px; object-fit:cover;">
                    <div class="card-body d-flex flex-column">
                        <h6 class="fw-bold"><?php echo htmlspecialchars($b->heading ?: 'Printstore Studio Update'); ?></h6>
                        <p class="small text-muted"><?php echo htmlspecialchars(mb_strimwidth(strip_tags($b->shot_description), 0, 110, '...')); ?></p>
                        <a href="<?php echo base_url('blog/' . (int)$b->id); ?>" class="btn btn-sm ps-btn-brand mt-auto align-self-start">Read More</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php $this->load->view('includes/user_footer'); ?>
