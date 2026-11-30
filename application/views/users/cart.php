<?php $this->load->view('includes/user_header', ['meta_title' => 'Your Cart | PRINTSTORE']); ?>

<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div>
                <h1 class="h3 fw-bold mb-1">Your Printing Cart</h1>
                <p class="text-muted small mb-0">Quantities and tier prices update automatically. No account required.</p>
            </div>
            <?php if (!empty($cart)): ?>
                <a href="<?php echo base_url('Home/clearCart'); ?>"
                   class="btn btn-sm btn-outline-danger"
                   onclick="return confirm('Remove all items from your cart?');">
                    Clear Cart
                </a>
            <?php endif; ?>
        </div>

        <?php if (empty($cart)): ?>
            <div class="card border-0 shadow-sm p-5 text-center">
                <h5 class="mb-2">Your cart is empty</h5>
                <p class="text-muted mb-4">Browse our products or request a custom printing quote.</p>
                <div>
                    <a href="<?php echo base_url('shop'); ?>" class="btn ps-btn-brand me-2">Browse Products</a>
                    <a href="<?php echo base_url('quote'); ?>" class="btn btn-outline-dark">Get a Quote</a>
                </div>
            </div>
        <?php else: ?>
            <div class="card border-0 shadow-sm">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th>Options &amp; Artwork</th>
                                <th>Unit Price</th>
                                <th style="width:170px;">Quantity</th>
                                <th>Subtotal</th>
                                <th style="width:60px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $grandTotal = $summary['grand_total'] ?? 0;
                            foreach ($cart as $rowId => $item):
                                $moq = max(1, (int)($item['moq'] ?? 1));
                                $sub = (float)$item['unit_price'] * (int)$item['qty'];
                                $cartImg = ps_resolve_image([
                                    !empty($item['image']) ? 'uploads/products/' . $item['image'] : '',
                                    !empty($item['category_image']) ? 'uploads/categories/' . $item['category_image'] : '',
                                ], 'user_assets/images/custom/home/frames.png');
                            ?>
                            <tr data-row-id="<?php echo htmlspecialchars($rowId); ?>" data-moq="<?php echo $moq; ?>">
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="<?php echo $cartImg; ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>" style="width:64px; height:64px; object-fit:cover;" class="rounded border flex-shrink-0">
                                        <div>
                                            <a href="<?php echo base_url('product/' . ($item['slug'] ?: $item['product_id'])); ?>" class="fw-bold text-dark text-decoration-none d-block">
                                                <?php echo htmlspecialchars($item['product_name']); ?>
                                            </a>
                                            <?php if ($moq > 1): ?>
                                                <small class="text-muted">Min Order: <?php echo $moq; ?> pcs</small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <small class="text-muted d-block mb-1"><?php echo htmlspecialchars($item['options'] ?: 'Standard'); ?></small>
                                    <?php if (!empty($item['artwork_file'])): ?>
                                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                            <span class="badge bg-success-subtle text-success border border-success-subtle">
                                                File: <?php echo htmlspecialchars($item['artwork_name'] ?? $item['artwork_file']); ?>
                                            </span>
                                            <a href="<?php echo base_url('Home/removeCartArtwork/' . $rowId); ?>"
                                               class="small text-danger text-decoration-none"
                                               onclick="return confirm('Remove uploaded artwork file?');">Remove file</a>
                                        </div>
                                    <?php endif; ?>
                                    <form action="<?php echo base_url('Home/updateCartArtwork/' . $rowId); ?>" method="POST" enctype="multipart/form-data" class="d-inline-block">
                                        <label class="btn btn-sm btn-outline-secondary py-0 px-2" style="font-size:12px; cursor:pointer;">
                                            <?php echo !empty($item['artwork_file']) ? 'Replace Artwork' : '+ Upload Artwork (Optional)'; ?>
                                            <input type="file" name="artwork" class="d-none" accept=".pdf,.ai,.eps,.psd,.png,.jpg,.jpeg,.webp,.svg,.zip" onchange="this.form.submit()">
                                        </label>
                                    </form>
                                </td>
                                <td>
                                    <span class="ps-row-unit fw-semibold">QAR <?php echo number_format((float)$item['unit_price'], 2); ?></span>
                                </td>
                                <td>
                                    <div class="input-group input-group-sm" style="max-width:145px;">
                                        <button type="button" class="btn btn-outline-secondary ps-qty-dec" aria-label="Decrease quantity">&minus;</button>
                                        <input type="number" class="form-control text-center ps-qty-input" value="<?php echo (int)$item['qty']; ?>" min="<?php echo $moq; ?>">
                                        <button type="button" class="btn btn-outline-secondary ps-qty-inc" aria-label="Increase quantity">+</button>
                                    </div>
                                    <small class="text-danger d-none ps-moq-hint">Min: <?php echo $moq; ?> pcs</small>
                                </td>
                                <td class="fw-bold" style="color:#FF6B00;">
                                    <span class="ps-row-subtotal">QAR <?php echo number_format($sub, 2); ?></span>
                                </td>
                                <td class="text-end">
                                    <a href="<?php echo base_url('Home/removeCart/' . $rowId); ?>"
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Remove this item from cart?');">&times;</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-3 p-4">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <a href="<?php echo base_url('shop'); ?>" class="btn btn-outline-secondary">Continue Shopping</a>
                        <span class="small text-muted">Delivery / Pickup arranged via WhatsApp</span>
                    </div>
                    <div class="text-end">
                        <div class="h5 fw-bold mb-2">Total: <span id="psGrandTotal" style="color:#FF6B00;">QAR <?php echo number_format($grandTotal, 2); ?></span></div>
                        <div class="d-flex flex-wrap gap-2 justify-content-end">
                            <a href="<?php echo base_url('checkout'); ?>" class="btn ps-btn-brand">Proceed to Checkout (Bank Transfer)</a>
                            <a id="psCartWhatsappBtn" href="<?php echo htmlspecialchars($summary['whatsapp_url']); ?>" target="_blank" rel="noopener" class="btn ps-btn-whatsapp">Order Cart via WhatsApp</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php if (!empty($cart)): ?>
