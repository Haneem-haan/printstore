<?php $this->load->view('includes/user_header', ['meta_title' => 'Checkout - Bank Transfer | PRINTSTORE']); ?>

<section class="py-5 bg-light">
    <div class="container">
        <h1 class="h3 fw-bold mb-4">Checkout (Bank Account Transfer)</h1>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm p-4">
                    <h5 class="fw-bold mb-3">Customer &amp; Delivery Details <small class="text-muted fw-normal">(No Login Required)</small></h5>
                    <form action="<?php echo base_url('Home/placeOrder'); ?>" method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="customer_name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Phone / WhatsApp Number <span class="text-danger">*</span></label>
                                <input type="text" name="customer_phone" class="form-control" placeholder="+974 ..." required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Email Address (Optional)</label>
                                <input type="email" name="customer_email" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Delivery / Pickup Option <small class="text-muted fw-normal">(Arranged on WhatsApp, no extra checkout fee)</small></label>
                                <textarea name="delivery_address" rows="2" class="form-control" placeholder="Write 'Studio Pickup (Al Aziziya)' or enter your Doha delivery address"></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Order Notes (Optional)</label>
                                <textarea name="notes" rows="2" class="form-control" placeholder="Any special instructions..."></textarea>
                            </div>
                            <div class="col-12 mt-3">
                                <button type="submit" class="btn btn-lg ps-btn-brand w-100">Confirm Order &amp; View Bank Transfer Details</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm p-4 mb-4">
                    <h5 class="fw-bold mb-3">Order Summary</h5>
                    <?php $grandTotal = 0; foreach ($cart as $item):
                        $sub = (float)$item['unit_price'] * (int)$item['qty'];
                        $grandTotal += $sub;
                    ?>
                    <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                        <div>
                            <div class="fw-semibold"><?php echo htmlspecialchars($item['product_name']); ?> &times; <?php echo (int)$item['qty']; ?></div>
                            <?php if (!empty($item['options'])): ?><small class="text-muted"><?php echo htmlspecialchars($item['options']); ?></small><?php endif; ?>
                        </div>
                        <div class="fw-bold">QAR <?php echo number_format($sub, 2); ?></div>
                    </div>
                    <?php endforeach; ?>
                    <div class="d-flex justify-content-between pt-2">
                        <span class="h5 fw-bold mb-0">Total</span>
                        <span class="h5 fw-bold mb-0" style="color:#FF6B00;">QAR <?php echo number_format($grandTotal, 2); ?></span>
                    </div>
                </div>

                <div class="card border-0 shadow-sm p-4" style="border-left: 4px solid #FF6B00 !important;">
                    <h5 class="fw-bold mb-2">Bank Account Transfer Details</h5>
                    <p class="small text-muted mb-3">Transfer the order total to our official bank account below:</p>
                    <table class="table table-sm table-borderless small mb-2">
                        <tr><td class="text-muted">Bank Name:</td><td class="fw-bold"><?php echo htmlspecialchars($bank['bank_name'] ?? ''); ?></td></tr>
                        <tr><td class="text-muted">Account Name:</td><td class="fw-bold"><?php echo htmlspecialchars($bank['account_name'] ?? ''); ?></td></tr>
                        <tr><td class="text-muted">Account No:</td><td class="fw-bold"><?php echo htmlspecialchars($bank['account_number'] ?? ''); ?></td></tr>
                        <?php if (!empty($bank['iban'])): ?>
                            <tr><td class="text-muted">IBAN:</td><td class="fw-bold"><?php echo htmlspecialchars($bank['iban']); ?></td></tr>
                        <?php endif; ?>
                        <?php if (!empty($bank['swift_code'])): ?>
                            <tr><td class="text-muted">SWIFT/BIC:</td><td class="fw-bold"><?php echo htmlspecialchars($bank['swift_code']); ?></td></tr>
                        <?php endif; ?>
                        <?php if (!empty($bank['branch'])): ?>
                            <tr><td class="text-muted">Branch:</td><td class="fw-bold"><?php echo htmlspecialchars($bank['branch']); ?></td></tr>
                        <?php endif; ?>
                    </table>
                    <?php if (!empty($bank['bank_instructions'])): ?>
                        <div class="alert alert-light border small mb-0"><?php echo nl2br(htmlspecialchars($bank['bank_instructions'])); ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $this->load->view('includes/user_footer'); ?>
