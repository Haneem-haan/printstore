<?php echo $this->load->view('includes/header.php','',TRUE);?>
<?php echo $this->load->view('includes/sidebar.php','',TRUE);?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row align-items-center mb-3">
                <div class="col-md-6">
                    <h4 class="mb-0">Quick Bill Entry <?php echo !$is_admin ? '<small class="text-muted fs-13">(My Bills)</small>' : ''; ?></h4>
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
                <div class="col-md-3 col-sm-6">
                    <div class="card mb-0">
                        <div class="card-body">
                            <p class="text-muted text-uppercase fs-12 mb-1">Today's <?php echo $is_admin ? 'Total' : 'My'; ?> Bills</p>
                            <h4 class="mb-0">QAR <?php echo number_format($summary['today_revenue'], 2); ?></h4>
                            <small class="text-muted"><?php echo (int)$summary['today_jobs']; ?> bill(s) today</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card mb-0">
                        <div class="card-body">
                            <p class="text-muted text-uppercase fs-12 mb-1">Monthly <?php echo $is_admin ? 'Total' : 'My'; ?> Revenue (<?php echo htmlspecialchars($selected_month); ?>)</p>
                            <h4 class="mb-0 text-primary">QAR <?php echo number_format($summary['monthly_revenue'], 2); ?></h4>
                            <small class="text-muted"><?php echo (int)$summary['monthly_jobs']; ?> bill(s) this month</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card mb-0 border-start border-3 border-success">
                        <div class="card-body">
                            <p class="text-muted text-uppercase fs-12 mb-1">Liquid Cash (<?php echo htmlspecialchars($selected_month); ?>)</p>
                            <h4 class="mb-0 text-success">QAR <?php echo number_format($summary['monthly_cash'] ?? 0, 2); ?></h4>
                            <small class="text-muted">Today: QAR <?php echo number_format($summary['today_cash'] ?? 0, 2); ?></small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card mb-0 border-start border-3 border-info">
                        <div class="card-body">
                            <p class="text-muted text-uppercase fs-12 mb-1">UPI / Bank Transfer (<?php echo htmlspecialchars($selected_month); ?>)</p>
                            <h4 class="mb-0 text-info">QAR <?php echo number_format($summary['monthly_upi_bank'] ?? 0, 2); ?></h4>
                            <small class="text-muted">Today: QAR <?php echo number_format($summary['today_upi_bank'] ?? 0, 2); ?></small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="card-title mb-0">Add New Bill</h5>
                    <small class="text-muted">
                        Qatar Date &amp; Time:
                        <strong id="qatarLiveClock" class="text-primary"><?php echo date('d M Y, h:i:s A'); ?></strong>
                    </small>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?php echo base_url('Operations/addSale'); ?>">
                        <?php if ($this->config->item('csrf_protection')): ?>
                            <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                        <?php endif; ?>
                        <div class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label">Product Name <span class="text-danger">*</span></label>
                                <select name="service_id" id="opServiceId" class="form-select" required>
                                    <option value="">-- Select Product --</option>
                                    <?php foreach ($services as $sv):
                                        $defaultPrice = (!empty($sv->discount_price) && (float)$sv->discount_price > 0)
                                            ? (float)$sv->discount_price
                                            : (float)$sv->price;
                                    ?>
                                        <option value="<?php echo (int)$sv->id; ?>" data-price="<?php echo number_format($defaultPrice, 2, '.', ''); ?>">
                                            <?php echo htmlspecialchars($sv->product_name); ?>
                                            <?php if (!empty($sv->category_name)): ?> (<?php echo htmlspecialchars($sv->category_name); ?>)<?php endif; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Price (QAR) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0.01" name="price" id="opPrice" class="form-control" required placeholder="0.00">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Payment Mode <span class="text-danger">*</span></label>
                                <select name="payment_method" id="opPaymentMethod" class="form-select" required>
                                    <option value="cash">Cash (Liquid Cash)</option>
                                    <option value="bank_transfer">UPI / Bank Transfer</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">Add Bill</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h5 class="card-title mb-0">Bills Log (<?php echo htmlspecialchars($selected_month); ?>)</h5></div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Bill #</th>
                                    <th>Date &amp; Time</th>
                                    <th>Product Name</th>
                                    <th>Price (QAR)</th>
                                    <th>Payment Mode</th>
                                    <th>Added By</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($sales)): foreach ($sales as $s):
                                    $isUpiBank = in_array(strtolower((string)($s->payment_method ?? 'cash')), ['bank_transfer', 'upi'], true);
                                ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($s->sale_number); ?></strong></td>
                                    <td><small class="text-muted"><?php echo date('d M Y, h:i:s A', strtotime($s->created_at ?: $s->sale_date)); ?></small></td>
                                    <td><strong><?php echo htmlspecialchars($s->service_name); ?></strong></td>
                                    <td><strong class="text-primary">QAR <?php echo number_format((float)$s->total_amount, 2); ?></strong></td>
                                    <td>
                                        <?php if ($isUpiBank): ?>
                                            <span class="badge bg-info-subtle text-info">UPI / Bank Transfer</span>
                                        <?php else: ?>
                                            <span class="badge bg-success-subtle text-success">Cash</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><small><?php echo htmlspecialchars($s->creator_name ?? 'Staff'); ?></small></td>
                                </tr>
                                <?php endforeach; else: ?>
                                <tr><td colspan="6" class="text-center text-muted py-4">No bills recorded for <?php echo htmlspecialchars($selected_month); ?>.</td></tr>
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
    const clockEl = document.getElementById('qatarLiveClock');
    if (clockEl) {
        const serverNowMs = <?php echo time() * 1000; ?>;
        const offsetMs = serverNowMs - Date.now();
        const fmt = new Intl.DateTimeFormat('en-GB', {
            timeZone: 'Asia/Qatar',
            day: '2-digit',
            month: 'short',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true
        });
        function updateQatarClock() {
            const qDate = new Date(Date.now() + offsetMs);
            clockEl.textContent = fmt.format(qDate);
        }
        updateQatarClock();
        setInterval(updateQatarClock, 1000);
    }

    const serviceEl = document.getElementById('opServiceId');
    if (serviceEl) {
        serviceEl.addEventListener('change', function() {
            const opt = this.options[this.selectedIndex];
            const p = opt ? opt.getAttribute('data-price') : '';
            const priceInput = document.getElementById('opPrice');
            if (p && parseFloat(p) > 0) {
                priceInput.value = p;
            } else if (!this.value) {
                priceInput.value = '';
            }
        });
    }
})();
</script>

<?php echo $this->load->view('includes/footer.php','',TRUE);?>
