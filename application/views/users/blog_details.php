<?php $this->load->view('includes/user_header', [
    'meta_title'       => htmlspecialchars($blog->heading ?: 'Blog Post') . ' | Printstore Qatar',
    'page_heading'     => $blog->heading ?: 'Blog Post',
    'breadcrumb_label' => 'Blog Details',
]); ?>

<section class="blog-page-content py-120">
    <div class="container">
        <div class="row gy-5">
            <div class="col-lg-8">
                <a href="<?= base_url('blog'); ?>" class="text-main-600 fw-semibold text-decoration-none d-inline-block tw-mb-4">&larr; Back to Blog</a>
                <p class="tw-text-sm text-neutral-500 tw-mb-4">Published on <?= date('d M Y', strtotime($blog->created_at)); ?></p>
                <?php $blogImg = ps_resolve_image(!empty($blog->image) ? 'assets/uploads/blog_image/' . $blog->image : '', 'user_assets/images/thumbs/blog-img1.png'); ?>
                <img src="<?= $blogImg; ?>" alt="<?= htmlspecialchars($blog->heading ?: 'Printstore Blog'); ?>" class="img-fluid tw-rounded-xl tw-mb-6 w-100" style="max-height:420px; object-fit:cover;">
                <div class="tw-text-base lh-lg"><?= nl2br(htmlspecialchars($blog->shot_description)); ?></div>
            </div>
            <div class="col-lg-4">
                <div class="bg-white border border-neutral-100 tw-rounded-xl tw-p-6">
                    <h4 class="tw-text-xl fw-semibold tw-mb-4">Recent Posts</h4>
                    <ul class="d-flex flex-column tw-gap-4 mb-0">
                        <?php foreach (array_slice($recent_blogs, 0, 5) as $rb): if ($rb->id == $blog->id) continue; ?>
                        <li class="border-bottom pb-3">
                            <a href="<?= base_url('blog/' . (int)$rb->id); ?>" class="text-heading hover-text-main-600 fw-semibold text-decoration-none d-block"><?= htmlspecialchars($rb->heading ?: 'Printstore Post'); ?></a>
                            <small class="text-neutral-500"><?= date('d M Y', strtotime($rb->created_at)); ?></small>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $this->load->view('includes/user_footer'); ?>
