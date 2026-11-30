<?php $this->load->view('includes/user_header', [
    'meta_title'       => 'Frequently Asked Questions | Printstore Qatar',
    'page_heading'     => 'Frequently Asked Questions',
    'breadcrumb_label' => 'FAQ',
]); ?>

<section class="py-120">
    <div class="container" style="max-width:880px;">
        <div class="section-heading tw-mb-10 text-center">
            <span class="subtitle border border-main-600 rounded-pill tw-px-5 tw-py-105 text-main-600 d-inline-flex align-items-center tw-gap-105 text-uppercase tw-leading-none">
                <i class="ph-fill ph-caret-double-right"></i> FAQ
            </span>
            <h2 class="text-reveal fw-semibold tw-mt-4">Common Questions &amp; Answers</h2>
        </div>

        <div class="accordion" id="psFaq">
            <?php
            $faqs = [
                ['Do I need an account to place an order?', 'No! You can browse all products, configure options, place an order via Bank Transfer, or order directly on WhatsApp (+974 3116 6554) without creating an account.'],
                ['How do I pay for my order?', 'We accept Bank Account Transfer in QAR. You will see our official bank details at Checkout and on your Order Confirmation page. Once transferred, simply send your receipt on WhatsApp (+974 3116 6554) with your Order ID.'],
                ['Is artwork upload mandatory?', 'No, artwork upload is optional. You can upload your print-ready file (PDF, AI, PNG, JPG, ZIP) on the product or quote page, or send it later via WhatsApp or email (printstoreqa@gmail.com).'],
                ['What is your studio location?', 'We are located at Building No. 39, Shop No. 21, Al Aziziya Commercial Complex, Al Aziziya Street, Street No. 185, Doha, Qatar.'],
                ['Do you offer bulk discounts?', 'Yes! Many products feature automatic tiered pricing in QAR—just enter your desired quantity on the product page to see the updated unit price, or request a custom quote for large corporate orders.'],
            ];
            foreach ($faqs as $idx => $f): ?>
            <div class="accordion-item border border-neutral-100 tw-rounded-xl tw-mb-4 overflow-hidden">
                <h2 class="accordion-header">
                    <button class="accordion-button fw-semibold <?= $idx > 0 ? 'collapsed' : ''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?= $idx; ?>">
                        <?= htmlspecialchars($f[0]); ?>
                    </button>
                </h2>
                <div id="faq<?= $idx; ?>" class="accordion-collapse collapse <?= $idx === 0 ? 'show' : ''; ?>" data-bs-parent="#psFaq">
                    <div class="accordion-body text-body"><?= htmlspecialchars($f[1]); ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php $this->load->view('includes/user_footer'); ?>
