<?php $this->load->view('includes/user_header', [
    'meta_title' => ($page_title ?? 'Shop') . ' | Printstore Qatar',
    'page_heading' => $page_title ?? 'Shop All Products',
    'breadcrumb_label' => $page_title ?? 'Shop',
]); ?>

<section class="py-120">
    <div class="container">
        <div class="row gy-5">
            <div class="col-lg-3">
                <div class="bg-white border border-neutral-100 tw-rounded-xl tw-p-6">
                    <h4 class="tw-text-xl fw-semibold tw-mb-4">Categories</h4>
                    <ul class="d-flex flex-column tw-gap-3">
                        <li>
                            <a href="<?= base_url('shop'); ?>" class="d-flex justify-content-between align-items-center tw-py-2 tw-px-3 tw-rounded-lg <?= empty($active_category) ? 'bg-main-600 text-white' : 'text-heading hover-bg-neutral-100'; ?>">
                                <span>All Products</span>
                            </a>
                        </li>
                        <?php if (!empty($store_categories)): foreach ($store_categories as $cat): ?>
                        <li>
                            <a href="<?= base_url('category/' . ($cat->seo_slug ?: $cat->id)); ?>"
                               class="d-flex justify-content-between align-items-center tw-py-2 tw-px-3 tw-rounded-lg <?= (!empty($active_category) && $active_category->id == $cat->id) ? 'bg-main-600 text-white' : 'text-heading hover-bg-neutral-100'; ?>">
                                <span><?= htmlspecialchars($cat->category_name); ?></span>
                                <span class="tw-text-xs">(<?= count($cat->products ?? []); ?>)</span>
                            </a>
                        </li>
                        <?php endforeach; endif; ?>
                    </ul>
                    <div class="tw-mt-6 pt-4 border-top border-neutral-100">
                        <a href="<?= base_url('quote'); ?>" class="btn bg-main-600 hover-bg-animation hover-bg-animation-white hover-text-heading w-100 justify-content-center">
                            <span class="btn-text">Get Custom Quote</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-9">
                <div class="row gy-4">
                    <?php if (!empty($product_details)): foreach ($product_details as $p): ?>
                        <?php $this->load->view('includes/product_card', ['p' => $p]); ?>
                    <?php endforeach; else: ?>
                        <div class="col-12">
                            <div class="bg-neutral-100 tw-p-8 tw-rounded-xl text-center">
                                <h4 class="tw-mb-3">No products found in this category</h4>
                                <a href="<?= base_url('quote'); ?>" class="btn bg-main-600"><span class="btn-text">Request Custom Quote</span></a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $this->load->view('includes/user_footer'); ?>
