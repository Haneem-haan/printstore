<?php $this->load->view('includes/user_header', ['meta_title' => htmlspecialchars($blog->heading) . ' | PRINTSTORE']); ?>

<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <a href="<?php echo base_url('blog'); ?>" class="text-decoration-none small text-muted">&larr; Back to Blog</a>
                <h1 class="h2 fw-bold mt-2 mb-3"><?php echo htmlspecialchars($blog->heading); ?></h1>
                <p class="text-muted small mb-4">Published on <?php echo date('d M Y', strtotime($blog->created_at)); ?></p>
                <?php $blogImg = ps_resolve_image(!empty($blog->image) ? 'assets/uploads/blog_image/' . $blog->image : '', 'user_assets/images/custom/home/flyers.png'); ?>
                <img src="<?php echo $blogImg; ?>" alt="<?php echo htmlspecialchars($blog->heading ?: 'Printstore Blog'); ?>" class="img-fluid rounded mb-4 w-100" style="max-height:420px; object-fit:cover;">
                <div class="lh-lg"><?php echo nl2br(htmlspecialchars($blog->shot_description)); ?></div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm p-3 bg-light">
                    <h5 class="fw-bold mb-3">Recent Posts</h5>
                    <ul class="list-unstyled d-grid gap-3 mb-0">
                        <?php foreach (array_slice($recent_blogs, 0, 5) as $rb): if ($rb->id == $blog->id) continue; ?>
                        <li class="border-bottom pb-2">
                            <a href="<?php echo base_url('blog/' . (int)$rb->id); ?>" class="text-dark fw-semibold text-decoration-none d-block"><?php echo htmlspecialchars($rb->heading); ?></a>
                            <small class="text-muted"><?php echo date('d M Y', strtotime($rb->created_at)); ?></small>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $this->load->view('includes/user_footer'); ?>
