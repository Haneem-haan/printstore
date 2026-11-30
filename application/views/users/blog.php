<?php $this->load->view('includes/user_header', ['meta_title' => 'Blog & Printing Tips | PRINTSTORE']); ?>

<section class="py-5 bg-light">
    <div class="container">
        <div class="mb-4">
            <h1 class="h3 fw-bold">Printstore Blog &amp; Design Tips</h1>
            <p class="text-muted">Guides on print preparation, paper finishes, and branding in Qatar.</p>
        </div>

        <div class="row g-4">
            <?php if (!empty($blog_details)): foreach ($blog_details as $b):
                $blogImg = ps_resolve_image(!empty($b->image) ? 'assets/uploads/blog_image/' . $b->image : '', 'user_assets/images/custom/home/flyers.png');
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm ps-card-hover">
                    <img src="<?php echo $blogImg; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($b->heading ?: 'Printstore Blog'); ?>" style="height:210px; object-fit:cover;">
                    <div class="card-body d-flex flex-column">
                        <small class="text-muted mb-1"><?php echo date('d M Y', strtotime($b->created_at)); ?></small>
                        <h5 class="card-title fw-bold"><?php echo htmlspecialchars($b->heading ?: 'Printstore Studio Update'); ?></h5>
                        <p class="card-text text-muted small"><?php echo htmlspecialchars(mb_strimwidth(strip_tags($b->shot_description), 0, 140, '...')); ?></p>
                        <a href="<?php echo base_url('blog/' . (int)$b->id); ?>" class="btn btn-sm ps-btn-brand mt-auto align-self-start">Read More</a>
                    </div>
                </div>
            </div>
            <?php endforeach; else: ?>
            <div class="col-12"><div class="alert alert-info">No blog posts published yet.</div></div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php $this->load->view('includes/user_footer'); ?>
