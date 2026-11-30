<?php
$this->load->view('users/shop', [
    'meta_title'       => ($active_category->seo_title ?: $active_category->category_name) . ' | Printstore Qatar',
    'meta_description' => $active_category->seo_description ?? '',
    'page_heading'     => $active_category->category_name,
    'breadcrumb_label' => $active_category->category_name,
]);
