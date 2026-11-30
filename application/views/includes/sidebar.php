<?php $roleId = (int)$this->session->userdata('role_id'); ?>
<div class="app-menu navbar-menu">
    <div class="navbar-brand-box">
        <a href="<?php echo base_url($roleId === 1 ? 'Admin' : 'Operations'); ?>" class="logo logo-dark">
            <span class="logo-sm">
                <img src="<?php echo base_url(); ?>assets/images/logo/10-logo-dark.png" alt="Printstore" height="35">
            </span>
            <span class="logo-lg">
                <img src="<?php echo base_url(); ?>assets/images/logo/10-logo-dark.png" alt="Printstore" width="150" height="85" style="margin-top: 20px">
            </span>
        </a>
        <a href="<?php echo base_url($roleId === 1 ? 'Admin' : 'Operations'); ?>" class="logo logo-light">
            <span class="logo-sm">
                <img src="<?php echo base_url(); ?>assets/images/logo/10-logo-dark.png" alt="Printstore" height="35">
            </span>
            <span class="logo-lg">
                <img src="<?php echo base_url(); ?>assets/images/logo/10-logo-dark.png" alt="Printstore" width="150" height="89" style="margin-top: 20px">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">
            <div id="two-column-menu"></div>
            <ul class="navbar-nav" id="navbar-nav">
                <?php if ($roleId === 1): ?>
                    <li class="nav-item">
                        <a class="nav-link menu-link" href="<?php echo base_url('Admin'); ?>">
                            <i class="las la-tachometer-alt"></i> <span>Admin Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('Operations/sales'); ?>">
                            <i class="las la-cash-register"></i> <span>Daily Sales &amp; Jobs</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('Admin/expenses'); ?>">
                            <i class="las la-wallet"></i> <span>Expenses &amp; Profit</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('Admin/staff'); ?>">
                            <i class="las la-users-cog"></i> <span>Staff &amp; Roles</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('Admin/orders'); ?>">
                            <i class="las la-shopping-bag"></i> <span>Online Orders &amp; Quotes</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('Admin/viewProducts'); ?>">
                            <i class="las la-box"></i> <span>Services / Products</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('Admin/category'); ?>">
                            <i class="bx bx-git-merge"></i> <span>Categories</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('Admin/bankSettings'); ?>">
                            <i class="las la-university"></i> <span>Bank Details</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('Admin/list_blog'); ?>">
                            <i class="ri-article-line"></i> <span>Blog</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('Admin/banner_list'); ?>">
                            <i class="ri-image-add-line"></i> <span>Banners</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('Admin/enquiry'); ?>">
                            <i class="las la-envelope-open-text"></i> <span>Enquiries</span>
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link menu-link" href="<?php echo base_url('Operations'); ?>">
                            <i class="las la-tachometer-alt"></i> <span>My Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('Operations/sales'); ?>">
                            <i class="las la-cash-register"></i> <span>My Sales &amp; Jobs</span>
                        </a>
                    </li>
                <?php endif; ?>
                <li class="nav-item mt-3">
                    <a class="nav-link" href="<?php echo base_url(); ?>" target="_blank">
                        <i class="ri-external-link-line"></i> <span>View Live Store</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <div class="sidebar-background"></div>
</div>
