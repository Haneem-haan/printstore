<?php
$metaTitle = !empty($product->seo_title) ? $product->seo_title : ($product->product_name . ' | PRINTSTORE');
$this->load->view('includes/user_header', [
    'meta_title'       => $metaTitle,
    'meta_description' => $product->seo_description ?? $product->short_description ?? '',
]);

$hasDiscount = !empty($product->discount_price) && (float)$product->discount_price > 0 && (float)$product->discount_price < (float)$product->price;
$basePrice   = $hasDiscount ? (float)$product->discount_price : (float)$product->price;
$moq         = max(1, (int)($product->moq ?: 1));
$mainImg     = ps_resolve_image([
    !empty($product->main_image) ? 'uploads/products/' . $product->main_image : '',
    !empty($product->category_image) ? 'uploads/categories/' . $product->category_image : '',
], 'user_assets/images/custom/home/frames.png');

$sizes     = array_filter(array_map('trim', explode(',', (string)$product->size)));
$papers    = array_filter(array_map('trim', explode(',', (string)$product->paper_type)));
$colors    = array_filter(array_map('trim', explode(',', (string)$product->color)));
$materials = array_filter(array_map('trim', explode(',', (string)$product->material)));
?>

<section class="py-5">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?php echo base_url('shop'); ?>">Shop</a></li>
                <?php if (!empty($product->category_name)): ?>
                    <li class="breadcrumb-item"><a href="<?php echo base_url('category/' . ($product->category_slug ?: $product->category_id)); ?>"><?php echo htmlspecialchars($product->category_name); ?></a></li>
                <?php endif; ?>
                <li class="breadcrumb-item active"><?php echo htmlspecialchars($product->product_name); ?></li>
            </ol>
        </nav>

        <div class="row g-5">
            <div class="col-lg-5">
                <div class="border rounded p-2 bg-white shadow-sm mb-3">
                    <img id="psMainProductImg" src="<?php echo $mainImg; ?>" alt="<?php echo htmlspecialchars($product->product_name); ?>" class="img-fluid w-100 rounded" style="max-height:420px; object-fit:contain;">
                </div>
                <?php if (!empty($gallery)): ?>
                <div class="d-flex flex-wrap gap-2">
                    <img src="<?php echo $mainImg; ?>" class="rounded border" style="width:72px; height:72px; object-fit:cover; cursor:pointer;" onclick="document.getElementById('psMainProductImg').src=this.src;">
                    <?php foreach ($gallery as $g):
                        $gPath = 'uploads/products/' . $g->image;
                        if (!is_file(FCPATH . $gPath)) continue;
                    ?>
                        <img src="<?php echo base_url($gPath); ?>" class="rounded border" style="width:72px; height:72px; object-fit:cover; cursor:pointer;" onclick="document.getElementById('psMainProductImg').src=this.src;">
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-7">
                <?php if (!empty($product->category_name)): ?>
                    <span class="badge bg-light text-dark border mb-2"><?php echo htmlspecialchars($product->category_name); ?></span>
                <?php endif; ?>
                <h1 class="h2 fw-bold mb-2"><?php echo htmlspecialchars($product->product_name); ?></h1>

                <div class="mb-3">
                    <span class="h3 fw-bold" style="color:#FF6B00;" id="psUnitPriceLabel">QAR <?php echo number_format($basePrice, 2); ?></span>
                    <small class="text-muted">/ unit</small>
                    <?php if ($hasDiscount): ?>
                        <span class="text-muted text-decoration-line-through ms-2">QAR <?php echo number_format((float)$product->price, 2); ?></span>
                    <?php endif; ?>
                </div>

                <?php if (!empty($product->short_description)): ?>
                    <p class="text-muted"><?php echo nl2br(htmlspecialchars($product->short_description)); ?></p>
                <?php endif; ?>

                <div class="d-flex flex-wrap gap-3 small text-muted mb-3">
                    <span><strong>Min Order (MOQ):</strong> <?php echo $moq; ?> pcs</span>
                    <?php if (!empty($product->turnaround_time)): ?>
                        <span><strong>Turnaround:</strong> <?php echo htmlspecialchars($product->turnaround_time); ?></span>
                    <?php endif; ?>
                </div>

                <?php if (!empty($tiers)): ?>
                <div class="mb-4">
                    <h6 class="fw-bold mb-2">Bulk Tier Pricing (QAR)</h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0">
                            <thead class="table-light">
                                <tr><th>Quantity</th><th>Price per Unit</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tiers as $t): ?>
                                <tr>
                                    <td><?php echo (int)$t->min_qty; ?><?php echo !empty($t->max_qty) ? ' - ' . (int)$t->max_qty : '+'; ?></td>
                                    <td class="fw-bold" style="color:#FF6B00;">QAR <?php echo number_format((float)$t->price, 2); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>

                <form action="<?php echo base_url('Home/addToCart'); ?>" method="POST" enctype="multipart/form-data" class="border rounded p-4 bg-light">
                    <input type="hidden" name="product_id" value="<?php echo (int)$product->id; ?>">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Quantity</label>
                            <input type="number" name="quantity" id="psQty" class="form-control" min="<?php echo $moq; ?>" value="<?php echo $moq; ?>" required>
                        </div>
                        <?php if (!empty($sizes)): ?>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Size</label>
                            <select name="size" id="psSize" class="form-select">
                                <?php foreach ($sizes as $s): ?><option value="<?php echo htmlspecialchars($s); ?>"><?php echo htmlspecialchars($s); ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($papers)): ?>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Paper / Finish</label>
                            <select name="paper_type" id="psPaper" class="form-select">
                                <?php foreach ($papers as $pOpt): ?><option value="<?php echo htmlspecialchars($pOpt); ?>"><?php echo htmlspecialchars($pOpt); ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($colors)): ?>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Color</label>
                            <select name="color" id="psColor" class="form-select">
                                <?php foreach ($colors as $cOpt): ?><option value="<?php echo htmlspecialchars($cOpt); ?>"><?php echo htmlspecialchars($cOpt); ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($materials)): ?>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Material</label>
                            <select name="material" id="psMaterial" class="form-select">
                                <?php foreach ($materials as $mOpt): ?><option value="<?php echo htmlspecialchars($mOpt); ?>"><?php echo htmlspecialchars($mOpt); ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <?php endif; ?>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Upload Design / Artwork <small class="text-muted">(Optional — PDF, AI, PNG, JPG, ZIP)</small></label>
                            <input type="file" name="artwork" class="form-control" accept=".pdf,.ai,.eps,.psd,.png,.jpg,.jpeg,.webp,.svg,.zip">
                        </div>

                        <div class="col-12 d-flex justify-content-between align-items-center bg-white p-3 rounded border">
                            <span class="fw-semibold">Estimated Total:</span>
                            <span class="h4 fw-bold mb-0" style="color:#FF6B00;" id="psTotalPriceLabel">QAR <?php echo number_format($basePrice * $moq, 2); ?></span>
                        </div>

                        <div class="col-12 d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-lg ps-btn-brand flex-grow-1">Add to Cart (Bank Transfer)</button>
                            <a id="psWhatsappOrderBtn" href="#" target="_blank" rel="noopener" class="btn btn-lg ps-btn-whatsapp flex-grow-1">Order / Enquire on WhatsApp</a>
                            <a href="<?php echo base_url('quote?product=' . urlencode($product->product_name)); ?>" class="btn btn-lg btn-outline-dark">Request Custom Quote</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <?php if (!empty($product->description)): ?>
        <div class="mt-5 pt-4 border-top">
            <h3 class="h5 fw-bold mb-3">Product Description</h3>
            <div><?php echo $product->description; ?></div>
        </div>
        <?php endif; ?>

        <?php if (!empty($related_products) && count($related_products) > 1): ?>
        <div class="mt-5 pt-4 border-top">
            <h3 class="h5 fw-bold mb-4">Related Products</h3>
            <div class="row g-4">
                <?php foreach (array_slice($related_products, 0, 4) as $rp): if ($rp->id == $product->id) continue; ?>
                    <?php $this->load->view('includes/product_card', ['p' => $rp]); ?>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
