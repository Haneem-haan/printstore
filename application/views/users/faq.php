<?php $this->load->view('includes/user_header', ['meta_title' => 'Frequently Asked Questions | PRINTSTORE']); ?>

<section class="py-5 bg-light">
    <div class="container" style="max-width:860px;">
        <h1 class="h3 fw-bold mb-2">Frequently Asked Questions</h1>
        <p class="text-muted mb-4">Answers about file preparation, turnaround times, bank transfer, and delivery in Qatar.</p>

        <div class="accordion shadow-sm" id="psFaq">
            <?php
            $faqs = [
                ['Do I need an account to place an order?', 'No! You can browse all products, configure options, place an order via Bank Transfer, or order directly on WhatsApp (+974 3116 6554) without creating an account.'],
                ['How do I pay for my order?', 'We accept Bank Account Transfer in QAR. You will see our official bank details at Checkout and on your Order Confirmation page. Once transferred, simply send your receipt on WhatsApp (+974 3116 6554) with your Order ID.'],
                ['Is artwork upload mandatory?', 'No, artwork upload is optional. You can upload your print-ready file (PDF, AI, PNG, JPG, ZIP) on the product or quote page, or send it later via WhatsApp or email (printstoreqa@gmail.com).'],
                ['What is your studio location and working hours?', 'We are located at Building No. 39, Shop No. 21, Al Aziziya Commercial Complex, Al Aziziya Street, Street No. 185, Doha, Qatar.'],
                ['Do you offer bulk discounts?', 'Yes! Many products feature automatic tiered pricing in QAR—just enter your desired quantity on the product page to see the updated unit price, or request a custom quote for large corporate orders.'],
            ];
            foreach ($faqs as $idx => $f): ?>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button <?php echo $idx > 0 ? 'collapsed' : ''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?php echo $idx; ?>">
                        <?php echo htmlspecialchars($f[0]); ?>
                    </button>
                </h2>
                <div id="faq<?php echo $idx; ?>" class="accordion-collapse collapse <?php echo $idx === 0 ? 'show' : ''; ?>" data-bs-parent="#psFaq">
                    <div class="accordion-body text-muted"><?php echo htmlspecialchars($f[1]); ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php $this->load->view('includes/user_footer'); ?>
