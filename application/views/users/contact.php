<?php $this->load->view('includes/user_header', ['meta_title' => 'Contact Us | PRINTSTORE PHOTO & PRINTING STUDIO']); ?>

<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm p-4 h-100">
                    <span class="fw-bold text-uppercase small" style="color:#FF6B00;">Get In Touch</span>
                    <h1 class="h3 fw-bold mt-1 mb-3">PRINTSTORE PHOTO &amp; PRINTING STUDIO</h1>
                    <p class="text-muted small mb-4">Reach out by phone, WhatsApp, email, or visit our Al Aziziya studio in Doha.</p>

                    <div class="mb-3">
                        <h6 class="fw-bold mb-1">Address</h6>
                        <p class="small text-muted mb-0">
                            Building No. 39, Shop No. 21,<br>
                            Al Aziziya Commercial Complex,<br>
                            Al Aziziya Street, Street No. 185,<br>
                            Doha, Qatar.
                        </p>
                    </div>
                    <div class="mb-3">
                        <h6 class="fw-bold mb-1">Phone / WhatsApp</h6>
                        <p class="small mb-0"><a href="tel:+97431166554" class="text-dark text-decoration-none">+974 3116 6554</a></p>
                    </div>
                    <div class="mb-3">
                        <h6 class="fw-bold mb-1">Email</h6>
                        <p class="small mb-0"><a href="mailto:printstoreqa@gmail.com" class="text-dark text-decoration-none">printstoreqa@gmail.com</a></p>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-auto pt-3">
                        <a href="https://wa.me/97431166554" target="_blank" rel="noopener" class="btn ps-btn-whatsapp">Chat on WhatsApp</a>
                        <a href="https://maps.app.goo.gl/3MUdxvG95zXPGbcf7" target="_blank" rel="noopener" class="btn btn-outline-dark">Google Maps</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card border-0 shadow-sm p-4">
                    <h4 class="fw-bold mb-3">Send Us a Message</h4>
                    <form action="<?php echo base_url('Home/postEnquiry'); ?>" method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Your Name <span class="text-danger">*</span></label>
                                <input type="text" name="your-name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Your Email <span class="text-danger">*</span></label>
                                <input type="email" name="your-email" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Subject</label>
                                <input type="text" name="your-subject" class="form-control" value="<?php echo !empty($product_name) ? 'Enquiry: ' . htmlspecialchars($product_name) : ''; ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Message <span class="text-danger">*</span></label>
                                <textarea name="your-message" rows="5" class="form-control" required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-lg ps-btn-brand">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $this->load->view('includes/user_footer'); ?>
