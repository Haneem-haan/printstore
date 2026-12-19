<?php echo $this->load->view('includes/header.php','',TRUE);?>
<?php echo $this->load->view('includes/sidebar.php','',TRUE);?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Orders &amp; Custom Quotes</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="<?php echo base_url('Admin'); ?>">Dashboard</a></li>
                                <li class="breadcrumb-item active">Orders &amp; Quotes</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <?php if ($this->session->flashdata('flashSuccess')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?php echo htmlspecialchars($this->session->flashdata('flashSuccess')); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Order #</th>
                                    <th>Type</th>
                                    <th>Payment Method</th>
                                    <th>Customer</th>
                                    <th>Items &amp; Options</th>
                                    <th>Total (QAR)</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($orders)): foreach ($orders as $ord): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($ord->order_number); ?></strong></td>
                                    <td><span class="badge bg-<?php echo $ord->order_type === 'quote' ? 'info' : 'primary'; ?>"><?php echo strtoupper($ord->order_type); ?></span></td>
                                    <td>
                                        <?php
                                        $pm = strtolower((string)($ord->payment_method ?? 'bank_transfer'));
                                        $pmBadge = ['card' => 'primary', 'cash' => 'success', 'bank_transfer' => 'warning text-dark'][$pm] ?? 'secondary';
                                        $pmText = ['card' => 'CARD', 'cash' => 'CASH', 'bank_transfer' => 'BANK TRANSFER'][$pm] ?? strtoupper(str_replace('_', ' ', $pm));
                                        ?>
                                        <span class="badge bg-<?php echo $pmBadge; ?>"><?php echo htmlspecialchars($pmText); ?></span>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($ord->customer_name); ?></strong><br>
                                        <small>Tel: <?php echo htmlspecialchars($ord->customer_phone); ?></small><br>
                                        <?php if (!empty($ord->customer_email)): ?><small><?php echo htmlspecialchars($ord->customer_email); ?></small><br><?php endif; ?>
                                        <?php if (!empty($ord->delivery_address)): ?><small class="text-muted"><?php echo htmlspecialchars($ord->delivery_address); ?></small><?php endif; ?>
                                    </td>
                                    <td>
                                        <?php foreach ($ord->items as $item): ?>
                                            <div class="mb-1 pb-1 border-bottom">
                                                <strong><?php echo htmlspecialchars($item->product_name); ?></strong> &times; <?php echo (int)$item->quantity; ?>
                                                (QAR <?php echo number_format((float)$item->line_total, 2); ?>)
                                                <?php if (!empty($item->product_type)): ?>
                                                    <span class="badge bg-light text-dark border ms-1"><?php echo htmlspecialchars($item->product_type); ?></span>
                                                <?php endif; ?>
                                                <?php if (!empty($item->options_summary)): ?>
                                                    <br><small class="text-muted"><?php echo htmlspecialchars($item->options_summary); ?></small>
                                                <?php endif; ?>
                                                <?php if (!empty($item->artwork_file)): ?>
                                                    <br><a href="<?php echo base_url('uploads/artwork/' . $item->artwork_file); ?>" target="_blank" class="badge bg-success text-white">Download Artwork</a>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                        <?php if (!empty($ord->notes)): ?>
                                            <small class="text-muted">Note: <?php echo htmlspecialchars($ord->notes); ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><strong>QAR <?php echo number_format((float)$ord->total_amount, 2); ?></strong></td>
                                    <td>
                                        <form method="POST" action="<?php echo base_url('Admin/updateOrderStatus'); ?>" class="d-flex gap-1">
                                            <input type="hidden" name="order_id" value="<?php echo (int)$ord->id; ?>">
                                            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                                <?php foreach (['pending','confirmed','in_production','completed','cancelled'] as $st): ?>
                                                    <option value="<?php echo $st; ?>" <?php echo $ord->status === $st ? 'selected' : ''; ?>><?php echo ucfirst(str_replace('_',' ',$st)); ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </form>
                                    </td>
                                    <td><small><?php echo date('d M Y H:i', strtotime($ord->created_at)); ?></small></td>
                                </tr>
                                <?php endforeach; else: ?>
                                <tr><td colspan="8" class="text-center text-muted py-4">No orders or quotes yet.</td></tr>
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
