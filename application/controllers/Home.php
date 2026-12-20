<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct() {
        parent::__construct();
        date_default_timezone_set('Asia/Qatar');
        $this->db->query("SET time_zone = '+03:00'");
        $this->load->helper(array('url', 'form'));
        $this->load->library(array('session', 'upload', 'email'));
        $this->load->model('HomeModel');
        $this->load->model('SettingsModel');
        $this->load->model('OrderModel');
        $this->_sendSecurityHeaders();
    }

    private function _sendSecurityHeaders() {
        $this->output->set_header('X-Frame-Options: SAMEORIGIN');
        $this->output->set_header('X-Content-Type-Options: nosniff');
        $this->output->set_header('Referrer-Policy: strict-origin-when-cross-origin');
        $this->output->set_header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
    }

    private function _checkRateLimit($bucket, $maxAttempts = 10, $windowSeconds = 300) {
        // Keyed by client IP in the database, so clearing cookies does not reset it.
        $this->load->model('RateLimitModel');
        return $this->RateLimitModel->attempt('form_' . $bucket, $this->RateLimitModel->clientIp(), $maxAttempts, $windowSeconds);
    }

    private function _commonData() {
        $cart = $this->session->userdata('cart') ?: [];
        return [
            'store_categories' => $this->HomeModel->getAllCategory(),
            'cart_count'       => count($cart),
            'whatsapp_number'  => '97431166554',
            'store_phone'      => '+974 3116 6554',
            'store_email'      => 'printstoreqa@gmail.com',
        ];
    }

    public function index() {
        $data = $this->_commonData();
        $data['banner_images']   = $this->HomeModel->getBanners();
        $data['product_details'] = $this->HomeModel->getProductDetails(12);
        $data['blog_details']    = $this->HomeModel->getBlogs();
        $this->load->view('users/index', $data);
    }

    public function shop() {
        $data = $this->_commonData();
        $data['product_details'] = $this->HomeModel->getProductDetails();
        $data['active_category'] = null;
        $data['page_title']      = 'All Printing & Photo Products';
        $this->load->view('users/shop', $data);
    }

    public function Category($slugOrId) {
        $data = $this->_commonData();
        $category = is_numeric($slugOrId)
            ? $this->HomeModel->getCategoryById($slugOrId)
            : $this->HomeModel->getCategoryBySlug($slugOrId);

        if (!$category) {
            show_404();
            return;
        }

        $data['active_category'] = $category;
        $data['product_details'] = $this->HomeModel->getCategoryProductDetails($category->id);
        $data['page_title']      = $category->category_name;
        $this->load->view('users/category_products', $data);
    }

    public function view_product($slugOrId) {
        $data = $this->_commonData();
        $product = is_numeric($slugOrId)
            ? $this->HomeModel->getProductById($slugOrId)
            : $this->HomeModel->getProductBySlug($slugOrId);

        if (!$product) {
            show_404();
            return;
        }

        $data['product']          = $product;
        $data['gallery']          = $this->HomeModel->getProductGallery($product->id);
        $data['tiers']            = $this->HomeModel->getProductTierPrices($product->id);
        $data['related_products'] = $this->HomeModel->getCategoryProductDetails($product->category_id);
        $this->load->view('users/view_product', $data);
    }

    public function search() {
        $keyword = trim((string)$this->input->get('search', TRUE));
        $data = $this->_commonData();
        $data['search_keyword']  = $keyword;
        $data['product_details'] = $this->HomeModel->getsearch($keyword);
        $this->load->view('users/search_product', $data);
    }

    public function blog() {
        $data = $this->_commonData();
        $data['blog_details'] = $this->HomeModel->getBlogs();
        $this->load->view('users/blog', $data);
    }

    public function blog_details($id) {
        $data = $this->_commonData();
        $blog = $this->HomeModel->getBlogById($id);
        if (!$blog) {
            show_404();
            return;
        }
        $data['blog']         = $blog;
        $data['recent_blogs'] = $this->HomeModel->getBlogs();
        $this->load->view('users/blog_details', $data);
    }

    public function about_us() {
        $data = $this->_commonData();
        $this->load->view('users/about-us', $data);
    }

    public function contact_us() {
        $data = $this->_commonData();
        $data['product_name'] = $this->input->get('product_name', TRUE);
        $this->load->view('users/contact', $data);
    }

    public function faq() {
        $data = $this->_commonData();
        $this->load->view('users/faq', $data);
    }

    public function quote() {
        $data = $this->_commonData();
        $data['products']         = $this->HomeModel->getProductDetails();
        $data['selected_product'] = $this->input->get('product', TRUE);
        $this->load->view('users/quote', $data);
    }

    public function postEnquiry() {
        if (!$this->_checkRateLimit('enquiry', 8, 300)) {
            $this->session->set_flashdata('flashError', 'Too many requests. Please wait a few minutes or message us on WhatsApp.');
            redirect($_SERVER['HTTP_REFERER'] ?? base_url('contact'));
            return;
        }

        $name    = trim((string)($this->input->post('your-name', TRUE) ?: $this->input->post('name', TRUE)));
        $email   = trim((string)($this->input->post('your-email', TRUE) ?: $this->input->post('email', TRUE)));
        $subject = trim((string)($this->input->post('your-subject', TRUE) ?: $this->input->post('subject', TRUE)));
        $message = trim((string)($this->input->post('your-message', TRUE) ?: $this->input->post('message', TRUE)));

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '') {
            $this->session->set_flashdata('flashError', 'Please enter a valid name, email address, and message.');
            redirect($_SERVER['HTTP_REFERER'] ?? base_url('contact'));
            return;
        }

        $this->HomeModel->addEnquiry([
            'name'       => mb_substr($name, 0, 100),
            'email'      => mb_substr($email, 0, 100),
            'subject'    => mb_substr($subject !== '' ? $subject : 'Website Enquiry', 0, 150),
            'message'    => mb_substr($message, 0, 1500),
            'status'     => 'New',
            'is_deleted' => 'N',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $this->_sendGmailNotification(
            'New Enquiry: ' . ($subject ?: 'Website Contact'),
            "<p><strong>Name:</strong> " . htmlspecialchars($name) . "</p>"
            . "<p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>"
            . "<p><strong>Subject:</strong> " . htmlspecialchars($subject) . "</p>"
            . "<p><strong>Message:</strong><br>" . nl2br(htmlspecialchars($message)) . "</p>"
        );

        $this->session->set_flashdata('flashSuccess', 'Thank you! Your enquiry has been received. We will contact you soon.');
        redirect($_SERVER['HTTP_REFERER'] ?? base_url('contact'));
    }

    public function submitQuote() {
        if (!$this->_checkRateLimit('quote', 8, 300)) {
            $this->session->set_flashdata('flashError', 'Too many quote requests. Please wait a few minutes or chat on WhatsApp.');
            redirect(base_url('quote'));
            return;
        }

        $name    = trim((string)$this->input->post('customer_name', TRUE));
        $phone   = trim((string)$this->input->post('customer_phone', TRUE));
        $email   = trim((string)$this->input->post('customer_email', TRUE));
        $prod    = trim((string)$this->input->post('product_name', TRUE));
        $qty     = max(1, (int)$this->input->post('quantity'));
        $options = trim((string)$this->input->post('options_summary', TRUE));
        $notes   = trim((string)$this->input->post('notes', TRUE));

        if ($name === '' || $phone === '' || $prod === '') {
            $this->session->set_flashdata('flashError', 'Please provide your name, phone/WhatsApp number, and product.');
            redirect(base_url('quote'));
            return;
        }

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->session->set_flashdata('flashError', 'Please provide a valid email address.');
            redirect(base_url('quote'));
            return;
        }

        $artworkFile = $this->_uploadArtwork('artwork');
        $orderNumber = 'QT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(8)));

        $orderId = $this->OrderModel->createOrder([
            'order_number'     => $orderNumber,
            'customer_name'    => mb_substr($name, 0, 150),
            'customer_phone'   => mb_substr($phone, 0, 50),
            'customer_email'   => mb_substr($email, 0, 150),
            'delivery_address' => '',
            'notes'            => $notes,
            'order_type'       => 'quote',
            'payment_method'   => 'quote',
            'total_amount'     => 0,
            'status'           => 'pending',
        ], [[
            'product_id'      => 0,
            'product_name'    => mb_substr($prod, 0, 255),
            'product_type'    => 'Custom Quote',
            'quantity'        => $qty,
            'unit_price'      => 0,
            'line_total'      => 0,
            'options_summary' => $options,
            'artwork_file'    => $artworkFile,
        ]]);

        if ($orderId) {
            $this->_rememberOwnOrder($orderNumber);
            $this->session->set_flashdata('flashSuccess', "Quote request #{$orderNumber} submitted! You can also send it directly on WhatsApp below.");
            redirect(base_url('order-success/' . $orderNumber));
        } else {
            $this->session->set_flashdata('flashError', 'Could not submit quote. Please try again or contact us on WhatsApp.');
            redirect(base_url('quote'));
        }
    }

    /**
     * Authoritative pricing engine handling fixed, tiered, per-piece, and per-sqm products.
     */
    private function _resolveProductPricing($product, $requestedQty, $widthM = 0.0, $heightM = 0.0) {
        $moq = max(1, (int)($product->moq ?: 1));
        $qty = max($moq, (int)$requestedQty);
        $pricingUnit = (($product->pricing_unit ?? 'piece') === 'sqm') ? 'sqm' : 'piece';

        $basePrice = (!empty($product->discount_price) && (float)$product->discount_price > 0 && ((float)$product->price <= 0 || (float)$product->discount_price < (float)$product->price))
            ? (float)$product->discount_price
            : (float)$product->price;

        $unitPrice = max(0.0, $basePrice);

        if (($product->pricing_type ?? 'fixed') === 'tiered') {
            $tiers = $this->HomeModel->getProductTierPrices($product->id);
            usort($tiers, function($a, $b) {
                return (int)$b->min_qty <=> (int)$a->min_qty;
            });
            foreach ($tiers as $t) {
                $min = (int)$t->min_qty;
                $max = (int)$t->max_qty;
                if ($qty >= $min && ($max === 0 || $qty <= $max)) {
                    $unitPrice = max(0.0, (float)$t->price);
                    break;
                }
            }
        }

        $areaFactor = 1.0;
        if ($pricingUnit === 'sqm') {
            $w = max(0.1, (float)$widthM);
            $h = max(0.1, (float)$heightM);
            if ((float)$widthM > 0 && (float)$heightM > 0) {
                $areaFactor = round($w * $h, 4);
            }
        }

        $effectiveUnitPrice = round($unitPrice * $areaFactor, 2);

        return [
            'qty'          => $qty,
            'moq'          => $moq,
            'pricing_unit' => $pricingUnit,
            'area_factor'  => $areaFactor,
            'unit_price'   => $effectiveUnitPrice,
            'is_purchasable' => $effectiveUnitPrice > 0,
        ];
    }

    /**
     * Re-validates every cart item against live database products & prices.
     * Drops inactive/deleted items cleanly and returns true if any item was removed.
     */
    private function _syncAndValidateCart(&$cart) {
        $removed = [];
        foreach ($cart as $rowId => $item) {
            $product = $this->HomeModel->getProductById((int)($item['product_id'] ?? 0));
            if (!$product) {
                $removed[] = $item['product_name'] ?? 'Item';
                unset($cart[$rowId]);
                continue;
            }
            $widthM  = (float)($item['width_m'] ?? 0);
            $heightM = (float)($item['height_m'] ?? 0);
            $pricing = $this->_resolveProductPricing($product, (int)$item['qty'], $widthM, $heightM);
            if (!$pricing['is_purchasable']) {
                $removed[] = $product->product_name;
                unset($cart[$rowId]);
                continue;
            }
            $cart[$rowId]['qty']            = $pricing['qty'];
            $cart[$rowId]['moq']            = $pricing['moq'];
            $cart[$rowId]['unit_price']     = $pricing['unit_price'];
            $cart[$rowId]['pricing_unit']   = $pricing['pricing_unit'];
            $cart[$rowId]['product_type']   = trim((string)($product->product_type ?? '')) ?: 'Standard Print';
            $cart[$rowId]['category_image'] = $product->category_image ?? '';
        }
        if (!empty($removed)) {
            $this->session->set_flashdata('flashError', 'Removed unavailable/quote-only item(s) from cart: ' . implode(', ', $removed));
        }
        $this->session->set_userdata('cart', $cart);
        return empty($removed);
    }

    private function _buildCartSummary($cart) {
        $grandTotal = 0.0;
        $waLines = [];
        foreach ($cart as $item) {
            $sub = (float)$item['unit_price'] * (int)$item['qty'];
            $grandTotal += $sub;
            $waLines[] = "- {$item['product_name']} x {$item['qty']} (QAR " . number_format($sub, 2) . ")"
                . (!empty($item['options']) ? " [{$item['options']}]" : "");
        }
        $waText = "Hello PRINTSTORE! I would like to order:\n"
            . implode("\n", $waLines)
            . "\nTotal: QAR " . number_format($grandTotal, 2);
        return [
            'grand_total'  => $grandTotal,
            'cart_count'   => count($cart),
            'whatsapp_url' => 'https://wa.me/97431166554?text=' . rawurlencode($waText),
        ];
    }

    public function cart() {
        $data = $this->_commonData();
        $cart = $this->session->userdata('cart') ?: [];
        $this->_syncAndValidateCart($cart);
        $data['cart']       = $cart;
        $data['cart_count'] = count($cart);
        $data['summary']    = $this->_buildCartSummary($cart);
        $this->load->view('users/cart', $data);
    }

    public function addToCart() {
        $productId = (int)$this->input->post('product_id');
        $qty       = max(1, (int)$this->input->post('quantity'));
        $widthM    = max(0.0, (float)$this->input->post('width_m'));
        $heightM   = max(0.0, (float)$this->input->post('height_m'));
        $size      = trim((string)$this->input->post('size', TRUE));
        $paper     = trim((string)$this->input->post('paper_type', TRUE));
        $color     = trim((string)$this->input->post('color', TRUE));
        $material  = trim((string)$this->input->post('material', TRUE));

        $product = $this->HomeModel->getProductById($productId);
        if (!$product) {
            $this->session->set_flashdata('flashError', 'Product not found.');
            redirect(base_url('shop'));
            return;
        }

        $pricing = $this->_resolveProductPricing($product, $qty, $widthM, $heightM);
        if (!$pricing['is_purchasable']) {
            $this->session->set_flashdata('flashError', 'This product requires a custom quote. Please submit a quote request below.');
            redirect(base_url('quote?product=' . urlencode($product->product_name)));
            return;
        }

        $dimLabel = ($pricing['pricing_unit'] === 'sqm' && $widthM > 0 && $heightM > 0)
            ? ("Dimensions: " . number_format($widthM, 2) . "m x " . number_format($heightM, 2) . "m")
            : null;

        $opts = array_filter([
            $dimLabel,
            $size     ? "Size: $size" : null,
            $paper    ? "Paper: $paper" : null,
            $color    ? "Color: $color" : null,
            $material ? "Material: $material" : null,
        ]);
        $optionsStr = implode(' | ', $opts);

        $artworkMeta = $this->_uploadArtworkMeta('artwork');
        $artworkFile = $artworkMeta ? $artworkMeta['file_name'] : null;
        $artworkName = $artworkMeta ? $artworkMeta['orig_name'] : null;

        $cart = $this->session->userdata('cart') ?: [];

        $matchedRowId = null;
        foreach ($cart as $rId => $existing) {
            if ((int)$existing['product_id'] === (int)$product->id && ($existing['options'] ?? '') === $optionsStr) {
                if (empty($existing['artwork_file']) || empty($artworkFile)) {
                    $matchedRowId = $rId;
                    break;
                }
            }
        }

        if ($matchedRowId !== null) {
            $newQty  = (int)$cart[$matchedRowId]['qty'] + $qty;
            $pricing = $this->_resolveProductPricing($product, $newQty, $widthM, $heightM);
            $cart[$matchedRowId]['qty']            = $pricing['qty'];
            $cart[$matchedRowId]['moq']            = $pricing['moq'];
            $cart[$matchedRowId]['unit_price']     = $pricing['unit_price'];
            $cart[$matchedRowId]['pricing_unit']   = $pricing['pricing_unit'];
            $cart[$matchedRowId]['product_type']   = trim((string)($product->product_type ?? '')) ?: 'Standard Print';
            $cart[$matchedRowId]['category_image'] = $product->category_image ?? '';
            if ($artworkFile) {
                $cart[$matchedRowId]['artwork_file'] = $artworkFile;
                $cart[$matchedRowId]['artwork_name'] = $artworkName;
            }
        } else {
            $rowId = 'item_' . bin2hex(random_bytes(5));
            $cart[$rowId] = [
                'row_id'         => $rowId,
                'product_id'     => $product->id,
                'product_name'   => $product->product_name,
                'product_type'   => trim((string)($product->product_type ?? '')) ?: 'Standard Print',
                'pricing_unit'   => $pricing['pricing_unit'],
                'width_m'        => $widthM,
                'height_m'       => $heightM,
                'slug'           => $product->slug,
                'image'          => $product->main_image,
                'category_image' => $product->category_image ?? '',
                'moq'            => $pricing['moq'],
                'qty'            => $pricing['qty'],
                'unit_price'     => $pricing['unit_price'],
                'options'        => $optionsStr,
                'artwork_file'   => $artworkFile,
                'artwork_name'   => $artworkName,
            ];
        }

        $this->session->set_userdata('cart', $cart);
        $this->session->set_flashdata('flashSuccess', htmlspecialchars($product->product_name) . ' added to your cart.');
        redirect(base_url('cart'));
    }

    public function updateCartAjax() {
        $rowId  = trim((string)$this->input->post('row_id', TRUE));
        $reqQty = (int)$this->input->post('qty');
        $cart   = $this->session->userdata('cart') ?: [];

        if (!isset($cart[$rowId])) {
            $this->output->set_content_type('application/json')
                         ->set_output(json_encode(['status' => false, 'message' => 'Item not found in cart.']));
            return;
        }

        $item    = $cart[$rowId];
        $product = $this->HomeModel->getProductById((int)$item['product_id']);
        if (!$product) {
            unset($cart[$rowId]);
            $this->session->set_userdata('cart', $cart);
            $this->output->set_content_type('application/json')
                         ->set_output(json_encode(['status' => false, 'removed' => true, 'message' => 'Product is no longer available.']));
            return;
        }

        $pricing = $this->_resolveProductPricing(
            $product,
            $reqQty,
            (float)($item['width_m'] ?? 0),
            (float)($item['height_m'] ?? 0)
        );
        $cart[$rowId]['qty']        = $pricing['qty'];
        $cart[$rowId]['moq']        = $pricing['moq'];
        $cart[$rowId]['unit_price'] = $pricing['unit_price'];

        $this->session->set_userdata('cart', $cart);
        $summary   = $this->_buildCartSummary($cart);
        $updated   = $cart[$rowId];
        $lineTotal = (float)$updated['unit_price'] * (int)$updated['qty'];

        $this->output->set_content_type('application/json')->set_output(json_encode([
            'status'       => true,
            'row_id'       => $rowId,
            'qty'          => (int)$updated['qty'],
            'moq'          => (int)($updated['moq'] ?? 1),
            'unit_price'   => number_format((float)$updated['unit_price'], 2, '.', ''),
            'line_total'   => number_format($lineTotal, 2, '.', ''),
            'grand_total'  => number_format($summary['grand_total'], 2, '.', ''),
            'cart_count'   => $summary['cart_count'],
            'whatsapp_url' => $summary['whatsapp_url'],
            'clamped_moq'  => $reqQty < (int)($updated['moq'] ?? 1),
        ]));
    }

    public function updateCart() {
        $quantities = $this->input->post('qty') ?: [];
        $cart = $this->session->userdata('cart') ?: [];
        foreach ($quantities as $rowId => $q) {
            if (isset($cart[$rowId])) {
                $product = $this->HomeModel->getProductById((int)$cart[$rowId]['product_id']);
                if ($product) {
                    $pricing = $this->_resolveProductPricing(
                        $product,
                        (int)$q,
                        (float)($cart[$rowId]['width_m'] ?? 0),
                        (float)($cart[$rowId]['height_m'] ?? 0)
                    );
                    $cart[$rowId]['qty']        = $pricing['qty'];
                    $cart[$rowId]['moq']        = $pricing['moq'];
                    $cart[$rowId]['unit_price'] = $pricing['unit_price'];
                } else {
                    unset($cart[$rowId]);
                }
            }
        }
        $this->session->set_userdata('cart', $cart);
        redirect(base_url('cart'));
    }

    public function updateCartArtwork($rowId) {
        $cart = $this->session->userdata('cart') ?: [];
        if (!isset($cart[$rowId])) {
            redirect(base_url('cart'));
            return;
        }
        $meta = $this->_uploadArtworkMeta('artwork');
        if ($meta) {
            $oldFile = basename((string)($cart[$rowId]['artwork_file'] ?? ''));
            if ($oldFile !== '' && is_file(FCPATH . 'uploads/artwork/' . $oldFile)) {
                @unlink(FCPATH . 'uploads/artwork/' . $oldFile);
            }
            $cart[$rowId]['artwork_file'] = $meta['file_name'];
            $cart[$rowId]['artwork_name'] = $meta['orig_name'];
            $this->session->set_userdata('cart', $cart);
            $this->session->set_flashdata('flashSuccess', 'Artwork updated for ' . htmlspecialchars($cart[$rowId]['product_name']) . '.');
        } else {
            $this->session->set_flashdata('flashError', 'Please select a valid artwork file (PDF, AI, EPS, PSD, PNG, JPG, SVG, ZIP).');
        }
        redirect(base_url('cart'));
    }

    public function removeCartArtwork($rowId) {
        $cart = $this->session->userdata('cart') ?: [];
        if (isset($cart[$rowId])) {
            $oldFile = basename((string)($cart[$rowId]['artwork_file'] ?? ''));
            if ($oldFile !== '' && is_file(FCPATH . 'uploads/artwork/' . $oldFile)) {
                @unlink(FCPATH . 'uploads/artwork/' . $oldFile);
            }
            $cart[$rowId]['artwork_file'] = null;
            $cart[$rowId]['artwork_name'] = null;
            $this->session->set_userdata('cart', $cart);
            $this->session->set_flashdata('flashSuccess', 'Artwork removed.');
        }
        redirect(base_url('cart'));
    }

    public function clearCart() {
        $this->session->unset_userdata('cart');
        $this->session->set_flashdata('flashSuccess', 'Cart cleared.');
        redirect(base_url('cart'));
    }

    public function removeCart($rowId) {
        $cart = $this->session->userdata('cart') ?: [];
        unset($cart[$rowId]);
        $this->session->set_userdata('cart', $cart);
        redirect(base_url('cart'));
    }

    public function checkout() {
        $data = $this->_commonData();
        $cart = $this->session->userdata('cart') ?: [];
        $this->_syncAndValidateCart($cart);
        if (empty($cart)) {
            $this->session->set_flashdata('flashError', 'Your cart is empty. Please add a product first.');
            redirect(base_url('shop'));
            return;
        }
        $data['cart']       = $cart;
        $data['cart_count'] = count($cart);
        $data['bank']       = $this->SettingsModel->getBankDetails();
        $data['old_input']  = $this->session->flashdata('checkout_old') ?: [];
        $this->load->view('users/checkout', $data);
    }

    public function placeOrder() {
        if (!$this->_checkRateLimit('order', 8, 300)) {
            $this->session->set_flashdata('flashError', 'Too many order attempts. Please wait a few minutes or contact us on WhatsApp.');
            redirect(base_url('checkout'));
            return;
        }

        $cart = $this->session->userdata('cart') ?: [];
        if (empty($cart)) {
            redirect(base_url('shop'));
            return;
        }

        $name          = trim((string)$this->input->post('customer_name', TRUE));
        $phone         = trim((string)$this->input->post('customer_phone', TRUE));
        $email         = trim((string)$this->input->post('customer_email', TRUE));
        $address       = trim((string)$this->input->post('delivery_address', TRUE));
        $notes         = trim((string)$this->input->post('notes', TRUE));
        $paymentMethod = strtolower(trim((string)$this->input->post('payment_method', TRUE)));

        $oldInput = [
            'customer_name'    => $name,
            'customer_phone'   => $phone,
            'customer_email'   => $email,
            'delivery_address' => $address,
            'notes'            => $notes,
            'payment_method'   => $paymentMethod,
        ];

        $allowedMethods = ['card', 'cash', 'bank_transfer'];
        if (!in_array($paymentMethod, $allowedMethods, true)) {
            $this->session->set_flashdata('checkout_old', $oldInput);
            $this->session->set_flashdata('flashError', 'Please select a valid payment method (Card, Cash, or Bank Transfer).');
            redirect(base_url('checkout'));
            return;
        }

        if ($name === '' || $phone === '') {
            $this->session->set_flashdata('checkout_old', $oldInput);
            $this->session->set_flashdata('flashError', 'Name and Phone / WhatsApp number are required.');
            redirect(base_url('checkout'));
            return;
        }

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->session->set_flashdata('checkout_old', $oldInput);
            $this->session->set_flashdata('flashError', 'Please enter a valid email address.');
            redirect(base_url('checkout'));
            return;
        }

        // Authoritative server-side verification of every cart item & total
        if (!$this->_syncAndValidateCart($cart) || empty($cart)) {
            redirect(base_url('cart'));
            return;
        }

        $total = 0.0;
        $items = [];
        foreach ($cart as $c) {
            $qty       = (int)$c['qty'];
            $unitPrice = (float)$c['unit_price'];
            $line      = round($unitPrice * $qty, 2);
            $total    += $line;
            $items[] = [
                'product_id'      => (int)$c['product_id'],
                'product_name'    => $c['product_name'],
                'product_type'    => $c['product_type'] ?? 'Standard Print',
                'quantity'        => $qty,
                'unit_price'      => $unitPrice,
                'line_total'      => $line,
                'options_summary' => $c['options'] ?? '',
                'artwork_file'    => $c['artwork_file'] ?? null,
            ];
        }

        if ($total <= 0 || empty($items)) {
            $this->session->set_flashdata('checkout_old', $oldInput);
            $this->session->set_flashdata('flashError', 'Order total must be greater than zero.');
            redirect(base_url('checkout'));
            return;
        }

        $orderNumber = 'PS-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(8)));
        $orderId = $this->OrderModel->createOrder([
            'order_number'     => $orderNumber,
            'customer_name'    => mb_substr($name, 0, 150),
            'customer_phone'   => mb_substr($phone, 0, 50),
            'customer_email'   => mb_substr($email, 0, 150),
            'delivery_address' => $address,
            'notes'            => $notes,
            'order_type'       => 'order',
            'payment_method'   => $paymentMethod,
            'total_amount'     => round($total, 2),
            'status'           => 'pending',
        ], $items);

        if ($orderId) {
            $this->_rememberOwnOrder($orderNumber);
            $this->session->unset_userdata('cart');
            $methodLabels = ['card' => 'Card', 'cash' => 'Cash', 'bank_transfer' => 'Bank Transfer'];
            $methodLabel  = $methodLabels[$paymentMethod] ?? strtoupper($paymentMethod);
            $this->_sendGmailNotification(
                "New Order #{$orderNumber} ({$methodLabel})",
                "<p><strong>Order:</strong> {$orderNumber}</p>"
                . "<p><strong>Payment Method:</strong> {$methodLabel}</p>"
                . "<p><strong>Customer:</strong> " . htmlspecialchars($name) . " (" . htmlspecialchars($phone) . ")</p>"
                . "<p><strong>Total:</strong> QAR " . number_format($total, 2) . "</p>"
            );
            redirect(base_url('order-success/' . $orderNumber));
        } else {
            $this->session->set_flashdata('checkout_old', $oldInput);
            $this->session->set_flashdata('flashError', 'Could not place order. Please try again.');
            redirect(base_url('checkout'));
        }
    }

    /**
     * Remembers, in this visitor's session, the orders they placed, so the confirmation
     * page (which shows name and phone) is only shown to the person who placed the order.
     */
    private function _rememberOwnOrder($orderNumber) {
        $own = $this->session->userdata('own_orders');
        $own = is_array($own) ? $own : [];
        $own[] = (string)$orderNumber;
        $this->session->set_userdata('own_orders', array_slice(array_unique($own), -20));
    }

    public function orderSuccess($orderNumber) {
        $own = $this->session->userdata('own_orders');
        if (!is_array($own) || !in_array((string)$orderNumber, $own, true)) {
            show_404();
            return;
        }
        $data = $this->_commonData();
        $order = $this->OrderModel->getOrderByNumber($orderNumber);
        if (!$order) {
            show_404();
            return;
        }
        $data['order'] = $order;
        $data['bank']  = $this->SettingsModel->getBankDetails();
        $this->load->view('users/order_success', $data);
    }

    private function _uploadArtworkMeta($fieldName) {
        if (empty($_FILES[$fieldName]['name'])) {
            return null;
        }
        $dir = FCPATH . 'uploads/artwork/';
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        $config = [
            'upload_path'   => $dir,
            'allowed_types' => 'pdf|ai|eps|psd|png|jpg|jpeg|webp|svg|zip',
            'max_size'      => 20480,
            'encrypt_name'  => TRUE,
        ];
        $this->upload->initialize($config);
        if ($this->upload->do_upload($fieldName)) {
            $up = $this->upload->data();
            return [
                'file_name' => $up['file_name'],
                'orig_name' => $up['orig_name'] ?? $up['client_name'] ?? $up['file_name'],
            ];
        }
        return null;
    }

    private function _uploadArtwork($fieldName) {
        $meta = $this->_uploadArtworkMeta($fieldName);
        return $meta ? $meta['file_name'] : null;
    }

    private function _sendGmailNotification($subject, $htmlBody) {
        $smtpUser = getenv('SMTP_USER') ?: '';
        $smtpPass = getenv('SMTP_PASS') ?: '';
        if ($smtpUser === '' || $smtpPass === '') {
            return false;
        }
        $this->email->initialize([
            'protocol'    => 'smtp',
            'smtp_host'   => 'smtp.gmail.com',
            'smtp_port'   => 587,
            'smtp_user'   => $smtpUser,
            'smtp_pass'   => $smtpPass,
            'smtp_crypto' => 'tls',
            'mailtype'    => 'html',
            'charset'     => 'utf-8',
            'newline'     => "\r\n",
        ]);
        $this->email->from($smtpUser, 'PRINTSTORE PHOTO & PRINTING STUDIO');
        $this->email->to('printstoreqa@gmail.com');
        $this->email->subject($subject);
        $this->email->message($htmlBody);
        return @$this->email->send();
    }
}
