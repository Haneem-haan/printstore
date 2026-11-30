<?php $this->load->view('includes/user_header', ['meta_title' => 'About Us | PRINTSTORE PHOTO & PRINTING STUDIO']); ?>

<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <span class="fw-bold text-uppercase small" style="color:#FF6B00;">About PRINTSTORE</span>
                <h1 class="h2 fw-bold mt-2 mb-3">PRINTSTORE PHOTO &amp; PRINTING STUDIO</h1>
                <p class="text-muted lh-lg">
                    Located in the heart of Al Aziziya, Doha, Qatar, PRINTSTORE PHOTO &amp; PRINTING STUDIO delivers precision digital printing, offset printing, large-format signage, custom packaging, corporate gifts, and studio photography.
                </p>
                <p class="text-muted lh-lg">
                    Whether you are a startup needing business cards and brochures or an established brand preparing exhibition banners, our team ensures vibrant color accuracy, durable materials, and fast turnaround.
                </p>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a href="<?php echo base_url('shop'); ?>" class="btn ps-btn-brand">Explore Products</a>
                    <a href="<?php echo base_url('quote'); ?>" class="btn btn-outline-dark">Request a Quote</a>
                    <a href="https://wa.me/97431166554" target="_blank" rel="noopener" class="btn ps-btn-whatsapp">WhatsApp +974 3116 6554</a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm p-4 bg-white">
                    <h5 class="fw-bold mb-3">Visit Our Studio in Doha</h5>
                    <p class="mb-2"><strong>Address:</strong><br>
                    Building No. 39, Shop No. 21, Al Aziziya Commercial Complex, Al Aziziya Street, Street No. 185, Doha, Qatar.</p>
                    <p class="mb-2"><strong>Phone / WhatsApp:</strong> <a href="tel:+97431166554">+974 3116 6554</a></p>
                    <p class="mb-3"><strong>Email:</strong> <a href="mailto:printstoreqa@gmail.com">printstoreqa@gmail.com</a></p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="https://maps.app.goo.gl/3MUdxvG95zXPGbcf7" target="_blank" rel="noopener" class="btn btn-sm ps-btn-brand">Open Google Maps</a>
                        <a href="https://g.page/r/CU0Ajo95ZHdsEBM/review" target="_blank" rel="noopener" class="btn btn-sm btn-outline-dark">Google Reviews</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $this->load->view('includes/user_footer'); ?>
