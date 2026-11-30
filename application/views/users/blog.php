<?php $this->load->view('includes/user_header', [
    'meta_title'       => 'Blog & Printing Tips | Printstore Qatar',
    'page_heading'     => 'Our Blog',
    'breadcrumb_label' => 'Blog',
]); ?>

<section class="blog-page-content py-120">
    <div class="container">
        <div class="row gy-4">
            <?php if (!empty($blog_details)): foreach ($blog_details as $b):
                $blogImg = ps_resolve_image(!empty($b->image) ? 'assets/uploads/blog_image/' . $b->image : '', 'user_assets/images/thumbs/blog-img1.png');
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="bg-white border border-neutral-100 tw-rounded-xl overflow-hidden h-100 d-flex flex-column hover-shadow-one tw-duration-300">
                    <a href="<?= base_url('blog/' . (int)$b->id); ?>" class="d-block overflow-hidden" style="height:230px;">
                        <img src="<?= $blogImg; ?>" alt="<?= htmlspecialchars($b->heading ?: 'Printstore Blog'); ?>" class="w-100 h-100 object-fit-cover">
                    </a>
                    <div class="tw-p-6 d-flex flex-column flex-grow-1">
                        <span class="tw-text-xs text-main-600 fw-semibold tw-mb-2"><?= date('d M Y', strtotime($b->created_at)); ?></span>
                        <h4 class="tw-text-xl fw-semibold tw-mb-3">
                            <a href="<?= base_url('blog/' . (int)$b->id); ?>" class="text-heading hover-text-main-600 text-decoration-none">
                                <?= htmlspecialchars($b->heading ?: 'Printstore Studio Update'); ?>
                            </a>
                        </h4>
                        <p class="text-body tw-mb-4"><?= htmlspecialchars(mb_strimwidth(strip_tags($b->shot_description), 0, 130, '...')); ?></p>
                        <a href="<?= base_url('blog/' . (int)$b->id); ?>" class="btn bg-main-two-600 hover-bg-animation hover-bg-animation-main-600 mt-auto align-self-start">
                            <span class="btn-text">Read More</span>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; else: ?>
            <div class="col-12"><div class="bg-neutral-100 tw-p-8 tw-rounded-xl text-center">No blog posts published yet.</div></div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php $this->load->view('includes/user_footer'); ?>
