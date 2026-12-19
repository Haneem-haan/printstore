<?php echo $this->load->view('includes/header.php','',TRUE);?>
<?php echo $this->load->view('includes/sidebar.php','',TRUE);?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row align-items-center mb-3">
                <div class="col-md-6">
                    <h4 class="mb-0">PRINTSTORE Business &amp; Operations Dashboard</h4>
                </div>
                <div class="col-md-6 text-md-end mt-2 mt-md-0">
                    <form method="GET" class="d-inline-flex gap-2 align-items-center">
                        <label class="form-label mb-0 small text-muted">Month:</label>
                        <input type="month" name="month" value="<?php echo htmlspecialchars($selected_month ?? date('Y-m')); ?>" class="form-control form-control-sm" onchange="this.form.submit()">
                        <a href="<?php echo base_url('Operations/sales'); ?>" class="btn btn-sm btn-primary text-nowrap">+ Log Daily Sale</a>
                    </form>
                </div>
            </div>

            <!-- Financial & Operations Summary (QAR) -->
            <div class="row g-3 mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="card card-animate mb-0">
                        <div class="card-body">
                            <p class="text-uppercase fw-medium text-muted mb-1 fs-12">Today's Sales</p>
                            <h3 class="mb-0">QAR <?php echo number_format($ops_summary['today_revenue'] ?? 0, 2); ?></h3>
                            <small class="text-muted"><?php echo (int)($ops_summary['today_jobs'] ?? 0); ?> job(s) today</small>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card card-animate mb-0">
                        <div class="card-body">
                            <p class="text-uppercase fw-medium text-muted mb-1 fs-12">Monthly Revenue</p>
                            <h3 class="mb-0 text-primary">QAR <?php echo number_format($ops_summary['monthly_revenue'] ?? 0, 2); ?></h3>
                            <small class="text-muted"><?php echo (int)($ops_summary['monthly_jobs'] ?? 0); ?> job(s) in <?php echo htmlspecialchars($selected_month ?? date('Y-m')); ?></small>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card card-animate mb-0">
                        <div class="card-body">
                            <p class="text-uppercase fw-medium text-muted mb-1 fs-12">Net Cost (Prod + Expenses)</p>
                            <h3 class="mb-0 text-warning">QAR <?php echo number_format($ops_summary['net_cost'] ?? 0, 2); ?></h3>
                            <a href="<?php echo base_url('Admin/expenses?month=' . urlencode($selected_month ?? date('Y-m'))); ?>" class="fs-12 text-decoration-underline">Manage Expenses</a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <?php $netProfit = $ops_summary['net_profit'] ?? 0; ?>
                    <div class="card card-animate mb-0">
                        <div class="card-body">
                            <p class="text-uppercase fw-medium text-muted mb-1 fs-12">Monthly Net Profit</p>
                            <h3 class="mb-0 text-<?php echo $netProfit >= 0 ? 'success' : 'danger'; ?>">QAR <?php echo number_format($netProfit, 2); ?></h3>
                            <small class="text-muted">Revenue &minus; Net Cost</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Mode Breakdown (Liquid Cash vs UPI / Bank Transfer) -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card mb-0 border-start border-3 border-primary">
                        <div class="card-body">
                            <p class="text-uppercase fw-medium text-muted mb-1 fs-12">Total Collection (<?php echo htmlspecialchars($selected_month ?? date('Y-m')); ?>)</p>
                            <h4 class="mb-0 text-primary">QAR <?php echo number_format($ops_summary['monthly_revenue'] ?? 0, 2); ?></h4>
                            <small class="text-muted">Today Total: QAR <?php echo number_format($ops_summary['today_revenue'] ?? 0, 2); ?></small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-0 border-start border-3 border-success">
                        <div class="card-body">
                            <p class="text-uppercase fw-medium text-muted mb-1 fs-12">Liquid Cash Received</p>
                            <h4 class="mb-0 text-success">QAR <?php echo number_format($ops_summary['monthly_cash'] ?? 0, 2); ?></h4>
                            <small class="text-muted">Today Liquid Cash: QAR <?php echo number_format($ops_summary['today_cash'] ?? 0, 2); ?></small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-0 border-start border-3 border-info">
                        <div class="card-body">
                            <p class="text-uppercase fw-medium text-muted mb-1 fs-12">UPI / Bank Transfer Received</p>
                            <h4 class="mb-0 text-info">QAR <?php echo number_format($ops_summary['monthly_upi_bank'] ?? 0, 2); ?></h4>
                            <small class="text-muted">Today UPI / Bank: QAR <?php echo number_format($ops_summary['today_upi_bank'] ?? 0, 2); ?></small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Staff Performance Breakdown (Admin Only) -->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Staff Performance &amp; Revenue Attribution (<?php echo htmlspecialchars($selected_month ?? date('Y-m')); ?>)</h5>
                    <a href="<?php echo base_url('Admin/staff'); ?>" class="btn btn-sm btn-soft-primary">Manage Staff</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Staff Member</th>
                                    <th>Role</th>
                                    <th>Jobs Logged</th>
                                    <th>Monthly Revenue (QAR)</th>
                                    <th>Production Cost (QAR)</th>
                                    <th>Gross Margin (QAR)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($staff_performance)): foreach ($staff_performance as $sp):
                                    $gm = (float)$sp->total_revenue - (float)$sp->total_cost;
                                ?>
                                <tr>
                                    <td class="fw-semibold"><?php echo htmlspecialchars($sp->name); ?> <small class="text-muted">(<?php echo htmlspecialchars($sp->user_name); ?>)</small></td>
                                    <td><?php echo Staff_Controller::roleLabel($sp->role_id); ?></td>
                                    <td><?php echo (int)$sp->total_jobs; ?></td>
                                    <td class="fw-bold text-primary">QAR <?php echo number_format((float)$sp->total_revenue, 2); ?></td>
                                    <td>QAR <?php echo number_format((float)$sp->total_cost, 2); ?></td>
                                    <td class="fw-semibold text-<?php echo $gm >= 0 ? 'success' : 'danger'; ?>">QAR <?php echo number_format($gm, 2); ?></td>
                                </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Storefront Stats -->
            <div class="row g-3">
                <div class="col-lg-7">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Recent Online Orders &amp; Quotes (<?php echo (int)($total_orders ?? 0); ?> total)</h5>
                            <a href="<?php echo base_url('Admin/orders'); ?>" class="btn btn-sm btn-soft-primary">View All</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead>
                                        <tr><th>Order #</th><th>Customer</th><th>Type</th><th>Total (QAR)</th><th>Status</th></tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($recent_orders)): foreach ($recent_orders as $ord): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($ord->order_number); ?></strong></td>
                                            <td><?php echo htmlspecialchars($ord->customer_name); ?></td>
                                            <td><span class="badge bg-info-subtle text-info"><?php echo strtoupper($ord->order_type); ?></span></td>
                                            <td>QAR <?php echo number_format((float)$ord->total_amount, 2); ?></td>
                                            <td><span class="badge bg-warning-subtle text-warning"><?php echo ucfirst($ord->status); ?></span></td>
                                        </tr>
                                        <?php endforeach; else: ?>
                                        <tr><td colspan="5" class="text-center text-muted py-3">No online orders yet.</td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Recent Enquiries (<?php echo (int)($total_enquiries ?? 0); ?>)</h5>
                            <a href="<?php echo base_url('Admin/enquiry'); ?>" class="btn btn-sm btn-soft-primary">View All</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead><tr><th>Name</th><th>Subject</th><th>Date</th></tr></thead>
                                    <tbody>
                                        <?php if (!empty($recent_enquiries)): foreach ($recent_enquiries as $enq): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($enq->name); ?></td>
                                            <td><?php echo htmlspecialchars($enq->subject); ?></td>
                                            <td><small><?php echo date('d M Y', strtotime($enq->created_at)); ?></small></td>
                                        </tr>
                                        <?php endforeach; else: ?>
                                        <tr><td colspan="3" class="text-center text-muted py-3">No enquiries yet.</td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php echo $this->load->view('includes/footer.php','',TRUE);?>
