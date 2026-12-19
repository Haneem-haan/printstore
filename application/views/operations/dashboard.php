<?php echo $this->load->view('includes/header.php','',TRUE);?>
<?php echo $this->load->view('includes/sidebar.php','',TRUE);?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row align-items-center mb-3">
                <div class="col-md-6">
                    <h4 class="mb-0">My Workspace — <?php echo htmlspecialchars($this->session->userdata('user_name')); ?> <span class="badge bg-info-subtle text-info fs-12"><?php echo htmlspecialchars($role_label); ?></span></h4>
                </div>
                <div class="col-md-6 text-md-end mt-2 mt-md-0">
                    <form method="GET" class="d-inline-flex gap-2 align-items-center">
                        <input type="month" name="month" value="<?php echo htmlspecialchars($selected_month); ?>" class="form-control form-control-sm" onchange="this.form.submit()">
                        <a href="<?php echo base_url('Operations/sales'); ?>" class="btn btn-sm btn-primary text-nowrap">+ Log New Sale</a>
                    </form>
                </div>
            </div>

            <?php if ($this->session->flashdata('flashError')): ?>
                <div class="alert alert-danger alert-dismissible fade show"><?php echo htmlspecialchars($this->session->flashdata('flashError')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>

            <div class="row g-3 mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="card card-animate mb-0">
                        <div class="card-body">
                            <p class="text-uppercase fw-medium text-muted mb-2 fs-12">My Today's Sales</p>
                            <h3 class="mb-0">QAR <?php echo number_format($summary['today_revenue'], 2); ?></h3>
                            <small class="text-muted"><?php echo (int)$summary['today_jobs']; ?> job(s) today</small>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card card-animate mb-0">
                        <div class="card-body">
                            <p class="text-uppercase fw-medium text-muted mb-2 fs-12">My Monthly Revenue</p>
                            <h3 class="mb-0 text-primary">QAR <?php echo number_format($summary['monthly_revenue'], 2); ?></h3>
                            <small class="text-muted">Month: <?php echo htmlspecialchars($selected_month); ?> (<?php echo (int)$summary['monthly_jobs']; ?> bill(s))</small>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card card-animate mb-0 border-start border-3 border-success">
                        <div class="card-body">
                            <p class="text-uppercase fw-medium text-muted mb-2 fs-12">Liquid Cash Received</p>
                            <h3 class="mb-0 text-success">QAR <?php echo number_format($summary['monthly_cash'] ?? 0, 2); ?></h3>
                            <small class="text-muted">Today: QAR <?php echo number_format($summary['today_cash'] ?? 0, 2); ?></small>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card card-animate mb-0 border-start border-3 border-info">
                        <div class="card-body">
                            <p class="text-uppercase fw-medium text-muted mb-2 fs-12">UPI / Bank Transfer</p>
                            <h3 class="mb-0 text-info">QAR <?php echo number_format($summary['monthly_upi_bank'] ?? 0, 2); ?></h3>
                            <small class="text-muted">Today: QAR <?php echo number_format($summary['today_upi_bank'] ?? 0, 2); ?></small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">My Recent Sales &amp; Assigned Projects</h5>
                    <a href="<?php echo base_url('Operations/sales'); ?>" class="btn btn-sm btn-soft-primary">Open Full Sales Log</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Sale #</th>
                                    <th>Date</th>
                                    <th>Client</th>
                                    <th>Service</th>
                                    <th>Qty</th>
                                    <th>Total (QAR)</th>
                                    <th>Payment Mode</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($sales)): foreach ($sales as $s):
                                    $isUpiBank = in_array(strtolower((string)($s->payment_method ?? 'cash')), ['bank_transfer', 'upi'], true);
                                ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($s->sale_number); ?></strong></td>
                                    <td><?php echo date('d M Y', strtotime($s->sale_date)); ?></td>
                                    <td><?php echo htmlspecialchars($s->customer_name); ?></td>
                                    <td><?php echo htmlspecialchars($s->service_name); ?></td>
                                    <td><?php echo (int)$s->quantity; ?></td>
                                    <td class="fw-semibold">QAR <?php echo number_format((float)$s->total_amount, 2); ?></td>
                                    <td>
                                        <?php if ($isUpiBank): ?>
                                            <span class="badge bg-info-subtle text-info">UPI / Bank Transfer</span>
                                        <?php else: ?>
                                            <span class="badge bg-success-subtle text-success">Cash</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><span class="badge bg-warning-subtle text-warning"><?php echo ucfirst($s->job_status); ?></span></td>
                                </tr>
                                <?php endforeach; else: ?>
                                <tr><td colspan="8" class="text-center text-muted py-4">No sales or assigned jobs yet for this month.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php echo $this->load->view('includes/footer.php','',TRUE);?>
