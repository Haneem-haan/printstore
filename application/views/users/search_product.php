<?php $this->load->view('includes/user_header', ['meta_title' => 'Search: ' . htmlspecialchars($search_keyword) . ' | PRINTSTORE']); ?>

<section class="py-5 bg-light">
    <div class="container">
        <h1 class="h3 fw-bold mb-1">Search Results<?php echo $search_keyword !== '' ? ' for "' . htmlspecialchars($search_keyword) . '"' : ''; ?></h1>
        <p class="text-muted mb-4"><?php echo count($product_details); ?> product(s) found.</p>

        <div class="row g-4">
            <?php if (!empty($product_details)): foreach ($product_details as $p): ?>
                <?php $this->load->view('includes/product_card', ['p' => $p]); ?>
            <?php endforeach; else: ?>
                <div class="col-12">
                    <div class="alert alert-warning">
                        No matching products found. <a href="<?php echo base_url('shop'); ?>">Browse all products</a> or <a href="<?php echo base_url('quote'); ?>">request a custom quote</a>.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php $this->load->view('includes/user_footer'); ?>
