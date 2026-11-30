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
        $saleDate      = $this->input->post('sale_date', TRUE) ?: date('Y-m-d');
        $customerName  = trim((string)$this->input->post('customer_name', TRUE));
        $customerPhone = trim((string)$this->input->post('customer_phone', TRUE));
        $serviceId     = (int)$this->input->post('service_id');
        $customService = trim((string)$this->input->post('service_name_custom', TRUE));
        $specs         = trim((string)$this->input->post('specifications', TRUE));
        $widthM        = (float)$this->input->post('width_m');
        $heightM       = (float)$this->input->post('height_m');
        $qty           = max(1, (int)$this->input->post('quantity'));
        $unitPrice     = (float)$this->input->post('unit_price');
        $addonPrice    = (float)$this->input->post('addon_price');
        $totalAmount   = (float)$this->input->post('total_amount');
        $prodCost      = (float)$this->input->post('production_cost');
        $payMethod     = $this->input->post('payment_method', TRUE) ?: 'cash';
        $payStatus     = $this->input->post('payment_status', TRUE) ?: 'paid';
        $designerId    = (int)$this->input->post('assigned_designer_id') ?: null;
        $notes         = trim((string)$this->input->post('notes', TRUE));

        $serviceName = $customService;
        if ($serviceId > 0) {
            $calc = $this->OperationsModel->calculateServicePrice($serviceId, $qty, $widthM, $heightM, $addonPrice);
            if ($calc) {
                $serviceName = $calc['service_name'];
                if ($unitPrice <= 0) $unitPrice = $calc['unit_price'];
                if ($totalAmount <= 0) $totalAmount = $calc['total_amount'];
            }
        }

        if ($customerName === '' || $serviceName === '') {
            $this->session->set_flashdata('flashError', 'Customer Name and Service are required.');
            redirect(base_url('Operations/sales'));
            return;
        }

        if ($totalAmount <= 0) {
            $area = ($widthM > 0 && $heightM > 0) ? ($widthM * $heightM) : 1;
            $totalAmount = ($unitPrice * $area * $qty) + $addonPrice;
        }

        $saleNumber = 'SL-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
        $this->OperationsModel->addSale([
            'sale_number'          => $saleNumber,
            'sale_date'            => $saleDate,
            'customer_name'        => $customerName,
            'customer_phone'       => $customerPhone,
            'service_id'           => $serviceId > 0 ? $serviceId : null,
            'service_name'         => $serviceName,
            'specifications'       => $specs,
            'width_m'              => $widthM > 0 ? $widthM : null,
            'height_m'             => $heightM > 0 ? $heightM : null,
            'quantity'             => $qty,
            'unit_price'           => $unitPrice,
            'addon_price'          => $addonPrice,
            'total_amount'         => $totalAmount,
            'production_cost'      => $prodCost,
            'payment_method'       => $payMethod,
            'payment_status'       => $payStatus,
            'job_status'           => 'pending',
            // Strict server-side attribution from authenticated session
            'created_by'           => $this->currentUserId,
            'created_by_role_id'   => $this->currentRoleId,
            'assigned_designer_id' => $designerId,
            'notes'                => $notes,
        ]);

        $this->session->set_flashdata('flashSuccess', "Sale #{$saleNumber} recorded and attributed to {$this->currentUserName}.");
        redirect(base_url('Operations/sales?month=' . substr($saleDate, 0, 7)));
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
