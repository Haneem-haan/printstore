<?php $this->load->view('includes/user_header', ['meta_title' => ($page_title ?? 'Shop') . ' | PRINTSTORE']); ?>

<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1"><?php echo htmlspecialchars($page_title ?? 'All Products'); ?></h1>
                <p class="text-muted mb-0">Browse our printing &amp; photo studio products in Doha, Qatar.</p>
            </div>
            <a href="<?php echo base_url('quote'); ?>" class="btn ps-btn-brand mt-2 mt-md-0">Need Custom Printing? Get a Quote</a>
        </div>

        <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="<?php echo base_url('shop'); ?>" class="btn btn-sm <?php echo empty($active_category) ? 'ps-btn-brand' : 'btn-outline-secondary'; ?>">All</a>
            <?php if (!empty($store_categories)): foreach ($store_categories as $cat): ?>
                <a href="<?php echo base_url('category/' . ($cat->seo_slug ?: $cat->id)); ?>"
                   class="btn btn-sm <?php echo (!empty($active_category) && $active_category->id == $cat->id) ? 'ps-btn-brand' : 'btn-outline-secondary'; ?>">
                    <?php echo htmlspecialchars($cat->category_name); ?>
                </a>
            <?php endforeach; endif; ?>
        </div>

        <div class="row g-4">
            <?php if (!empty($product_details)): foreach ($product_details as $p): ?>
                <?php $this->load->view('includes/product_card', ['p' => $p]); ?>
            <?php endforeach; else: ?>
                <div class="col-12">
                    <div class="alert alert-info">No products found in this section yet. <a href="<?php echo base_url('quote'); ?>">Request a custom quote</a> or <a href="https://wa.me/97431166554" target="_blank">chat with us on WhatsApp</a>.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php $this->load->view('includes/user_footer'); ?>
