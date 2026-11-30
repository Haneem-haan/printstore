<?php echo $this->load->view('includes/header.php','',TRUE);?>
<?php echo $this->load->view('includes/sidebar.php','',TRUE);?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Bank Account Details (Checkout)</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="<?php echo base_url('Admin'); ?>">Dashboard</a></li>
                                <li class="breadcrumb-item active">Bank Details</li>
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
            <?php if ($this->session->flashdata('flashError')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?php echo htmlspecialchars($this->session->flashdata('flashError')); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Manage Bank Transfer Information</h5>
                            <p class="text-muted mb-0 fs-13">These details are displayed dynamically on the customer Checkout &amp; Order Confirmation pages.</p>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="<?php echo base_url('Admin/saveBankSettings'); ?>">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Bank Name <span class="text-danger">*</span></label>
                                        <input type="text" name="bank_name" class="form-control" required value="<?php echo htmlspecialchars($bank['bank_name'] ?? ''); ?>" placeholder="e.g., Qatar National Bank (QNB)">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Account Holder Name <span class="text-danger">*</span></label>
                                        <input type="text" name="account_name" class="form-control" required value="<?php echo htmlspecialchars($bank['account_name'] ?? ''); ?>" placeholder="e.g., PRINTSTORE PHOTO & PRINTING STUDIO">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Account Number <span class="text-danger">*</span></label>
                                        <input type="text" name="account_number" class="form-control" required value="<?php echo htmlspecialchars($bank['account_number'] ?? ''); ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">IBAN</label>
                                        <input type="text" name="iban" class="form-control" value="<?php echo htmlspecialchars($bank['iban'] ?? ''); ?>" placeholder="e.g., QA00 QNBA 0000 ...">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">SWIFT / BIC Code</label>
                                        <input type="text" name="swift_code" class="form-control" value="<?php echo htmlspecialchars($bank['swift_code'] ?? ''); ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Branch</label>
                                        <input type="text" name="branch" class="form-control" value="<?php echo htmlspecialchars($bank['branch'] ?? ''); ?>">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Payment Instructions for Customer</label>
                                        <textarea name="bank_instructions" rows="3" class="form-control"><?php echo htmlspecialchars($bank['bank_instructions'] ?? ''); ?></textarea>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary">Save Bank Details</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php echo $this->load->view('includes/footer.php','',TRUE);?>
