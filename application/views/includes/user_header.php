<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($meta_title) ? htmlspecialchars($meta_title) : 'PRINTSTORE PHOTO & PRINTING STUDIO | Doha, Qatar'; ?></title>
    <meta name="description" content="<?php echo isset($meta_description) ? htmlspecialchars($meta_description) : 'Printstore Photo & Printing Studio in Doha, Qatar. Custom business cards, flyers, banners, photo printing, packaging & corporate gifts.'; ?>">
    <link rel="shortcut icon" href="<?php echo base_url('user_assets/images/logo/favicon.png'); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo base_url('user_assets/css/bootstrap.min.css'); ?>">
    <style>
        :root {
            --ps-brand: #FF6B00;
            --ps-brand-dark: #e05e00;
            --ps-dark: #111827;
        }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: #1f2937;
            background-color: #ffffff;
            overflow-x: hidden;
        }
        .ps-btn-brand {
            background-color: var(--ps-brand);
            border-color: var(--ps-brand);
            color: #ffffff !important;
            font-weight: 600;
            white-space: nowrap;
        }
        .ps-btn-brand:hover {
            background-color: var(--ps-brand-dark);
            border-color: var(--ps-brand-dark);
            color: #ffffff !important;
        }
        .ps-btn-whatsapp {
            background-color: #25D366;
            border-color: #25D366;
            color: #ffffff !important;
            font-weight: 600;
            white-space: nowrap;
        }
        .ps-btn-whatsapp:hover {
            background-color: #1ebe5d;
            border-color: #1ebe5d;
            color: #ffffff !important;
        }
        .ps-topbar {
            background: var(--ps-dark);
            color: #e5e7eb;
            font-size: 12.5px;
            padding: 7px 0;
        }
        .ps-topbar a {
            color: #f3f4f6;
            text-decoration: none;
            white-space: nowrap;
        }
        .ps-topbar a:hover { color: var(--ps-brand); }

        /* 2-Row Mega-Store Header */
        .ps-header-wrap {
            position: sticky;
            top: 0;
            z-index: 1020;
            background: #ffffff;
            box-shadow: 0 4px 16px rgba(17, 24, 39, 0.08);
        }
        .ps-main-row {
            background: #ffffff;
            padding: 12px 0;
        }
        .ps-main-row .navbar-brand img {
            height: 44px;
            width: auto;
            display: block;
        }
        .ps-wide-search {
            flex: 1 1 auto;
            max-width: 560px;
        }
        .ps-wide-search .form-control {
            height: 42px;
            font-size: 14px;
            padding: 0 16px;
            border: 1.5px solid #e5e7eb;
            border-right: 0;
            border-radius: 8px 0 0 8px;
            background: #f9fafb;
        }
        .ps-wide-search .form-control:focus {
            background: #ffffff;
            border-color: var(--ps-brand);
            box-shadow: none;
        }
        .ps-wide-search .btn {
            height: 42px;
            padding: 0 18px;
            border-radius: 0 8px 8px 0;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .ps-quote-btn {
            height: 42px;
            display: inline-flex;
            align-items: center;
            padding: 0 16px;
            font-weight: 600;
            font-size: 14px;
            border-radius: 8px;
            border: 1.5px solid var(--ps-brand);
            color: var(--ps-brand) !important;
            background: #ffffff;
            white-space: nowrap;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .ps-quote-btn:hover {
            background: var(--ps-brand);
            color: #ffffff !important;
        }
        .ps-cart-btn {
            height: 42px;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 0 16px;
            font-weight: 600;
            font-size: 14px;
            white-space: nowrap;
            border-radius: 8px;
        }
        .ps-cart-badge {
            background: var(--ps-brand);
            color: #ffffff;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 7px;
            line-height: 1.2;
        }

        /* Row 2: Slim Brand Sub-Bar */
        .ps-subbar {
            background: var(--ps-brand);
        }
        .ps-subbar .navbar {
            padding: 0;
        }
        .ps-subbar .navbar-nav {
            gap: 6px;
        }
        .ps-sub-link {
            color: #ffffff !important;
            font-weight: 600;
            font-size: 14px;
            padding: 10px 15px !important;
            white-space: nowrap;
            transition: background-color 0.15s ease;
        }
        .ps-sub-link:hover, .ps-sub-link:focus {
            background-color: rgba(0, 0, 0, 0.14);
            color: #ffffff !important;
        }
        .ps-subbar .dropdown-menu {
            border-radius: 8px;
            margin-top: 0;
        }

        .ps-hero {
            background: linear-gradient(135deg, #111827 0%, #1e293b 100%);
            color: #ffffff;
        }
        .ps-hero h1 {
            color: #ffffff !important;
            line-height: 1.18;
        }
        .ps-card-hover {
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .ps-card-hover:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 26px rgba(17, 24, 39, 0.1) !important;
        }
        .ps-whatsapp-float {
            position: fixed;
            bottom: 22px;
            right: 22px;
            z-index: 9999;
            background: #25D366;
            color: #ffffff !important;
            border-radius: 50px;
            padding: 12px 20px;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.22);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }
        .ps-whatsapp-float:hover { background: #1ebe5d; color: #ffffff !important; }
    </style>
</head>
<body>

<div class="ps-topbar">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex flex-wrap align-items-center gap-3">
            <a href="tel:+97431166554"><strong>Tel / WhatsApp:</strong> +974 3116 6554</a>
            <a href="mailto:printstoreqa@gmail.com"><strong>Email:</strong> printstoreqa@gmail.com</a>
            <span class="d-none d-lg-inline text-white-50">Al Aziziya Street, Doha, Qatar</span>
        </div>
        <div class="d-flex align-items-center gap-3">
            <a href="https://www.instagram.com/printstoreqatar/" target="_blank" rel="noopener">Instagram</a>
            <a href="https://www.facebook.com/printstoreqatar/" target="_blank" rel="noopener">Facebook</a>
            <a href="https://g.page/r/CU0Ajo95ZHdsEBM/review" target="_blank" rel="noopener">Google Reviews</a>
        </div>
    </div>
</div>

<header class="ps-header-wrap">
    <!-- Row 1: Logo + Wide Centered Search Bar + Get a Quote + Cart -->
    <div class="ps-main-row">
        <div class="container d-flex flex-wrap flex-lg-nowrap align-items-center justify-content-between gap-3">
            <a class="navbar-brand m-0 flex-shrink-0" href="<?php echo base_url(); ?>">
                <img src="<?php echo base_url('user_assets/images/logo/logo-new.png'); ?>" alt="PRINTSTORE PHOTO & PRINTING STUDIO">
            </a>

            <form class="input-group ps-wide-search order-3 order-lg-2" action="<?php echo base_url('search'); ?>" method="GET">
                <input class="form-control" type="search" name="search" placeholder="Search business cards, flyers, banners, mugs..." value="<?php echo htmlspecialchars($this->input->get('search', TRUE) ?? ''); ?>">
                <button class="btn ps-btn-brand" type="submit">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <span class="d-none d-sm-inline">Search</span>
                </button>
            </form>

            <div class="d-flex align-items-center gap-2 flex-shrink-0 order-2 order-lg-3">
                <a href="<?php echo base_url('quote'); ?>" class="ps-quote-btn">Get a Quote</a>
                <a href="<?php echo base_url('cart'); ?>" class="btn btn-outline-dark ps-cart-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                    Cart <span class="ps-cart-badge"><?php echo (int)($cart_count ?? 0); ?></span>
                </a>
                <button class="btn btn-outline-secondary d-lg-none px-2 py-2" type="button" data-bs-toggle="collapse" data-bs-target="#psSubNav" aria-label="Toggle Menu">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Row 2: Slim Brand Navigation Sub-Bar -->
    <div class="ps-subbar">
        <nav class="navbar navbar-expand-lg navbar-dark">
            <div class="container">
                <div class="collapse navbar-collapse justify-content-center" id="psSubNav">
                    <ul class="navbar-nav align-items-lg-center">
                        <li class="nav-item"><a class="nav-link ps-sub-link" href="<?php echo base_url(); ?>">Home</a></li>
                        <li class="nav-item"><a class="nav-link ps-sub-link" href="<?php echo base_url('shop'); ?>">Shop</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link ps-sub-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Categories</a>
                            <ul class="dropdown-menu shadow border-0">
                                <?php if (!empty($store_categories)): foreach ($store_categories as $cat): ?>
                                    <li><a class="dropdown-item py-2" href="<?php echo base_url('category/' . ($cat->seo_slug ?: $cat->id)); ?>"><?php echo htmlspecialchars($cat->category_name); ?></a></li>
                                <?php endforeach; endif; ?>
                            </ul>
                        </li>
                        <li class="nav-item"><a class="nav-link ps-sub-link" href="<?php echo base_url('blog'); ?>">Blog</a></li>
                        <li class="nav-item"><a class="nav-link ps-sub-link" href="<?php echo base_url('about-us'); ?>">About Us</a></li>
                        <li class="nav-item"><a class="nav-link ps-sub-link" href="<?php echo base_url('faq'); ?>">FAQ</a></li>
                        <li class="nav-item"><a class="nav-link ps-sub-link" href="<?php echo base_url('contact'); ?>">Contact</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>
</header>

<?php if ($this->session->flashdata('flashSuccess')): ?>
<div class="container mt-3">
    <div class="alert alert-success alert-dismissible fade show">
        <?php echo htmlspecialchars($this->session->flashdata('flashSuccess')); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php endif; ?>
<?php if ($this->session->flashdata('flashError')): ?>
<div class="container mt-3">
    <div class="alert alert-danger alert-dismissible fade show">
        <?php echo htmlspecialchars($this->session->flashdata('flashError')); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php endif; ?>
