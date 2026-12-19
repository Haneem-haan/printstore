<?php $this->load->view('includes/user_header', [
    'meta_title'       => 'Order Confirmed | Printstore Qatar',
    'page_heading'     => 'Order Confirmation',
    'breadcrumb_label' => 'Order Confirmed',
]);

$methodRaw = strtolower((string)($order->payment_method ?? 'bank_transfer'));
$methodMeta = [
    'card' => [
        'label' => 'Card Payment',
        'badge_bg' => '#eef4ff',
        'badge_fg' => '#1d4ed8',
        'badge_border' => '#bfdbfe',
    ],
    'cash' => [
        'label' => 'Cash Payment',
        'badge_bg' => '#ecfdf5',
        'badge_fg' => '#047857',
        'badge_border' => '#a7f3d0',
    ],
    'bank_transfer' => [
        'label' => 'Bank Transfer',
        'badge_bg' => '#fff7ed',
        'badge_fg' => '#c2410c',
        'badge_border' => '#fed7aa',
    ],
][$methodRaw] ?? [
    'label' => ucfirst(str_replace('_', ' ', $methodRaw)),
    'badge_bg' => '#f3f4f6',
    'badge_fg' => '#374151',
    'badge_border' => '#d1d5db',
];

$waMsg = "Hello PRINTSTORE! I placed Order #{$order->order_number}\n"
    . "Name: {$order->customer_name}\n"
    . "Phone: {$order->customer_phone}\n"
    . "Payment Method: {$methodMeta['label']}\n"
    . "Total: QAR " . number_format((float)$order->total_amount, 2) . "\n";
if ($methodRaw === 'bank_transfer') {
    $waMsg .= "Please find my bank transfer receipt / confirm order.";
} elseif ($methodRaw === 'card') {
    $waMsg .= "Please confirm card payment (on delivery / pickup / payment link).";
} else {
    $waMsg .= "I will pay cash on delivery / studio pickup.";
}
?>

<style>
.ps-confirm-wrap {
    overflow-x: clip;
}
.ps-break-anywhere {
    overflow-wrap: anywhere;
    word-break: break-word;
}
.ps-detail-row {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    gap: 12px;
    padding: 8px 0;
    border-bottom: 1px solid #e5e7eb;
}
.ps-detail-row:last-child {
    border-bottom: 0;
}
.ps-cta-btn {
    min-height: 48px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
@media (max-width: 575.98px) {
    .ps-confirm-section {
        padding-top: 40px !important;
        padding-bottom: 48px !important;
    }
    .ps-confirm-card {
        padding: 18px !important;
        border-radius: 14px !important;
    }
    .ps-confirm-subcard {
        padding: 16px !important;
    }
    .ps-detail-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 2px;
    }
    .ps-confirm-actions {
        flex-direction: column;
        align-items: stretch !important;
    }
    .ps-confirm-actions .ps-cta-btn {
        width: 100%;
    }
}
</style>

