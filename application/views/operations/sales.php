<?php echo $this->load->view('includes/header.php','',TRUE);?>
<?php echo $this->load->view('includes/sidebar.php','',TRUE);?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row align-items-center mb-3">
                <div class="col-md-6">
                    <h4 class="mb-0">Daily Sales &amp; Job Entry <?php echo !$is_admin ? '<small class="text-muted fs-13">(My Sales &amp; Assigned Jobs)</small>' : ''; ?></h4>
                </div>
                <div class="col-md-6 text-md-end mt-2 mt-md-0">
                    <form method="GET" class="d-inline-flex gap-2 align-items-center">
                        <label class="form-label mb-0 small text-muted">Month:</label>
                        <input type="month" name="month" value="<?php echo htmlspecialchars($selected_month); ?>" class="form-control form-control-sm" onchange="this.form.submit()">
                    </form>
                </div>
            </div>

            <?php if ($this->session->flashdata('flashSuccess')): ?>
                <div class="alert alert-success alert-dismissible fade show"><?php echo htmlspecialchars($this->session->flashdata('flashSuccess')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('flashError')): ?>
                <div class="alert alert-danger alert-dismissible fade show"><?php echo htmlspecialchars($this->session->flashdata('flashError')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card mb-0">
                        <div class="card-body">
                            <p class="text-muted text-uppercase fs-12 mb-1">Today's <?php echo $is_admin ? 'Total' : 'My'; ?> Sales</p>
                            <h4 class="mb-0">QAR <?php echo number_format($summary['today_revenue'], 2); ?></h4>
                            <small class="text-muted"><?php echo (int)$summary['today_jobs']; ?> job(s) today</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-0">
                        <div class="card-body">
                            <p class="text-muted text-uppercase fs-12 mb-1">Monthly <?php echo $is_admin ? 'Total' : 'My'; ?> Revenue (<?php echo htmlspecialchars($selected_month); ?>)</p>
                            <h4 class="mb-0 text-primary">QAR <?php echo number_format($summary['monthly_revenue'], 2); ?></h4>
                            <small class="text-muted"><?php echo (int)$summary['monthly_jobs']; ?> job(s) this month</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-0">
                        <div class="card-body">
                            <p class="text-muted text-uppercase fs-12 mb-1">Logged In As</p>
                            <h5 class="mb-0"><?php echo htmlspecialchars($this->session->userdata('user_name')); ?></h5>
                            <small class="text-success">All new sales auto-attributed to your account</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h5 class="card-title mb-0">Log New Counter / Service Sale</h5></div>
                <div class="card-body">
                    <form method="POST" action="<?php echo base_url('Operations/addSale'); ?>">
                        <div class="row g-3">
                            <div class="col-md-2">
                                <label class="form-label">Sale Date</label>
                                <input type="date" name="sale_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Client Name <span class="text-danger">*</span></label>
                                <input type="text" name="customer_name" class="form-control" required placeholder="Walk-in / Company name">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Client Phone</label>
                                <input type="text" name="customer_phone" class="form-control" placeholder="+974 ...">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Service (Dynamic Pricing)</label>
                                <select name="service_id" id="opServiceId" class="form-select">
                                    <option value="0">-- Custom Service --</option>
                                    <?php foreach ($services as $sv): ?>
                                        <option value="<?php echo (int)$sv->id; ?>" data-unit="<?php echo htmlspecialchars($sv->pricing_unit ?? 'piece'); ?>">
                                            <?php echo htmlspecialchars($sv->product_name); ?> (<?php echo $sv->pricing_type === 'tiered' ? 'Tiered' : 'QAR ' . number_format((float)$sv->price, 2); ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2" id="opCustomServiceWrap">
                                <label class="form-label">Custom Service Name</label>
                                <input type="text" name="service_name_custom" class="form-control" placeholder="e.g., Custom Banner">
                            </div>

                            <div class="col-md-2">
                                <label class="form-label">Quantity <span class="text-danger">*</span></label>
                                <input type="number" name="quantity" id="opQty" class="form-control" min="1" value="1" required>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Width (m) <small class="text-muted">if large format</small></label>
                                <input type="number" step="0.01" min="0" name="width_m" id="opWidth" class="form-control" placeholder="0.00">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Height (m) <small class="text-muted">if large format</small></label>
                                <input type="number" step="0.01" min="0" name="height_m" id="opHeight" class="form-control" placeholder="0.00">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Unit Price (QAR)</label>
                                <input type="number" step="0.01" min="0" name="unit_price" id="opUnitPrice" class="form-control" value="0.00" required>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Add-on / Finish (QAR)</label>
                                <input type="number" step="0.01" min="0" name="addon_price" id="opAddon" class="form-control" value="0.00">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-bold text-primary">Total Amount (QAR)</label>
                                <input type="number" step="0.01" min="0" name="total_amount" id="opTotal" class="form-control fw-bold" value="0.00" required>
                            </div>

                            <div class="col-md-2">
                                <label class="form-label">Production Cost (QAR)</label>
                                <input type="number" step="0.01" min="0" name="production_cost" id="opCost" class="form-control" value="0.00">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Payment Method</label>
                                <select name="payment_method" class="form-select">
                                    <option value="cash">Cash</option>
                                    <option value="card">Card / POS</option>
                                    <option value="bank_transfer">Bank Transfer</option>
                                    <option value="credit">Credit / Due</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Payment Status</label>
                                <select name="payment_status" class="form-select">
                                    <option value="paid">Paid</option>
                                    <option value="partial">Partial</option>
                                    <option value="unpaid">Unpaid</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Assign Designer (Optional)</label>
                                <select name="assigned_designer_id" class="form-select">
                                    <option value="">-- None --</option>
                                    <?php foreach ($designers as $des): ?>
                                        <option value="<?php echo (int)$des->id; ?>"><?php echo htmlspecialchars($des->name); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Specifications</label>
                                <input type="text" name="specifications" class="form-control" placeholder="e.g., 350gsm Matte, Double-sided">
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary px-4">Record Sale</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h5 class="card-title mb-0">Sales &amp; Jobs Log (<?php echo htmlspecialchars($selected_month); ?>)</h5></div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Sale # &amp; Date</th>
                                    <th>Client</th>
                                    <th>Service &amp; Specs</th>
                                    <th>Qty / Size</th>
                                    <th>Total (QAR)</th>
                                    <?php if ($is_admin): ?><th>Cost / Margin</th><?php endif; ?>
                                    <th>Staff / Designer</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($sales)): foreach ($sales as $s): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($s->sale_number); ?></strong><br>
                                        <small class="text-muted"><?php echo date('d M Y', strtotime($s->sale_date)); ?></small>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($s->customer_name); ?><br>
                                        <small class="text-muted"><?php echo htmlspecialchars($s->customer_phone); ?></small>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($s->service_name); ?></strong>
                                        <?php if (!empty($s->specifications)): ?><br><small class="text-muted"><?php echo htmlspecialchars($s->specifications); ?></small><?php endif; ?>
                                    </td>
                                    <td>
                                        <?php echo (int)$s->quantity; ?>
                                        <?php if (!empty($s->width_m) && !empty($s->height_m)): ?>
                                            <br><small class="text-muted"><?php echo $s->width_m . 'm &times; ' . $s->height_m . 'm'; ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong>QAR <?php echo number_format((float)$s->total_amount, 2); ?></strong><br>
                                        <small class="badge bg-light text-dark border"><?php echo strtoupper($s->payment_method); ?> &bull; <?php echo ucfirst($s->payment_status); ?></small>
                                    </td>
                                    <?php if ($is_admin):
                                        $margin = (float)$s->total_amount - (float)$s->production_cost;
                                    ?>
                                    <td>
                                        <small class="text-muted d-block">Cost: QAR <?php echo number_format((float)$s->production_cost, 2); ?></small>
                                        <small class="fw-semibold text-<?php echo $margin >= 0 ? 'success' : 'danger'; ?>">Margin: QAR <?php echo number_format($margin, 2); ?></small>
                                    </td>
                                    <?php endif; ?>
                                    <td>
                                        <small class="d-block">By: <strong><?php echo htmlspecialchars($s->creator_name ?? 'Staff'); ?></strong></small>
                                        <?php if (!empty($s->designer_name)): ?>
                                            <small class="text-info d-block">Designer: <?php echo htmlspecialchars($s->designer_name); ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <form method="POST" action="<?php echo base_url('Operations/updateSaleStatus'); ?>" class="d-grid gap-1">
                                            <input type="hidden" name="sale_id" value="<?php echo (int)$s->id; ?>">
                                            <input type="hidden" name="month" value="<?php echo htmlspecialchars($selected_month); ?>">
                                            <select name="job_status" class="form-select form-select-sm" onchange="this.form.submit()">
                                                <?php foreach (['pending','designing','printing','completed','cancelled'] as $js): ?>
                                                    <option value="<?php echo $js; ?>" <?php echo $s->job_status === $js ? 'selected' : ''; ?>><?php echo ucfirst($js); ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <select name="payment_status" class="form-select form-select-sm" onchange="this.form.submit()">
                                                <?php foreach (['paid','partial','unpaid'] as $ps): ?>
                                                    <option value="<?php echo $ps; ?>" <?php echo $s->payment_status === $ps ? 'selected' : ''; ?>><?php echo ucfirst($ps); ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; else: ?>
                                <tr><td colspan="<?php echo $is_admin ? 8 : 7; ?>" class="text-center text-muted py-4">No sales recorded for <?php echo htmlspecialchars($selected_month); ?>.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
(function() {
    const calcUrl = <?php echo json_encode(base_url('Operations/calcServicePriceAjax')); ?>;
    const serviceEl = document.getElementById('opServiceId');
    const customWrap = document.getElementById('opCustomServiceWrap');
    const qtyEl = document.getElementById('opQty');
    const wEl = document.getElementById('opWidth');
    const hEl = document.getElementById('opHeight');
    const unitEl = document.getElementById('opUnitPrice');
    const addonEl = document.getElementById('opAddon');
    const totalEl = document.getElementById('opTotal');
    const costEl = document.getElementById('opCost');

    function recalcManual() {
        const qty = Math.max(1, parseInt(qtyEl.value || '1', 10));
        const w = parseFloat(wEl.value || '0');
        const h = parseFloat(hEl.value || '0');
        const area = (w > 0 && h > 0) ? (w * h) : 1;
        const unit = parseFloat(unitEl.value || '0');
        const addon = parseFloat(addonEl.value || '0');
        totalEl.value = ((unit * area * qty) + addon).toFixed(2);
    }

    function recalcFromService() {
        const sid = parseInt(serviceEl.value || '0', 10);
        customWrap.style.display = sid > 0 ? 'none' : 'block';
        if (sid <= 0) {
            recalcManual();
            return;
        }
        const body = new URLSearchParams({
            service_id: sid,
            quantity: qtyEl.value || 1,
            width_m: wEl.value || 0,
            height_m: hEl.value || 0,
            addon_price: addonEl.value || 0
        });
        fetch(calcUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: body.toString()
        })
        .then(r => r.json())
        .then(res => {
            if (!res.status) return;
            unitEl.value = res.unit_price.toFixed(2);
            totalEl.value = res.total_amount.toFixed(2);
            if (parseFloat(costEl.value || '0') === 0 && res.production_cost > 0) {
                costEl.value = res.production_cost.toFixed(2);
            }
        })
        .catch(() => {});
    }

    serviceEl.addEventListener('change', recalcFromService);
    qtyEl.addEventListener('input', recalcFromService);
    wEl.addEventListener('input', recalcFromService);
    hEl.addEventListener('input', recalcFromService);
    addonEl.addEventListener('input', recalcFromService);
    unitEl.addEventListener('input', recalcManual);
})();
</script>

<?php echo $this->load->view('includes/footer.php','',TRUE);?>
