<?php
$this->load->view('includes/user_header', ['meta_title' => 'Order Confirmation | PRINTSTORE']);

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

<section class="py-5 bg-light">
    <div class="container" style="max-width:820px;">
        <div class="card border-0 shadow-sm p-4 p-md-5">
            <div class="text-center mb-4">
                <span class="badge rounded-pill px-3 py-2 mb-2" style="background:#FF6B00; color:#fff;">
                    <?php echo $order->order_type === 'quote' ? 'QUOTE REQUEST RECEIVED' : 'ORDER CONFIRMED'; ?>
                </span>
                <h1 class="h3 fw-bold">Reference #<?php echo htmlspecialchars($order->order_number); ?></h1>
                <p class="text-muted">Thank you, <strong><?php echo htmlspecialchars($order->customer_name); ?></strong>! We have received your <?php echo $order->order_type; ?>.</p>
            </div>

            <div class="border rounded p-3 bg-white mb-4">
                <h6 class="fw-bold mb-3">Items Summary</h6>
                <?php foreach ($order->items as $it): ?>
                <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                    <div>
                        <strong><?php echo htmlspecialchars($it->product_name); ?></strong> &times; <?php echo (int)$it->quantity; ?>
                        <?php if (!empty($it->options_summary)): ?>
                            <div class="small text-muted"><?php echo htmlspecialchars($it->options_summary); ?></div>
                        <?php endif; ?>
                    </div>
                    <?php if ((float)$it->line_total > 0): ?>
                        <div class="fw-bold">QAR <?php echo number_format((float)$it->line_total, 2); ?></div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
                <?php if ((float)$order->total_amount > 0): ?>
                <div class="d-flex justify-content-between pt-2">
                    <span class="fw-bold">Total Amount</span>
                    <span class="h5 fw-bold mb-0" style="color:#FF6B00;">QAR <?php echo number_format((float)$order->total_amount, 2); ?></span>
                </div>
                <?php endif; ?>
            </div>

            <?php if ($order->order_type === 'order'): ?>
            <div class="border rounded p-4 mb-4" style="background:#fffaf5; border-color:#FF6B00 !important;">
                <h5 class="fw-bold mb-2">Bank Account Transfer Details</h5>
                <table class="table table-sm table-borderless small mb-2">
                    <tr><td class="text-muted" style="width:140px;">Bank Name:</td><td class="fw-bold"><?php echo htmlspecialchars($bank['bank_name'] ?? ''); ?></td></tr>
                    <tr><td class="text-muted">Account Name:</td><td class="fw-bold"><?php echo htmlspecialchars($bank['account_name'] ?? ''); ?></td></tr>
                    <tr><td class="text-muted">Account No:</td><td class="fw-bold"><?php echo htmlspecialchars($bank['account_number'] ?? ''); ?></td></tr>
                    <?php if (!empty($bank['iban'])): ?><tr><td class="text-muted">IBAN:</td><td class="fw-bold"><?php echo htmlspecialchars($bank['iban']); ?></td></tr><?php endif; ?>
                    <?php if (!empty($bank['swift_code'])): ?><tr><td class="text-muted">SWIFT/BIC:</td><td class="fw-bold"><?php echo htmlspecialchars($bank['swift_code']); ?></td></tr><?php endif; ?>
                    <?php if (!empty($bank['branch'])): ?><tr><td class="text-muted">Branch:</td><td class="fw-bold"><?php echo htmlspecialchars($bank['branch']); ?></td></tr><?php endif; ?>
                </table>
                <?php if (!empty($bank['bank_instructions'])): ?>
                    <p class="small text-muted mb-0"><?php echo nl2br(htmlspecialchars($bank['bank_instructions'])); ?></p>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="https://wa.me/97431166554?text=<?php echo rawurlencode($waText); ?>" target="_blank" rel="noopener" class="btn btn-lg ps-btn-whatsapp">
                    Send Order &amp; Receipt on WhatsApp
                </a>
                <a href="<?php echo base_url('shop'); ?>" class="btn btn-lg btn-outline-dark">Continue Shopping</a>
            </div>
        </div>
    </div>
</section>

<?php $this->load->view('includes/user_footer'); ?>
