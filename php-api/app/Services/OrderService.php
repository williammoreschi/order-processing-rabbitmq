<?php
namespace App\Services;

use App\Models\OrdersModel;
use App\Libraries\Rabbitmq;

class OrderService
{
    protected $ordersModel;
    protected $rabbit;

    public function __construct()
    {
        $this->ordersModel = new OrdersModel();
        $this->rabbit = new Rabbitmq();
    }

    public function createOrder(array $data)
    {
        $db = \Config\Database::connect();

        $db->transStart();

        $order = [
            'id' => uniqid(),
            'value' => $data['value'] ?? rand(100,500),
            'status' => $data['status'] ?? 'pending'
        ];
        
        $this->ordersModel->insert($order);

        $this->rabbit->publish('order.created', $order);
        
        $db->transComplete();
        
        return $order;
    }
}