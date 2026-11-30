<footer class="bg-dark text-light pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <img src="<?php echo base_url('user_assets/images/logo/logo-new-white.png'); ?>" alt="PRINTSTORE PHOTO & PRINTING STUDIO" style="max-height:52px;" class="mb-3">
                <p class="text-white-50 small">
                    PRINTSTORE PHOTO &amp; PRINTING STUDIO — High-quality digital, offset, photo, and large-format printing services in Doha, Qatar.
                </p>
                <div class="d-flex gap-3 mt-2">
                    <a href="https://www.instagram.com/printstoreqatar/" target="_blank" rel="noopener" class="text-white">Instagram</a>
                    <a href="https://www.facebook.com/printstoreqatar/" target="_blank" rel="noopener" class="text-white">Facebook</a>
                    <a href="https://g.page/r/CU0Ajo95ZHdsEBM/review" target="_blank" rel="noopener" class="text-white">Google Reviews</a>
                </div>
            </div>
            <div class="col-lg-2 col-md-4">
                <h6 class="text-uppercase fw-bold mb-3" style="color:#FF6B00;">Quick Links</h6>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><a href="<?php echo base_url(); ?>" class="text-white-50 text-decoration-none">Home</a></li>
                    <li><a href="<?php echo base_url('shop'); ?>" class="text-white-50 text-decoration-none">Shop All</a></li>
                    <li><a href="<?php echo base_url('quote'); ?>" class="text-white-50 text-decoration-none">Get a Quote</a></li>
                    <li><a href="<?php echo base_url('blog'); ?>" class="text-white-50 text-decoration-none">Blog</a></li>
                    <li><a href="<?php echo base_url('faq'); ?>" class="text-white-50 text-decoration-none">FAQ</a></li>
                    <li><a href="<?php echo base_url('about-us'); ?>" class="text-white-50 text-decoration-none">About Us</a></li>
                    <li><a href="<?php echo base_url('contact'); ?>" class="text-white-50 text-decoration-none">Contact Us</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-4">
                <h6 class="text-uppercase fw-bold mb-3" style="color:#FF6B00;">Categories</h6>
                <ul class="list-unstyled small d-grid gap-2">
                    <?php if (!empty($store_categories)): foreach (array_slice($store_categories, 0, 6) as $cat): ?>
                        <li><a href="<?php echo base_url('category/' . ($cat->seo_slug ?: $cat->id)); ?>" class="text-white-50 text-decoration-none"><?php echo htmlspecialchars($cat->category_name); ?></a></li>
                    <?php endforeach; endif; ?>
                </ul>
            </div>
            <div class="col-lg-3 col-md-4">
                <h6 class="text-uppercase fw-bold mb-3" style="color:#FF6B00;">Visit Us</h6>
                <p class="small text-white-50 mb-2">
                    Building No. 39, Shop No. 21,<br>
                    Al Aziziya Commercial Complex,<br>
                    Al Aziziya Street, Street No. 185,<br>
                    Doha, Qatar.
                </p>
                <p class="small mb-1"><a href="tel:+97431166554" class="text-white text-decoration-none">+974 3116 6554</a></p>
                <p class="small mb-2"><a href="mailto:printstoreqa@gmail.com" class="text-white text-decoration-none">printstoreqa@gmail.com</a></p>
                <a href="https://maps.app.goo.gl/3MUdxvG95zXPGbcf7" target="_blank" rel="noopener" class="btn btn-sm ps-btn-brand">View on Google Maps</a>
            </div>
        </div>
        <hr class="border-secondary my-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center small text-white-50">
            <span>&copy; <?php echo date('Y'); ?> PRINTSTORE PHOTO &amp; PRINTING STUDIO. All rights reserved.</span>
            <span><a href="https://printstore.qa/" class="text-white-50 text-decoration-none">printstore.qa</a></span>
        </div>
    </div>
</footer>

<a class="ps-whatsapp-float" href="https://wa.me/97431166554?text=<?php echo rawurlencode('Hello PRINTSTORE! I would like to enquire about your printing services.'); ?>" target="_blank" rel="noopener">
    WhatsApp Us
</a>

<script src="<?php echo base_url('user_assets/js/jquery-3.7.1.min.js'); ?>"></script>
<script src="<?php echo base_url('user_assets/js/bootstrap.bundle.min.js'); ?>"></script>
</body>
</html>
