<?php $this->load->view('includes/user_header', [
    'meta_title'       => 'Checkout | Printstore Qatar',
    'page_heading'     => 'Checkout',
    'breadcrumb_label' => 'Checkout',
]);
$old = $old_input ?? [];
$selectedMethod = in_array($old['payment_method'] ?? '', ['card', 'cash', 'bank_transfer'], true)
    ? $old['payment_method']
    : 'card';
?>

<style>
.ps-pay-card {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 14px 16px;
    min-height: 54px;
    border: 1.5px solid #e5e7eb;
    border-radius: 12px;
    background: #fff;
    cursor: pointer;
    transition: border-color .18s ease, background-color .18s ease, box-shadow .18s ease;
}
.ps-pay-card:hover {
    border-color: #ff9a52;
}
.ps-pay-card.is-selected {
    border-color: #FF6B00;
    background: #fff7f1;
    box-shadow: 0 0 0 3px rgba(255, 107, 0, .12);
}
.ps-pay-card input[type="radio"] {
    margin-top: 3px;
    width: 18px;
    height: 18px;
    accent-color: #FF6B00;
    flex-shrink: 0;
}
.ps-checkout-wrap {
    overflow-x: clip;
}
.ps-break-anywhere {
    overflow-wrap: anywhere;
    word-break: break-word;
}
@media (max-width: 575.98px) {
    .ps-checkout-section {
        padding-top: 40px !important;
        padding-bottom: 48px !important;
    }
    .ps-checkout-box {
        padding: 18px !important;
    }
    .ps-checkout-submit {
        min-height: 50px;
    }
}
</style>