<section class="py-120 ps-confirm-section ps-confirm-wrap">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="bg-white border border-neutral-100 tw-rounded-xl tw-p-8 ps-confirm-card shadow-sm">
                    <div class="text-center tw-mb-6">
                        <span class="badge rounded-pill px-3 py-2 tw-mb-3 d-inline-block" style="background:#e8f8ef;color:#12804a;font-size:13px;">
                            <?= $order->order_type === 'quote' ? 'QUOTE REQUEST RECEIVED' : 'ORDER PLACED SUCCESSFULLY'; ?>
                        </span>
                        <h2 class="tw-text-3xl fw-bold tw-mb-2 ps-break-anywhere">Order #<?= htmlspecialchars($order->order_number); ?></h2>
                        <p class="text-neutral-600 mb-3">Thank you, <?= htmlspecialchars($order->customer_name); ?>. Our studio team will contact you shortly.</p>
                        <div>
                            <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background:<?= $methodMeta['badge_bg']; ?>; color:<?= $methodMeta['badge_fg']; ?>; border:1px solid <?= $methodMeta['badge_border']; ?>; font-size:13px;">
                                Payment Method: <?= htmlspecialchars($methodMeta['label']); ?>
                            </span>
                        </div>
                    </div>

                    <?php if ($order->order_type !== 'quote'): ?>
                        <div class="bg-neutral-100 tw-rounded-lg tw-p-6 ps-confirm-subcard tw-mb-6 border">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 tw-mb-3">
                                <h5 class="fw-bold mb-0">Order &amp; Payment Details</h5>
                                <span class="fw-bold text-main-600 fs-5">QAR <?= number_format((float)$order->total_amount, 2); ?></span>
                            </div>

                            <div class="ps-detail-row">
                                <span class="text-neutral-600 small fw-semibold">Order Reference</span>
                                <span class="fw-bold text-heading ps-break-anywhere"><?= htmlspecialchars($order->order_number); ?></span>
                            </div>
                            <div class="ps-detail-row">
                                <span class="text-neutral-600 small fw-semibold">Selected Payment Method</span>
                                <span class="fw-bold text-heading"><?= htmlspecialchars($methodMeta['label']); ?></span>
                            </div>
                            <div class="ps-detail-row">
                                <span class="text-neutral-600 small fw-semibold">Customer Phone</span>
                                <span class="text-heading ps-break-anywhere"><?= htmlspecialchars($order->customer_phone); ?></span>
                            </div>
                            <?php if (!empty($order->delivery_address)): ?>
                            <div class="ps-detail-row">
                                <span class="text-neutral-600 small fw-semibold">Delivery / Pickup</span>
                                <span class="text-heading ps-break-anywhere"><?= htmlspecialchars($order->delivery_address); ?></span>
                            </div>
                            <?php endif; ?>

                            <?php if ($methodRaw === 'bank_transfer'): ?>
                                <div class="mt-3 pt-3 border-top">
                                    <div class="fw-semibold text-heading tw-mb-2">Bank Transfer Instructions (Qatar)</div>
                                    <p class="small text-neutral-600 tw-mb-2">Please transfer the total amount to our Qatar bank account and send the receipt via WhatsApp referencing <strong><?= htmlspecialchars($order->order_number); ?></strong>.</p>
                                    <?php if (!empty($bank->bank_name)): ?>
                                        <div class="ps-detail-row"><span class="text-neutral-600 small fw-semibold">Bank Name</span><span class="ps-break-anywhere"><?= htmlspecialchars($bank->bank_name); ?></span></div>
                                    <?php endif; ?>
                                    <?php if (!empty($bank->account_name)): ?>
                                        <div class="ps-detail-row"><span class="text-neutral-600 small fw-semibold">Account Name</span><span class="ps-break-anywhere"><?= htmlspecialchars($bank->account_name); ?></span></div>
                                    <?php endif; ?>
                                    <?php if (!empty($bank->account_number)): ?>
                                        <div class="ps-detail-row"><span class="text-neutral-600 small fw-semibold">Account No</span><span class="ps-break-anywhere"><?= htmlspecialchars($bank->account_number); ?></span></div>
                                    <?php endif; ?>
                                    <?php if (!empty($bank->iban)): ?>
                                        <div class="ps-detail-row"><span class="text-neutral-600 small fw-semibold">IBAN</span><span class="ps-break-anywhere fw-semibold"><?= htmlspecialchars($bank->iban); ?></span></div>
                                    <?php endif; ?>
                                    <?php if (!empty($bank->instructions)): ?>
                                        <p class="small text-neutral-600 mt-2 mb-0 ps-break-anywhere"><?= htmlspecialchars($bank->instructions); ?></p>
                                    <?php endif; ?>
                                </div>
                            <?php elseif ($methodRaw === 'card'): ?>
                                <div class="mt-3 pt-3 border-top">
                                    <div class="fw-semibold text-heading tw-mb-1">Next Step — Card Payment</div>
                                    <p class="small text-neutral-600 mb-0">Our team will send a secure payment link via WhatsApp or bring a portable card terminal upon delivery / studio pickup at Building No. 39, Shop No. 21, Al Aziziya Street, Doha.</p>
                                </div>
                            <?php else: ?>
                                <div class="mt-3 pt-3 border-top">
                                    <div class="fw-semibold text-heading tw-mb-1">Next Step — Cash Payment</div>
                                    <p class="small text-neutral-600 mb-0">Pay <strong>QAR <?= number_format((float)$order->total_amount, 2); ?></strong> in cash when collecting from Al Aziziya Studio or upon delivery in Qatar. Tap WhatsApp below to confirm delivery timing.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($order->items)): ?>
                        <h6 class="fw-bold tw-mb-3">Items Summary</h6>
                        <div class="d-flex flex-column tw-gap-2 tw-mb-6">
                            <?php foreach ($order->items as $it): ?>
                                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 border rounded-3 p-3 bg-white">
                                    <div class="ps-break-anywhere" style="min-width:0; flex:1 1 200px;">
                                        <div class="fw-semibold text-heading"><?= htmlspecialchars($it->product_name); ?> &times; <?= (int)$it->quantity; ?></div>
                                        <?php if (!empty($it->product_type)): ?>
                                            <span class="badge bg-light text-dark border mt-1" style="font-size:11px;"><?= htmlspecialchars($it->product_type); ?></span>
                                        <?php endif; ?>
                                        <?php if (!empty($it->options_summary)): ?>
                                            <small class="text-neutral-600 d-block mt-1"><?= htmlspecialchars($it->options_summary); ?></small>
                                        <?php endif; ?>
                                    </div>
                                    <span class="fw-bold text-nowrap">QAR <?= number_format((float)$it->line_total, 2); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="d-flex flex-wrap justify-content-center tw-gap-3 ps-confirm-actions">
                        <a href="https://wa.me/97431166554?text=<?= rawurlencode($waMsg); ?>" target="_blank" rel="noopener" class="btn ps-cta-btn px-4" style="background:#25D366;color:#fff;border-radius:50px;">
                            <i class="ph-fill ph-whatsapp-logo tw-me-2"></i> Confirm via WhatsApp
                        </a>
                        <button type="button" onclick="window.print()" class="btn btn-outline-secondary ps-cta-btn px-4" style="border-radius:50px;">
                            Print Receipt
                        </button>
                        <a href="<?= base_url('shop'); ?>" class="btn bg-main-two-600 hover-bg-animation hover-bg-animation-main-600 ps-cta-btn px-4">
                            <span class="btn-text">Continue Shopping</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $this->load->view('includes/user_footer'); ?>
