<?php
$this->load->view('includes/user_header', [
    'meta_title'       => 'Order Confirmation | Printstore Qatar',
    'page_heading'     => 'Order Confirmation',
    'breadcrumb_label' => 'Confirmation',
]);

$waItems = [];
foreach ($order->items as $it) {
    $waItems[] = "- {$it->product_name} x {$it->quantity}" . ($it->line_total > 0 ? " (QAR " . number_format((float)$it->line_total, 2) . ")" : "");
}
$waText = "Hello PRINTSTORE! I have submitted " . strtoupper($order->order_type) . " #{$order->order_number}.\n"
    . "Name: {$order->customer_name}\n"
    . "Phone: {$order->customer_phone}\n"
    . implode("\n", $waItems)
    . ($order->total_amount > 0 ? "\nTotal: QAR " . number_format((float)$order->total_amount, 2) : "");
?>

<section class="py-120">
    <div class="container" style="max-width:860px;">
        <div class="bg-white border border-neutral-100 tw-rounded-xl tw-p-8">
            <div class="text-center tw-mb-8">
                <span class="subtitle border border-main-600 rounded-pill tw-px-5 tw-py-105 text-main-600 d-inline-block text-uppercase tw-mb-3">
                    <?= $order->order_type === 'quote' ? 'QUOTE REQUEST RECEIVED' : 'ORDER CONFIRMED'; ?>
                </span>
                <h2 class="tw-text-3xl fw-bold">Reference #<?= htmlspecialchars($order->order_number); ?></h2>
                <p class="text-neutral-600">Thank you, <strong><?= htmlspecialchars($order->customer_name); ?></strong>! We have received your <?= $order->order_type; ?>.</p>
            </div>

            <div class="border tw-rounded-xl tw-p-6 tw-mb-6">
                <h5 class="fw-bold tw-mb-3">Items Summary</h5>
                <?php foreach ($order->items as $it): ?>
                <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                    <div>
                        <strong><?= htmlspecialchars($it->product_name); ?></strong> &times; <?= (int)$it->quantity; ?>
                        <?php if (!empty($it->options_summary)): ?>
                            <div class="small text-neutral-500"><?= htmlspecialchars($it->options_summary); ?></div>
                        <?php endif; ?>
                    </div>
                    <?php if ((float)$it->line_total > 0): ?>
                        <div class="fw-bold">QAR <?= number_format((float)$it->line_total, 2); ?></div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
                <?php if ((float)$order->total_amount > 0): ?>
                <div class="d-flex justify-content-between pt-2">
                    <span class="fw-bold">Total Amount</span>
                    <span class="h5 fw-bold mb-0 text-main-600">QAR <?= number_format((float)$order->total_amount, 2); ?></span>
                </div>
                <?php endif; ?>
            </div>

            <?php if ($order->order_type === 'order'): ?>
            <div class="border border-main-600 tw-rounded-xl tw-p-6 tw-mb-6" style="background:#fffaf5;">
                <h5 class="fw-bold tw-mb-3 text-main-600">Bank Account Transfer Details</h5>
                <table class="table table-sm table-borderless small mb-2">
                    <tr><td class="text-neutral-500" style="width:140px;">Bank Name:</td><td class="fw-bold"><?= htmlspecialchars($bank['bank_name'] ?? ''); ?></td></tr>
                    <tr><td class="text-neutral-500">Account Name:</td><td class="fw-bold"><?= htmlspecialchars($bank['account_name'] ?? ''); ?></td></tr>
                    <tr><td class="text-neutral-500">Account No:</td><td class="fw-bold"><?= htmlspecialchars($bank['account_number'] ?? ''); ?></td></tr>
                    <?php if (!empty($bank['iban'])): ?><tr><td class="text-neutral-500">IBAN:</td><td class="fw-bold"><?= htmlspecialchars($bank['iban']); ?></td></tr><?php endif; ?>
                    <?php if (!empty($bank['swift_code'])): ?><tr><td class="text-neutral-500">SWIFT/BIC:</td><td class="fw-bold"><?= htmlspecialchars($bank['swift_code']); ?></td></tr><?php endif; ?>
                    <?php if (!empty($bank['branch'])): ?><tr><td class="text-neutral-500">Branch:</td><td class="fw-bold"><?= htmlspecialchars($bank['branch']); ?></td></tr><?php endif; ?>
                </table>
                <?php if (!empty($bank['bank_instructions'])): ?>
                    <p class="small text-neutral-600 mb-0"><?= nl2br(htmlspecialchars($bank['bank_instructions'])); ?></p>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <div class="d-flex flex-wrap justify-content-center tw-gap-4">
                <a href="https://wa.me/97431166554?text=<?= rawurlencode($waText); ?>" target="_blank" rel="noopener" class="btn" style="background:#25D366;color:#fff;border-radius:50px;">
                    <i class="ph-fill ph-whatsapp-logo tw-me-1"></i> Send Order &amp; Receipt on WhatsApp
                </a>
                <a href="<?= base_url('shop'); ?>" class="btn bg-main-two-600 hover-bg-animation hover-bg-animation-main-600"><span class="btn-text">Continue Shopping</span></a>
            </div>
        </div>
    </div>
</section>

<?php $this->load->view('includes/user_footer'); ?>