<section class="py-120 ps-checkout-section ps-checkout-wrap">
    <div class="container">
        <div class="row gy-4 gy-lg-5">
            <div class="col-lg-7">
                <div class="bg-white border border-neutral-100 tw-rounded-xl tw-p-8 ps-checkout-box shadow-sm">
                    <h3 class="tw-text-2xl fw-semibold tw-mb-2">Customer &amp; Delivery Details</h3>
                    <p class="text-neutral-600 tw-mb-6">No login required. Choose Card, Cash, or Bank Transfer and confirm your order.</p>

                    <form action="<?= base_url('Home/placeOrder'); ?>" method="POST" id="psCheckoutForm" novalidate>
                        <?php if ($this->config->item('csrf_protection')): ?>
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                        <?php endif; ?>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" for="psCustomerName">Full Name *</label>
                                <input type="text" id="psCustomerName" name="customer_name" class="form-control bg-neutral-100" value="<?= htmlspecialchars($old['customer_name'] ?? ''); ?>" required autocomplete="name">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" for="psCustomerPhone">Phone / WhatsApp Number *</label>
                                <input type="tel" id="psCustomerPhone" name="customer_phone" class="form-control bg-neutral-100" placeholder="+974 ..." value="<?= htmlspecialchars($old['customer_phone'] ?? ''); ?>" required autocomplete="tel">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold" for="psCustomerEmail">Email Address <small class="text-muted">(Optional)</small></label>
                                <input type="email" id="psCustomerEmail" name="customer_email" class="form-control bg-neutral-100" value="<?= htmlspecialchars($old['customer_email'] ?? ''); ?>" autocomplete="email">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold" for="psDeliveryAddress">Delivery Address in Qatar / Studio Pickup</label>
                                <textarea id="psDeliveryAddress" name="delivery_address" class="form-control bg-neutral-100" rows="2" placeholder="Street, Building, Zone — or write 'Studio Pickup'"><?= htmlspecialchars($old['delivery_address'] ?? ''); ?></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold" for="psOrderNotes">Order Notes <small class="text-muted">(Optional)</small></label>
                                <textarea id="psOrderNotes" name="notes" class="form-control bg-neutral-100" rows="2" placeholder="Urgent deadline, special finishing notes, etc."><?= htmlspecialchars($old['notes'] ?? ''); ?></textarea>
                            </div>

                            <div class="col-12 tw-mt-4">
                                <label class="form-label fw-semibold d-block tw-mb-2">Payment Method *</label>
                                <div class="d-flex flex-column tw-gap-3" role="radiogroup" aria-label="Payment Method">
                                    <label class="ps-pay-card <?= $selectedMethod === 'card' ? 'is-selected' : ''; ?>" data-pay-option="card">
                                        <input type="radio" name="payment_method" value="card" <?= $selectedMethod === 'card' ? 'checked' : ''; ?> required>
                                        <div>
                                            <div class="fw-semibold text-heading">Card Payment (Credit / Debit / QPay)</div>
                                            <small class="text-neutral-600 d-block">Pay by Visa, Mastercard, or NAPS/QPay via POS on delivery, at studio pickup, or payment link.</small>
                                        </div>
                                    </label>

                                    <label class="ps-pay-card <?= $selectedMethod === 'cash' ? 'is-selected' : ''; ?>" data-pay-option="cash">
                                        <input type="radio" name="payment_method" value="cash" <?= $selectedMethod === 'cash' ? 'checked' : ''; ?> required>
                                        <div>
                                            <div class="fw-semibold text-heading">Cash (On Delivery or Studio Pickup)</div>
                                            <small class="text-neutral-600 d-block">Pay QAR cash when receiving your order or at Al Aziziya Street, Shop 21.</small>
                                        </div>
                                    </label>

                                    <label class="ps-pay-card <?= $selectedMethod === 'bank_transfer' ? 'is-selected' : ''; ?>" data-pay-option="bank_transfer">
                                        <input type="radio" name="payment_method" value="bank_transfer" <?= $selectedMethod === 'bank_transfer' ? 'checked' : ''; ?> required>
                                        <div>
                                            <div class="fw-semibold text-heading">Bank Transfer (QAR)</div>
                                            <small class="text-neutral-600 d-block">Transfer directly to Printstore Qatar&rsquo;s bank account and share the receipt on WhatsApp.</small>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 tw-mt-3">
                                <div id="psPayInfoCard" class="p-3 bg-neutral-100 border rounded-3 <?= $selectedMethod === 'card' ? '' : 'd-none'; ?>">
                                    <div class="fw-semibold text-heading tw-mb-1">Card Payment Details</div>
                                    <p class="small text-neutral-600 mb-0">Our team will confirm your order and provide a portable card machine upon delivery/pickup or send a secure card payment link via WhatsApp.</p>
                                </div>

                                <div id="psPayInfoCash" class="p-3 bg-neutral-100 border rounded-3 <?= $selectedMethod === 'cash' ? '' : 'd-none'; ?>">
                                    <div class="fw-semibold text-heading tw-mb-1">Cash Payment Details</div>
                                    <p class="small text-neutral-600 mb-0">Pay the QAR total in cash upon delivery or at our Al Aziziya studio. Large custom production jobs may require partial deposit confirmation.</p>
                                </div>

                                <div id="psPayInfoBank" class="p-3 bg-neutral-100 border rounded-3 ps-break-anywhere <?= $selectedMethod === 'bank_transfer' ? '' : 'd-none'; ?>">
                                    <div class="fw-semibold text-heading tw-mb-2">Bank Transfer Account Details</div>
                                    <div class="small text-neutral-700">
                                        <?php if (!empty($bank->bank_name)): ?><div><strong>Bank:</strong> <?= htmlspecialchars($bank->bank_name); ?></div><?php endif; ?>
                                        <?php if (!empty($bank->account_name)): ?><div><strong>Account Name:</strong> <?= htmlspecialchars($bank->account_name); ?></div><?php endif; ?>
                                        <?php if (!empty($bank->account_number)): ?><div><strong>Account No:</strong> <?= htmlspecialchars($bank->account_number); ?></div><?php endif; ?>
                                        <?php if (!empty($bank->iban)): ?><div><strong>IBAN:</strong> <?= htmlspecialchars($bank->iban); ?></div><?php endif; ?>
                                        <?php if (!empty($bank->instructions)): ?><div class="text-muted mt-1"><?= htmlspecialchars($bank->instructions); ?></div><?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 tw-mt-3">
                                <button type="submit" id="psCheckoutSubmitBtn" class="btn bg-main-two-600 hover-bg-animation hover-bg-animation-main-600 w-100 tw-py-4 justify-content-center ps-checkout-submit">
                                    <span class="btn-text" id="psCheckoutSubmitLabel">Confirm Order</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="bg-neutral-100 border border-neutral-100 tw-rounded-xl tw-p-8 ps-checkout-box">
                    <h4 class="tw-text-xl fw-semibold tw-mb-4">Order Summary</h4>
                    <?php $grand = 0; foreach ($cart as $c):
                        $sub = (float)$c['unit_price'] * (int)$c['qty'];
                        $grand += $sub;
                    ?>
                        <div class="d-flex justify-content-between align-items-start border-bottom border-neutral-200 tw-py-3 tw-gap-3">
                            <div class="ps-break-anywhere">
                                <div class="fw-semibold text-heading"><?= htmlspecialchars($c['product_name']); ?> &times; <?= (int)$c['qty']; ?></div>
                                <?php if (!empty($c['product_type'])): ?>
                                    <span class="badge bg-white text-neutral-700 border tw-mt-1" style="font-size:11px;"><?= htmlspecialchars($c['product_type']); ?></span>
                                <?php endif; ?>
                                <?php if (!empty($c['options'])): ?>
                                    <small class="text-neutral-600 d-block tw-mt-1"><?= htmlspecialchars($c['options']); ?></small>
                                <?php endif; ?>
                            </div>
                            <span class="fw-bold text-nowrap">QAR <?= number_format($sub, 2); ?></span>
                        </div>
                    <?php endforeach; ?>

                    <div class="d-flex justify-content-between align-items-center tw-pt-4 tw-mt-2 tw-gap-2">
                        <span class="h5 fw-bold mb-0">Total Amount</span>
                        <span class="h4 fw-bold text-main-600 mb-0 text-nowrap">QAR <?= number_format($grand, 2); ?></span>
                    </div>

                    <div class="mt-4 p-3 bg-white border tw-rounded-lg small text-neutral-600">
                        <strong>Accepted Methods:</strong> Card, Cash, or Bank Transfer (QAR). Delivery &amp; urgent turnaround can also be coordinated directly via WhatsApp.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    const cards = document.querySelectorAll('.ps-pay-card');
    const infoMap = {
        card: document.getElementById('psPayInfoCard'),
        cash: document.getElementById('psPayInfoCash'),
        bank_transfer: document.getElementById('psPayInfoBank')
    };
    const labelMap = {
        card: 'Confirm Order (Card)',
        cash: 'Confirm Order (Cash)',
        bank_transfer: 'Place Order (Bank Transfer)'
    };
    const submitLabel = document.getElementById('psCheckoutSubmitLabel');

    function syncPaymentUI(method) {
        cards.forEach(function (card) {
            const input = card.querySelector('input[type="radio"]');
            const active = input && input.value === method;
            card.classList.toggle('is-selected', active);
        });
        Object.keys(infoMap).forEach(function (k) {
            if (infoMap[k]) infoMap[k].classList.toggle('d-none', k !== method);
        });
        if (submitLabel && labelMap[method]) {
            submitLabel.textContent = labelMap[method];
        }
    }

    cards.forEach(function (card) {
        const input = card.querySelector('input[type="radio"]');
        if (!input) return;
        input.addEventListener('change', function () {
            if (input.checked) syncPaymentUI(input.value);
        });
        card.addEventListener('click', function () {
            input.checked = true;
            syncPaymentUI(input.value);
        });
    });

    const checked = document.querySelector('input[name="payment_method"]:checked');
    syncPaymentUI(checked ? checked.value : 'card');
})();
</script>

<?php $this->load->view('includes/user_footer'); ?>
