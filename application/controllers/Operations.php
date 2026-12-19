<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Operations extends Staff_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('OperationsModel');
        $this->load->model('StaffModel');
    }

    public function index() {
        $month = $this->input->get('month', TRUE) ?: date('Y-m');
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = date('Y-m');
        }

        $data['selected_month'] = $month;
        $data['is_admin']       = $this->isAdmin();
        $data['role_label']     = self::roleLabel($this->currentRoleId);
        $data['summary']        = $this->OperationsModel->getMonthlySummary($month, $this->currentUserId, $this->currentRoleId);
        $data['sales']          = array_slice($this->OperationsModel->getSales($month, $this->currentUserId, $this->currentRoleId), 0, 10);

        if ($this->isAdmin()) {
            $data['staff_performance'] = $this->OperationsModel->getStaffPerformance($month);
        }

        $this->load->view('operations/dashboard', $data);
    }

    public function sales() {
        $month = $this->input->get('month', TRUE) ?: date('Y-m');
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = date('Y-m');
        }

        $data['selected_month'] = $month;
        $data['is_admin']       = $this->isAdmin();
        $data['services']       = $this->OperationsModel->getActiveServices();
        $data['designers']      = $this->StaffModel->getDesigners();
        $data['sales']          = $this->OperationsModel->getSales($month, $this->currentUserId, $this->currentRoleId);
        $data['summary']        = $this->OperationsModel->getMonthlySummary($month, $this->currentUserId, $this->currentRoleId);
        $this->load->view('operations/sales', $data);
    }

    public function calcServicePriceAjax() {
        $serviceId  = (int)$this->input->post('service_id');
        $qty        = (int)$this->input->post('quantity');
        $widthM     = (float)$this->input->post('width_m');
        $heightM    = (float)$this->input->post('height_m');
        $addonPrice = (float)$this->input->post('addon_price');

        $res = $this->OperationsModel->calculateServicePrice($serviceId, $qty, $widthM, $heightM, $addonPrice);
        if (!$res) {
            $this->output->set_content_type('application/json')->set_output(json_encode(['status' => false]));
            return;
        }
        $res['status'] = true;
        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

    public function addSale() {
        $serviceId     = (int)$this->input->post('service_id');
        $price         = (float)$this->input->post('price');
        $rawPayMethod  = strtolower(trim((string)$this->input->post('payment_method', TRUE)));
        $paymentMethod = in_array($rawPayMethod, ['bank_transfer', 'upi', 'upi_bank'], true)
            ? 'bank_transfer'
            : 'cash';

        $serviceName = '';
        if ($serviceId > 0) {
            $product = $this->db->where('id', $serviceId)->where('status', 1)->get('products')->row();
            if ($product) {
                $serviceName = $product->product_name;
                if ($price <= 0) {
                    $price = (!empty($product->discount_price) && (float)$product->discount_price > 0)
                        ? (float)$product->discount_price
                        : (float)$product->price;
                }
            }
        }

        if ($serviceName === '' || $price <= 0) {
            $this->session->set_flashdata('flashError', 'Please select a Product and enter a valid Price.');
            redirect(base_url('Operations/sales'));
            return;
        }

        $saleDate   = date('Y-m-d');
        $nowTs      = date('Y-m-d H:i:s');
        $saleNumber = 'BL-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        $this->OperationsModel->addSale([
            'sale_number'          => $saleNumber,
            'sale_date'            => $saleDate,
            'customer_name'        => 'Walk-in',
            'customer_phone'       => '',
            'service_id'           => $serviceId,
            'service_name'         => $serviceName,
            'specifications'       => '',
            'width_m'              => null,
            'height_m'             => null,
            'quantity'             => 1,
            'unit_price'           => $price,
            'addon_price'          => 0,
            'total_amount'         => $price,
            'production_cost'      => 0,
            'payment_method'       => $paymentMethod,
            'payment_status'       => 'paid',
            'job_status'           => 'completed',
            // Strict server-side attribution & automatic timestamp
            'created_by'           => $this->currentUserId,
            'created_by_role_id'   => $this->currentRoleId,
            'assigned_designer_id' => null,
            'notes'                => '',
            'created_at'           => $nowTs,
        ]);

        $payLabel = $paymentMethod === 'bank_transfer' ? 'UPI / Bank Transfer' : 'Cash';
        $this->session->set_flashdata('flashSuccess', "Bill #{$saleNumber} ({$serviceName} - QAR " . number_format($price, 2) . " via {$payLabel}) saved.");
        redirect(base_url('Operations/sales?month=' . date('Y-m')));
    }

    public function updateSaleStatus() {
        $saleId        = (int)$this->input->post('sale_id');
        $jobStatus     = $this->input->post('job_status', TRUE);
        $paymentStatus = $this->input->post('payment_status', TRUE);
        $month         = $this->input->post('month', TRUE) ?: date('Y-m');

        if ($this->OperationsModel->updateSaleStatus($saleId, $jobStatus, $paymentStatus, $this->currentUserId, $this->currentRoleId)) {
            $this->session->set_flashdata('flashSuccess', 'Job updated.');
        } else {
            $this->session->set_flashdata('flashError', 'Unable to update job.');
        }
        redirect(base_url('Operations/sales?month=' . $month));
    }
}
