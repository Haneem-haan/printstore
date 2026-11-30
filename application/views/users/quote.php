<?php $this->load->view('includes/user_header', ['meta_title' => 'Request a Custom Quote | PRINTSTORE']); ?>

<section class="py-5 bg-light">
    <div class="container" style="max-width:820px;">
        <div class="card border-0 shadow-sm p-4 p-md-5">
            <h1 class="h3 fw-bold mb-2">Request a Custom Printing Quote</h1>
            <p class="text-muted mb-4">Need custom sizes, special finishes, or bulk corporate printing? Fill in the form below or message us directly on WhatsApp.</p>

            <form action="<?php echo base_url('Home/submitQuote'); ?>" method="POST" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Your Name <span class="text-danger">*</span></label>
                        <input type="text" name="customer_name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Phone / WhatsApp Number <span class="text-danger">*</span></label>
                        <input type="text" name="customer_phone" class="form-control" placeholder="+974 ..." required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email Address (Optional)</label>
                        <input type="email" name="customer_email" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Product / Service <span class="text-danger">*</span></label>
                        <input type="text" name="product_name" list="psProductList" class="form-control" required value="<?php echo htmlspecialchars($selected_product ?? ''); ?>" placeholder="e.g., Business Cards, Roll-up Banner">
                        <datalist id="psProductList">
                            <?php if (!empty($products)): foreach ($products as $pr): ?>
                                <option value="<?php echo htmlspecialchars($pr->product_name); ?>">
                            <?php endforeach; endif; ?>
                        </datalist>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Quantity <span class="text-danger">*</span></label>
                        <input type="number" name="quantity" class="form-control" min="1" value="100" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Size / Paper / Finish Specifications</label>
                        <input type="text" name="options_summary" class="form-control" placeholder="e.g., 350gsm Matte, Double-sided, 9x5.5cm">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Upload Artwork / Reference File <small class="text-muted">(Optional — PDF, AI, PNG, JPG, ZIP)</small></label>
                        <input type="file" name="artwork" class="form-control" accept=".pdf,.ai,.eps,.psd,.png,.jpg,.jpeg,.webp,.svg,.zip">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Additional Notes</label>
                        <textarea name="notes" rows="3" class="form-control" placeholder="Delivery deadline, special finishing, etc."></textarea>
                    </div>
                    <div class="col-12 d-flex flex-wrap gap-2 mt-3">
                        <button type="submit" class="btn btn-lg ps-btn-brand">Submit Quote Request</button>
                        <a href="https://wa.me/97431166554?text=<?php echo rawurlencode('Hello PRINTSTORE! I would like to request a custom printing quote.'); ?>" target="_blank" rel="noopener" class="btn btn-lg ps-btn-whatsapp">Chat on WhatsApp Instead</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<?php $this->load->view('includes/user_footer'); ?>
