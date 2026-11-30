<?php $this->load->view('includes/user_header', [
    'meta_title'       => 'Search: ' . htmlspecialchars($search_keyword) . ' | Printstore Qatar',
    'page_heading'     => 'Search Results' . ($search_keyword !== '' ? ': ' . $search_keyword : ''),
    'breadcrumb_label' => 'Search',
]); ?>

<section class="py-120">
    <div class="container">
        <p class="text-neutral-600 tw-mb-8"><?= count($product_details); ?> product(s) found.</p>
        <div class="row gy-4">
            <?php if (!empty($product_details)): foreach ($product_details as $p): ?>
                <?php $this->load->view('includes/product_card', ['p' => $p]); ?>
            <?php endforeach; else: ?>
                <div class="col-12">
                    <div class="bg-neutral-100 tw-p-8 tw-rounded-xl text-center">
                        <h4 class="tw-mb-3">No matching products found</h4>
                        <a href="<?= base_url('shop'); ?>" class="btn bg-main-600"><span class="btn-text">Browse All Products</span></a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php $this->load->view('includes/user_footer'); ?>
