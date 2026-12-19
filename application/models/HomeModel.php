<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class HomeModel extends CI_Model {

    private static $cachedCategories = null;

    /**
     * Fetch active categories with their active products using 2 queries total
     * (eliminates N+1 queries) and memoizes per request.
     */
    public function getAllCategory() {
        if (self::$cachedCategories !== null) {
            return self::$cachedCategories;
        }

        $categories = $this->db
            ->where('status', 1)
            ->order_by('sort_order', 'ASC')
            ->get('categories')
            ->result();

        $productsByCategory = [];
        if (!empty($categories)) {
            $allProducts = $this->db
                ->select('id, category_id, product_name, product_type, slug, main_image, price, discount_price, moq, pricing_type, pricing_unit')
                ->where('status', 1)
                ->order_by('product_name', 'ASC')
                ->get('products')
                ->result();

            foreach ($allProducts as $prod) {
                $productsByCategory[(int)$prod->category_id][] = $prod;
            }
        }

        foreach ($categories as &$category) {
            $category->products = $productsByCategory[(int)$category->id] ?? [];
        }

        self::$cachedCategories = $categories;
        return $categories;
    }

    public function getCategoryById($id) {
        return $this->db->where('id', (int)$id)->where('status', 1)->get('categories')->row();
    }

    public function getCategoryBySlug($slug) {
        return $this->db->where('seo_slug', $slug)->where('status', 1)->get('categories')->row();
    }

    public function getProductDetails($limit = null) {
        $this->db->select('p.*, c.category_name, c.seo_slug AS category_slug, c.category_image_colored AS category_image')
                 ->from('products p')
                 ->join('categories c', 'c.id = p.category_id', 'left')
                 ->where('p.status', 1)
                 ->order_by('p.id', 'DESC');
        if ($limit !== null) {
            $this->db->limit((int)$limit);
        }
        return $this->db->get()->result();
    }

    public function getCategoryProductDetails($category_id) {
        return $this->db->select('p.*, c.category_name, c.seo_slug AS category_slug, c.category_image_colored AS category_image')
                        ->from('products p')
                        ->join('categories c', 'c.id = p.category_id', 'left')
                        ->where('p.category_id', (int)$category_id)
                        ->where('p.status', 1)
                        ->order_by('p.id', 'DESC')
                        ->get()
                        ->result();
    }

    public function getProductById($id) {
        return $this->db->select('p.*, c.category_name, c.seo_slug AS category_slug, c.category_image_colored AS category_image')
                        ->from('products p')
                        ->join('categories c', 'c.id = p.category_id', 'left')
                        ->where('p.id', (int)$id)
                        ->where('p.status', 1)
                        ->get()
                        ->row();
    }

    public function getProductBySlug($slug) {
        return $this->db->select('p.*, c.category_name, c.seo_slug AS category_slug, c.category_image_colored AS category_image')
                        ->from('products p')
                        ->join('categories c', 'c.id = p.category_id', 'left')
                        ->group_start()
                        ->where('p.slug', $slug)
                        ->or_where('p.seo_slug', $slug)
                        ->group_end()
                        ->where('p.status', 1)
                        ->get()
                        ->row();
    }

    public function getProductGallery($product_id) {
        return $this->db->where('product_id', (int)$product_id)->get('product_gallery')->result();
    }

    public function getProductTierPrices($product_id) {
        return $this->db->where('product_id', (int)$product_id)
                        ->order_by('min_qty', 'ASC')
                        ->get('product_tier_prices')
                        ->result();
    }

    public function getsearch($keyword) {
        $keyword = trim((string)$keyword);
        $this->db->select('p.*, c.category_name, c.seo_slug AS category_slug, c.category_image_colored AS category_image')
                 ->from('products p')
                 ->join('categories c', 'c.id = p.category_id', 'left')
                 ->where('p.status', 1);
        if ($keyword !== '') {
            $this->db->group_start()
                     ->like('p.product_name', $keyword)
                     ->or_like('p.product_type', $keyword)
                     ->or_like('p.short_description', $keyword)
                     ->or_like('c.category_name', $keyword)
                     ->group_end();
        }
        return $this->db->order_by('p.id', 'DESC')->get()->result();
    }

    public function getBlogs() {
        return $this->db->where('status', 'Active')
                        ->where('is_deleted', 'N')
                        ->order_by('id', 'DESC')
                        ->get('tbl_blog')
                        ->result();
    }

    public function getBlogById($id) {
        return $this->db->where('id', (int)$id)
                        ->where('status', 'Active')
                        ->where('is_deleted', 'N')
                        ->get('tbl_blog')
                        ->row();
    }

    public function getBanners() {
        return $this->db->where('status', 'Active')
                        ->where('is_deleted', 'N')
                        ->order_by('id', 'DESC')
                        ->get('tbl_banner')
                        ->result();
    }

    public function addEnquiry($data) {
        $this->db->insert('tbl_enquiries', $data);
        return $this->db->insert_id();
    }
}
