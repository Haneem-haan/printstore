<?php echo $this->load->view('includes/header.php','',TRUE);?>
<?php echo $this->load->view('includes/sidebar.php','',TRUE);?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">PRINTSTORE Dashboard</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Admin</a></li>
                                <li class="breadcrumb-item active">Dashboard</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-3 col-md-6">
                    <div class="card card-animate">
                        <div class="card-body">
                            <p class="text-uppercase fw-medium text-muted mb-2">Active Products</p>
                            <h3 class="mb-0"><?php echo (int)($total_products ?? 0); ?></h3>
                            <a href="<?php echo base_url('Admin/viewProducts'); ?>" class="text-decoration-underline fs-12 mt-2 d-inline-block">Manage Products</a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card card-animate">
                        <div class="card-body">
                            <p class="text-uppercase fw-medium text-muted mb-2">Categories</p>
                            <h3 class="mb-0"><?php echo (int)($total_categories ?? 0); ?></h3>
                            <a href="<?php echo base_url('Admin/category'); ?>" class="text-decoration-underline fs-12 mt-2 d-inline-block">Manage Categories</a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card card-animate">
                        <div class="card-body">
                            <p class="text-uppercase fw-medium text-muted mb-2">Orders &amp; Quotes</p>
                            <h3 class="mb-0"><?php echo (int)($total_orders ?? 0); ?> <small class="text-warning fs-14">(<?php echo (int)($pending_orders ?? 0); ?> pending)</small></h3>
                            <a href="<?php echo base_url('Admin/orders'); ?>" class="text-decoration-underline fs-12 mt-2 d-inline-block">View Orders</a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card card-animate">
                        <div class="card-body">
                            <p class="text-uppercase fw-medium text-muted mb-2">Enquiries</p>
                            <h3 class="mb-0"><?php echo (int)($total_enquiries ?? 0); ?></h3>
                            <a href="<?php echo base_url('Admin/enquiry'); ?>" class="text-decoration-underline fs-12 mt-2 d-inline-block">View Enquiries</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-7">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Recent Orders &amp; Quotes</h5>
                            <a href="<?php echo base_url('Admin/orders'); ?>" class="btn btn-sm btn-soft-primary">View All</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Order #</th>
                                            <th>Customer</th>
                                            <th>Type</th>
                                            <th>Total (QAR)</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($recent_orders)): foreach ($recent_orders as $ord): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($ord->order_number); ?></strong></td>
                                            <td><?php echo htmlspecialchars($ord->customer_name); ?><br><small class="text-muted"><?php echo htmlspecialchars($ord->customer_phone); ?></small></td>
                                            <td><span class="badge bg-info-subtle text-info"><?php echo strtoupper($ord->order_type); ?></span></td>
                                            <td>QAR <?php echo number_format((float)$ord->total_amount, 2); ?></td>
                                            <td><span class="badge bg-warning-subtle text-warning"><?php echo ucfirst($ord->status); ?></span></td>
                                        </tr>
                                        <?php endforeach; else: ?>
                                        <tr><td colspan="5" class="text-center text-muted py-3">No orders yet.</td></tr>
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
                            <h5 class="card-title mb-0">Recent Enquiries</h5>
                            <a href="<?php echo base_url('Admin/enquiry'); ?>" class="btn btn-sm btn-soft-primary">View All</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Subject</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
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