<script>
(function() {
    const endpoint = <?php echo json_encode(base_url('Home/updateCartAjax')); ?>;
    const grandTotalEl = document.getElementById('psGrandTotal');
    const waBtn = document.getElementById('psCartWhatsappBtn');
    const headerBadge = document.querySelector('.ps-cart-badge');

    function sendQtyUpdate(row, newQty) {
        const rowId = row.dataset.rowId;
        const moq = parseInt(row.dataset.moq || '1', 10);
        const input = row.querySelector('.ps-qty-input');
        const moqHint = row.querySelector('.ps-moq-hint');

        let qty = parseInt(newQty || moq, 10);
        if (isNaN(qty) || qty < moq) {
            qty = moq;
            if (moqHint) moqHint.classList.remove('d-none');
        } else if (moqHint) {
            moqHint.classList.add('d-none');
        }
        input.value = qty;

        const body = new URLSearchParams();
        body.append('row_id', rowId);
        body.append('qty', qty);

        fetch(endpoint, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: body.toString()
        })
        .then(r => r.json())
        .then(res => {
            if (!res.status) return;
            input.value = res.qty;
            row.querySelector('.ps-row-unit').textContent = 'QAR ' + res.unit_price;
            row.querySelector('.ps-row-subtotal').textContent = 'QAR ' + res.line_total;
            if (grandTotalEl) grandTotalEl.textContent = 'QAR ' + res.grand_total;
            if (waBtn && res.whatsapp_url) waBtn.href = res.whatsapp_url;
            if (headerBadge) headerBadge.textContent = res.cart_count;
        })
        .catch(() => {});
    }

    document.querySelectorAll('tr[data-row-id]').forEach(row => {
        const input = row.querySelector('.ps-qty-input');
        const decBtn = row.querySelector('.ps-qty-dec');
        const incBtn = row.querySelector('.ps-qty-inc');
        const moq = parseInt(row.dataset.moq || '1', 10);

        let debounceTimer = null;
        decBtn.addEventListener('click', () => {
            const cur = parseInt(input.value || moq, 10);
            sendQtyUpdate(row, Math.max(moq, cur - 1));
        });
        incBtn.addEventListener('click', () => {
            const cur = parseInt(input.value || moq, 10);
            sendQtyUpdate(row, cur + 1);
        });
        input.addEventListener('input', () => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                sendQtyUpdate(row, input.value);
            }, 300);
        });
    });
})();
</script>
<?php endif; ?>

<?php $this->load->view('includes/user_footer'); ?>