(function() {
    const basePrice = <?php echo json_encode($basePrice); ?>;
    const pricingType = <?php echo json_encode($product->pricing_type ?? 'fixed'); ?>;
    const moq = <?php echo (int)$moq; ?>;
    const tiers = <?php
        $sortedTiers = $tiers ?? [];
        usort($sortedTiers, function($a, $b) { return (int)$b->min_qty <=> (int)$a->min_qty; });
        echo json_encode(array_map(function($t){
            return ['min' => (int)$t->min_qty, 'max' => (int)$t->max_qty, 'price' => (float)$t->price];
        }, $sortedTiers));
    ?>;
    const productName = <?php echo json_encode($product->product_name); ?>;
    const productUrl = <?php echo json_encode(base_url('product/' . ($product->slug ?: $product->id))); ?>;

    const qtyEl = document.getElementById('psQty');
    const unitEl = document.getElementById('psUnitPriceLabel');
    const totalEl = document.getElementById('psTotalPriceLabel');
    const waBtn = document.getElementById('psWhatsappOrderBtn');

    function updateCalc() {
        const qty = Math.max(moq, parseInt(qtyEl.value || moq, 10));
        let unit = basePrice;
        if (pricingType === 'tiered') {
            for (const t of tiers) {
                if (qty >= t.min && (t.max === 0 || qty <= t.max)) {
                    unit = t.price;
                    break;
                }
            }
        }
        const total = unit * qty;
        unitEl.textContent = 'QAR ' + unit.toFixed(2);
        totalEl.textContent = 'QAR ' + total.toFixed(2);

        const opts = [];
        ['psSize', 'psPaper', 'psColor', 'psMaterial'].forEach(id => {
            const el = document.getElementById(id);
            if (el && el.value) opts.push(el.previousElementSibling.textContent + ': ' + el.value);
        });

        const msg = `Hello PRINTSTORE! I would like to order:\n*Product:* ${productName}\n*Quantity:* ${qty}\n`
            + (opts.length ? `*Options:* ${opts.join(', ')}\n` : '')
            + `*Estimated Total:* QAR ${total.toFixed(2)}\n*Link:* ${productUrl}`;
        waBtn.href = 'https://wa.me/97431166554?text=' + encodeURIComponent(msg);
    }

    qtyEl.addEventListener('input', updateCalc);
    ['psSize', 'psPaper', 'psColor', 'psMaterial'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('change', updateCalc);
    });
    updateCalc();
})();
</script>

<?php $this->load->view('includes/user_footer'); ?>
