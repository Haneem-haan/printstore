<?php
$this->load->view('users/shop', [
    'meta_title' => ($active_category->seo_title ?: $active_category->category_name) . ' | PRINTSTORE',
    'meta_description' => $active_category->seo_description ?? '',
]);
