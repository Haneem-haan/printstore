<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class OrderModel extends CI_Model {

    public function createOrder($orderData, $items) {
        $this->db->trans_begin();
        $this->db->insert('orders', $orderData);
        $orderId = $this->db->insert_id();

        if (!$orderId) {
            $this->db->trans_rollback();
            return false;
        }

        foreach ($items as $item) {
            $item['order_id'] = $orderId;
            $this->db->insert('order_items', $item);
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        }
        $this->db->trans_commit();
        return $orderId;
    }

    public function getOrderByNumber($orderNumber) {
        $order = $this->db->where('order_number', $orderNumber)->get('orders')->row();
        if ($order) {
            $order->items = $this->db->where('order_id', $order->id)->get('order_items')->result();
        }
        return $order;
    }

    public function getAllOrders() {
        $orders = $this->db->order_by('id', 'DESC')->get('orders')->result();
        foreach ($orders as &$o) {
            $o->items = $this->db->where('order_id', $o->id)->get('order_items')->result();
        }
        return $orders;
    }

    public function updateOrderStatus($id, $status) {
        $allowed = ['pending', 'confirmed', 'in_production', 'completed', 'cancelled'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }
        return $this->db->where('id', (int)$id)->update('orders', ['status' => $status]);
    }
}
